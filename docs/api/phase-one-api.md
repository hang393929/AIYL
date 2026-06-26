# 第一阶段 API

API 前缀：`/api/v1`

统一成功响应：

```json
{"success":true,"code":"OK","message":"操作成功","data":{}}
```

已实现接口：

- `GET /api/v1/health`
- `POST /api/v1/auth/login`
- `GET /api/v1/auth/me`
- `POST /api/v1/auth/logout`
- `GET /api/v1/menus`
- `GET /api/v1/organizations`

AI 服务：

- `GET /health`
- `POST /api/v1/safety/check-sensitive-text`

