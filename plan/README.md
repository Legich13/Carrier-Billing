# Планирование Daily Pass — plan_mode

This page is the short operational entry point. New plans use
[`plan_mode.md`](plan_mode.md); a plan's declared protocol wins if
wording differs.

## What is authoritative

| Question | Source |
|---|---|
| Project boundaries and allowed architecture | root [`ARCHITECTURE.md`](../ARCHITECTURE.md), stable `ARCH-*` IDs |
| Machine schema, stages, evidence and diagnostics | The version declared by `PLAN.protocolVersion` |
| One change's frozen contract | `plan/<feature-slug>-fast-tdd/PLAN.json` |
| One change's real progress | `plan/<feature-slug>-fast-tdd/STATUS.json` |
| Product/API/operating behavior after delivery | runtime code/tests and profile docs, not a completed plan |


## Governance seed

Канонический идентификатор пакета — `plan_mode`. Нормативное ядро описано в [базовой спецификации](plan_mode_base.md), актуальные формы evidence, gates и правила перепроверки — в [plan_mode](plan_mode.md). Реализация адаптирована по валидатору Jobgram, ревизия исходного кода `372a45d04b6f12f52df2fe67c266dd821b2f1394`. Адаптация использует маркер корня `ASSIGNMENT_SHORT.md` и отдельный контейнер PHP. Проверки доступны до запуска приложений.

## When a tracked plan is required

Use `plan/<feature-slug>-fast-tdd/` for every multi-step change to production
behavior, API, data, infrastructure or an architecture boundary. A one-step
read-only diagnosis or documentation correction may proceed without a plan only
when it changes none of those surfaces.

The slug is lowercase kebab-case. The directory is tracked in Git. Fumadocs may
contain a non-authoritative engineering overview of this workflow, but the
machine contract, operator rules and per-change evidence remain only in
the versioned protocol, this guide and `plan/<feature-slug>-fast-tdd/`.

## Start a plan

1. Read root `AGENTS.md`, `ARCHITECTURE.md`, this guide and the protocol.
2. Normalize the request; do not create implementation files.
3. Create the exact protocol artifact set under:

```text
plan/<feature-slug>-fast-tdd/
```

4. Create the closed camelCase `PLAN.json` and `STATUS.json` shapes defined by
   the base contract plus the replacements in plan_mode. Remove example content, never required keys.
5. Run the three Stage 000 read-only analyses with roles `business_system`,
   `architecture_codebase`, `qa_risk`.
6. Freeze exact requirements, acceptance, task DAG, paths, checks and skill
   objects. Every task/review axis includes `ponytail:ponytail`; every review
   axis additionally includes the exact `ponytail:ponytail-review` skill.
7. Resolve architecture first in root `ARCHITECTURE.md`; a plan-local exception
   is not representable and is forbidden.
8. Validate readiness:

```bash
make dev-plan-check plan=plan/<feature-slug>-fast-tdd phase=000
```

## Operate stages

| Stage | Operator result |
|---|---|
| `000` | normalized contract, three analyses, frozen PLAN |
| `001` | preflight and `evidence/baseline.sha256`, before product writes; if the PLAN declares its one Stage 001 orchestration task, that baseline binds to and satisfies its only check |
| `002` | intended RED from a Stage 002 `tdd|contract` task; task stays in progress |
| `003` | same-check/same-command GREEN for that task |
| `004` | refactor and focused QA of the completed behavior and affected consumers |
| `005` | integration/docs/generated artifacts, final manifest, `make quality`, then `make pre-commit` |
| `006` | freeze the final bundle and run three fixed independent review axes against existing evidence |
| `007` | final integrity, task handoffs and engineering completion |

Before closing a stage:

```bash
make dev-plan-check plan=plan/<feature-slug>-fast-tdd phase=<000..007>
```

During normal work and before handoff:

```bash
make dev-plan-check plan=plan/<feature-slug>-fast-tdd phase=current
make dev-plan-check-all # filters plan_mode
```

`current` applies the strictest gate implied by STATUS. The standard `--all`
command validates plan_mode packages and rejects unrecognized protocol versions. Commands are Docker-first and read the repository through a read-only
mount. Do not add a host PHP or Python planning script.
Use existing root Make targets for checks, generators, migrations and runtime
actions; do not bypass them with direct tool or Docker runner calls.

## Ownership and skills

- One orchestrator writes PLAN, STATUS, plan docs and evidence indexes.
- `activeWriters` stays empty through the Stage 001 exit. Stages 002–005 allow
  at most three active writers; all writers finish before Stage 006.
- Two or more writers require `OWNERSHIP.md`; every active write lease is exact
  and disjoint.
- A writer edits only its `ownedPaths`.
- Each PLAN skill object fixes exact ID, application moments, purpose and
  expected outcome. Read the complete skill before applying it.
- If a required skill is unavailable or skipped, record it and block the task.
  Never silently substitute another skill.
- RED, GREEN, QA, gate, snapshot, review and handoff claims exist only when
  STATUS references a hashed evidence file.
- Gate evidence remains in observation order. Every gate attempt has a unique ID,
  `gateId`, and `verifiedManifestSha256`; failed attempts remain immutable.

Keep projections operational rather than placeholder prose:

