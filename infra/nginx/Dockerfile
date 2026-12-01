FROM node:24-alpine AS docs-deps
WORKDIR /workspace/frontend
ENV NEXT_TELEMETRY_DISABLED=1
COPY frontend/package.json frontend/pnpm-lock.yaml ./
RUN corepack enable && pnpm install --frozen-lockfile
COPY frontend/ ./

FROM docs-deps AS docs-check
COPY . /workspace/

FROM docs-deps AS compiled-docs
RUN pnpm build

FROM nginx:1.29-alpine
COPY --from=compiled-docs /workspace/frontend/out/ /usr/share/nginx/html/
COPY infra/nginx/default.conf /etc/nginx/conf.d/default.conf
