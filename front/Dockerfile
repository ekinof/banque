#syntax=docker/dockerfile:1

# Dev image for the Vite dev server (the prod build is in api/Dockerfile)
FROM node:26-alpine AS front_dev

ARG PNPM_VERSION=12.29.0
RUN npm install --global --no-audit --no-fund "pnpm@${PNPM_VERSION}"

WORKDIR /front

ENV npm_config_store_dir=/front/.pnpm-store

CMD ["sh", "-c", "pnpm install && exec pnpm dev"]
