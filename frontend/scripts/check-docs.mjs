import assert from 'node:assert/strict';
import { readFile, readdir, stat } from 'node:fs/promises';
import { basename, dirname, join, relative, resolve, sep } from 'node:path';
import { fileURLToPath } from 'node:url';
import { parse } from 'yaml';

const frontend = fileURLToPath(new URL('../', import.meta.url));
const repo = resolve(frontend, '..');
const content = join(frontend, 'content/docs');
const features = ['opt-in', 'notification', 'daily-charge', 'opt-out', 'status'];
const specifications = new Map();
const urls = {
  service: 'http://gateway:8080/api/docs/openapi.json',
  'platform-mock': 'http://gateway:8081/api/docs/openapi.json',
};
const engineeringSections = ['Назначение', 'Правила', 'Проверка', 'Источники истины'];
const scenarioSections = [
  'Брифинг', 'Для пользователя', 'Основной сценарий', 'Альтернативные сценарии',
  'Бизнес-правила', 'Чеклист тестирования', 'Зона риска', 'Связанные API',
  'Логи и следы', 'Ошибки', 'Готово, когда',
];

async function collectPages(directory) {
  const entries = await readdir(directory, { withFileTypes: true });
  const pages = entries.filter((entry) => entry.isFile() && entry.name.endsWith('.mdx'));
  const groups = entries.filter((entry) => entry.isDirectory());
  const expected = [...pages.map((entry) => basename(entry.name, '.mdx')), ...groups.map((entry) => entry.name)];
  const menu = JSON.parse(await readFile(join(directory, 'meta.json'), 'utf8'));
  assert.deepEqual([...menu.pages].sort(), expected.sort(), `${relative(repo, directory)}/meta.json`);
  const children = await Promise.all(groups.map((group) => collectPages(join(directory, group.name))));
  return [...pages.map((page) => join(directory, page.name)), ...children.flat()];
}

async function checkOperation(reference, file) {
  const { application, method, path, operationId } = reference;
  assert(Object.hasOwn(urls, application), `${file} — неизвестное приложение ${application}`);
  assert(typeof operationId === 'string' && operationId.length, `${file} — требуется operationId`);
  if (!specifications.has(application)) {
    const response = await fetch(urls[application], { signal: AbortSignal.timeout(10000) });
    assert(response.ok, `${application} OpenAPI: HTTP ${response.status}`);
    specifications.set(application, await response.json());
  }
  const operation = specifications.get(application).paths?.[path]?.[method?.toLowerCase()];
  assert.equal(operation?.operationId, operationId, `${file} → ${application} ${method} ${path}`);
}

const pages = await collectPages(content);
const routes = new Set(pages.map((file) => (
  '/docs/' + relative(content, file).split(sep).join('/').replace(/\.mdx$/, '').replace(/(^|\/)index$/, '')
).replace(/\/$/, '')));
const engineeringGuides = new Map([
  ['architecture/index.mdx', 'ARCHITECTURE.md'],
  ['architecture/layers.mdx', 'docs/backend/ARCHITECTURE.md'],
  ['architecture/carrier.mdx', 'service/config/carrier.php'],
  ['development/index.mdx', 'AGENTS.md'],
  ['development/tdd.mdx', 'plan/plan_mode.md'],
  ['development/linting.mdx', 'docs/backend/TESTING.md'],
  ['development/seeding.mdx', 'docs/backend/seeders-and-factories.md'],
]);
for (const name of engineeringGuides.keys()) {
  assert(pages.includes(join(content, name)), `Отсутствует инженерная страница ${name}`);
}
const observed = [];

for (const path of pages) {
  const file = relative(repo, path);
  const source = await readFile(path, 'utf8');
  const match = /^---\r?\n([\s\S]*?)\r?\n---\r?\n([\s\S]*)$/.exec(source);
  assert(match, `${file} — требуется YAML frontmatter`);
  const meta = parse(match[1]);
  const body = match[2];
  for (const key of ['title', 'description']) assert.equal(typeof meta[key], 'string', `${file} → ${key}`);
  assert(Array.isArray(meta.audience) && meta.audience.length, `${file} → audience`);

  const engineering = meta.docType === 'engineering';
  const primarySource = engineeringGuides.get(relative(content, path).split(sep).join('/'));
  if (primarySource) {
    assert(engineering, `${file} — требуется инженерная страница`);
    assert(meta.canonicalSources?.includes(primarySource), `${file} → ${primarySource}`);
  }
  const headings = [...body.matchAll(/^## (.+)$/gm)].map((item) => item[1]);
  for (const heading of engineering ? engineeringSections : scenarioSections) {
    assert(headings.includes(heading), `${file} — отсутствует раздел «${heading}»`);
  }
  for (const link of body.matchAll(/\]\((\/docs(?:\/[^\s)#]*)?)(?:#[^)]*)?\)/g)) {
    assert(routes.has(link[1].replace(/\/$/, '')), `${file} → ${link[1]}`);
  }
  if (engineering) {
    assert.equal(meta.status, 'actual', file);
    for (const key of ['module', 'feature', 'owner', 'relatedOpenApi']) assert(!(key in meta), `${file} → ${key}`);
    assert(Array.isArray(meta.canonicalSources) && meta.canonicalSources.length, `${file} → canonicalSources`);
    for (const name of meta.canonicalSources) {
      const target = resolve(repo, name);
      assert(target.startsWith(repo + sep), `${file} → ${name}`);
      assert((await stat(target)).isFile(), `${file} → ${name}`);
    }
    continue;
  }
  assert.equal(meta.module, 'subscription', file);
  assert.equal(meta.feature, basename(path, '.mdx'), file);
  assert.equal(dirname(path), join(content, 'scenarios'), file);
  assert.equal(meta.owner, 'service', file);
  assert(['actual', 'planned'].includes(meta.status), `${file} → status`);
  if (meta.status === 'planned') {
    assert(meta.description.startsWith('Запланировано.'), `${file} — укажите статус в описании`);
    assert.deepEqual(meta.relatedOpenApi, [], `${file} — planned-сценарий не публикует операции реализации`);
  } else {
    assert(Array.isArray(meta.relatedOpenApi) && meta.relatedOpenApi.length, `${file} → relatedOpenApi`);
    for (const reference of meta.relatedOpenApi) await checkOperation(reference, file);
  }
  observed.push(meta.feature);
}
assert.deepEqual(observed.sort(), features.sort(), 'Ожидаются сценарии F1–F5');
console.log(`Проверены навигация, источники и шаблоны ${pages.length} страниц.`);
