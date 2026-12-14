FROM node:22-bookworm-slim AS node
FROM composer:2 AS composer
FROM php:8.4-cli-bookworm AS build

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libonig-dev \
    && (php -m | grep -qx mbstring || docker-php-ext-install mbstring) \
    && rm -rf /var/lib/apt/lists/*

COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules/corepack /usr/local/lib/node_modules/corepack
RUN ln -s ../lib/node_modules/corepack/dist/pnpm.js /usr/local/bin/pnpm
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

WORKDIR /frame
COPY . .
RUN pnpm install --frozen-lockfile && composer install --working-dir=apps/docs/blade --no-interaction --no-progress --prefer-dist
ENV FRAME_DOCS_STANDALONE=1 NEXT_TELEMETRY_DISABLED=1
RUN pnpm --filter @jetcar/docs build

FROM node:22-bookworm-slim
WORKDIR /frame
ENV NODE_ENV=production PORT=8080 HOSTNAME=0.0.0.0

COPY --from=build --chown=node:node /frame/apps/docs/.next/standalone/ ./
COPY --from=build --chown=node:node /frame/apps/docs/.next/static/ ./apps/docs/.next/static/
COPY --from=build --chown=node:node /frame/apps/docs/public/ ./apps/docs/public/

USER node
EXPOSE 8080
CMD ["node", "apps/docs/server.js"]