- `TASKS.md` lists every task once in PLAN order with stage, role/mode,
  dependencies, exact owned/create/delete paths, REQ/AC references, every exact
  check/expected result and each complete skill object. ID ranges are invalid.
- `TRACEABILITY.md` gives explicit rows for every REQ, AC, TASK, CHECK and gate,
  linking each acceptance condition to its check and declared gate or named
  stage-readiness gate. A prose claim or ID range is not traceability.
- `ARCHITECTURE_CONFORMANCE.md` records the frozen root hash, every referenced
  `ARCH-*` ID and literal `Deviations: none`.
- `evidence/command-log.md` records every produced evidence ID once, in
  observation order, with timestamp, command/procedure, exit code, path and
  hash. Each `EVID-*.md` also states its exact stage, task/check or `none`,
  expected and observed result, numeric exit, redaction and limitations.

## Snapshot and reviews

Stage 005 creates `evidence/final.sha256`; Stage 006 freezes its canonical
bundle. Review exactly these axes against one round/hash:

- `REV-SECURITY-PRIVACY-DATA`;
- `REV-ARCHITECTURE-API-PONYTAIL`;
- `REV-SPEC-TDD-UX-A11Y`.

Reviewers are independent from orchestrator and writers. They inspect the diff
and ready evidence without their own full-suite run. Any implementation change
invalidates the snapshot; increment the round and repeat all axes.
Every review axis uses both `ponytail:ponytail` and
`ponytail:ponytail-review`. Until all three initial verdicts for a round are
recorded, reviewers do not receive another review, verdict or summary. Do not
share those reports, assign remediation or resume a snapshot writer before all
three initial reviews finish. B0/B1 must be zero for GO. A B2 needs a recorded
rationale and owner.

## Failure handling

- Exit `1`: diagnose the concrete failure and reduce it to a focused check.
  Repeat a full gate only after its inputs changed, its failure was fixed, or a
  confirmed environment failure recovered.
- Exit `2`: fix selector, phase or mounted root; it is not a plan result.
- A blocker freezes stage advancement. Keep STATUS truthful; do not pre-fill
  future evidence or mark work complete to bypass a gate.
- A material change to frozen scope, paths, skills, architecture or acceptance
  requires the protocol's revision/supersession path.

### Block and resume

1. Stop assigning work and remove affected entries from `activeWriters`.
2. Add the closed blocker entry, set affected task/stage states to `blocked` and
   set `overallState=blocked`; do not fabricate future evidence.
3. Run `phase=current` to prove the blocked ledger itself is consistent.
4. Resolve the stated external/technical condition and capture its normal
   hashed evidence when the protocol requires it.
5. Remove only resolved blocker entries; restore the same stage/task to its
   truthful pre-block progress state, then re-add a writer lease if work resumes.
6. Run `phase=current` before the next write and the numeric phase before close.

### Supersede a frozen plan

Do this only when frozen scope, architecture, acceptance, paths or exact skills
materially change:

1. Derive exactly the immediate next canonical revision: `example-fast-tdd`
   becomes `example-v2-fast-tdd`; `example-v2-fast-tdd` becomes
   `example-v3-fast-tdd`, and so on. Skipped revisions and arbitrary suffixes
   are invalid.
2. Create that canonical package first. Its PLAN uses the next integer
   `revision`, matching `slug`/`planId`, and `supersedes` names the exact
   immediately prior planId. Do not copy prior evidence or STATUS.
3. Only after the target package exists, keep the prior PLAN, manifests,
   evidence and reviews immutable and set its mutable STATUS to
   `overallState=superseded` with `supersededBy` equal to the new planId. The
   two links must point to each other and both packages must exist.
4. Never reuse old hashes, manifests, evidence, reviews or STATUS. Restart the
   new package at Stage 000 with three independent analyses and freeze new
   architecture/protocol hashes, task graph, paths and skills.
5. Validate both directions and both packages through
   `make dev-plan-check-all`.

### Remediate and re-review

1. Wait until all three initial verdicts for the round are recorded. Before
   then, do not expose reports across axes, assign remediation or resume any
   snapshot writer.
2. Any B0/B1 or implementation-changing finding sets the axis to
   `fix_required`; stop handoff.
3. If remediation would change frozen scope, acceptance, architecture IDs,
   paths, checks or skills, supersede the PLAN instead of editing it in place.
4. Otherwise set the snapshot to `invalidated`, collect all three axes, then
   apply related fixes together in the owning Stage 002–005 work.
5. Run affected focused checks. If gate inputs changed, generate a new final
   manifest and run `make quality`, then `make pre-commit`; if only one gate had
   an environment failure, repeat that gate only.
6. Generate the new bundle, increment snapshot round and freeze.
7. Run all three axes again with independent reviewers against the new identical
   round/hash. Earlier round files remain immutable history.
8. A B2 may remain with recorded rationale and owner; B0/B1 must be zero for GO.

## Completion

Engineering completion is only `overallState=complete`, `currentStage=007`
with every stage/task/gate satisfied, frozen snapshot, three GO reviews,
no active writer/blocker/required-skill exception, and hashed handoff evidence.

Keep the completed directory tracked. Later product changes do not rewrite its
history; a new change receives a new canonical plan.
