FROM node:22-alpine

WORKDIR /app
RUN corepack enable

CMD ["sh", "-c", "pnpm install && pnpm dev --host 0.0.0.0"]
