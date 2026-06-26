# 海康母婴护理智慧服务运营平台

英文项目代号：`healthcare-operations-platform`

本项目是一套面向母婴护理、产后恢复、门店调理、医院母婴合作点和健康服务公司的企业级经营管理系统原型。当前仓库已经包含：

- PC 管理后台：`apps/admin-web`
- 客户/员工双端小程序展示原型：`apps/miniapp-showcase`
- 核心业务 API 底座：`apps/core-api`
- AI 服务底座：`apps/ai-service`
- Docker Compose 基础设施：MySQL、Redis、PostgreSQL、MinIO、Nginx
- 架构文档、API 文档、模块说明和演示截图

系统定位是“健康服务经营管理平台”，不是医院 HIS 系统，不提供自动诊断，不开具处方。AI 仅用于健康信息整理、健康状态分析、生活方式建议、调理服务建议、风险提示、报告草稿、随访话术和知识库辅助，AI 输出必须进入人工审核或业务规则校验流程。

## 演示截图

### 后台登录页

![后台登录页](docs/assets/screenshots/admin-login.png)

### 客户/员工双端小程序展示端

![小程序展示端](docs/assets/screenshots/miniapp-showcase.png)

## 技术栈

### PC 管理后台

目录：`apps/admin-web`

- Vue 3
- TypeScript
- Vite
- Vue Router
- Pinia
- Element Plus
- Axios
- ECharts
- Day.js
- SCSS
- ESLint
- Vitest

后台当前重点实现了登录页、企业级后台布局、动态菜单容器，以及大量业务原型页面，覆盖工作台、客户中心、健康评估、AI健康报告、调理服务、预约排班、交易中心、退款与售后、回访与任务、会员运营、渠道管理等模块。

### 小程序展示端

目录：`apps/miniapp-showcase`

这是为了客户演示而建设的浏览器 H5 展示端，不依赖 uni-app。它以“两部手机 + 中间业务交接面板”的形式展示客户侧和员工侧闭环。

- Vue 3
- TypeScript
- Vite
- Pinia
- SCSS
- ESLint

展示内容包括：

- 客户侧：授权建档、健康档案、健康评估、健康报告、预约服务、套餐权益、我的账户
- 员工侧：工作台、扫码获客、报告审核/解读、服务执行、核销、回访复评
- 中间业务流：扫码获客 → 授权建档 → 健康评估 → AI报告草稿 → 专业审核 → 报告解读 → 预约支付 → 到店服务 → 核销回访

### 核心业务 API

目录：`apps/core-api`

- PHP
- Laravel
- MySQL 8
- Redis
- Laravel Middleware
- Laravel Migrations / Seeders
- PHPUnit

第一阶段已实现：

- 健康检查接口
- 登录认证
- Token 会话
- 当前用户接口
- 动态菜单接口
- 组织机构基础接口
- 用户、角色、权限、组织、部门、门店、医院合作点等基础表
- 登录日志、操作日志和 Token 表
- 种子管理员账号

### AI 服务

目录：`apps/ai-service`

- Python 3
- FastAPI
- Pydantic
- Pytest

当前 AI 服务是边界清晰的底座服务，提供健康检查和安全表达相关接口样板。后续可扩展：

- 健康画像生成
- 健康报告草稿生成
- 报告局部重写
- 服务记录总结
- 随访话术生成
- 风险信息识别
- 敏感表达检测
- RAG 知识库检索
- 模型调用记录与费用统计

AI 服务不直接修改订单、收款、核销、退款、提成、渠道分成、结算和财务数据。

## 目录结构

```text
healthcare-operations-platform/
├── apps/
│   ├── admin-web/           # PC 管理后台
│   ├── miniapp-showcase/    # 客户/员工双端小程序展示原型
│   ├── core-api/            # Laravel 核心业务 API
│   └── ai-service/          # FastAPI AI 服务
├── docs/
│   ├── api/                 # API 文档
│   ├── architecture/        # 架构说明
│   ├── assets/screenshots/  # 演示截图
│   └── product/             # 产品模块说明
├── infrastructure/          # Docker、Nginx、数据库初始化脚本
├── docker-compose.yml
├── Makefile
├── package.json
├── pnpm-workspace.yaml
└── README.md
```

## 本地运行

### 仅运行前端演示

安装依赖：

```bash
pnpm install
```

启动 PC 后台：

```bash
pnpm admin:dev
```

访问：

```text
http://localhost:5173/login
```

启动小程序展示端：

```bash
pnpm miniapp:dev
```

访问：

```text
http://localhost:5174/
```

### 后台默认账号

```text
admin@example.com
Admin@123456
```

### 使用 Docker 启动全套基础设施

```bash
cp .env.example .env
docker compose up -d --build
docker compose run --rm core-api composer install
docker compose exec core-api php artisan key:generate
docker compose exec core-api php artisan migrate --seed
```

访问：

- PC 后台：`http://localhost:5173`
- 核心 API：`http://localhost:8080/api/v1/health`
- AI 服务：`http://localhost:8090/health`
- MinIO 控制台：`http://localhost:9001`

## 常用命令

```bash
pnpm admin:dev
pnpm admin:typecheck
pnpm admin:build

pnpm miniapp:dev
pnpm miniapp:typecheck
pnpm miniapp:build

make test-core
make test-ai
```

## 核心业务闭环

```text
员工/渠道二维码获客
→ 客户进入小程序
→ 手机号授权、隐私授权
→ 建立客户档案
→ 填写健康评估
→ AI生成健康状态分析报告草稿
→ 敏感表达检测与风险检测
→ 专业人员审核报告
→ 报告发布到客户小程序
→ 员工小程序生成报告解读任务
→ 顾问联系客户并给出服务建议
→ 客户选择项目/套餐并预约
→ 员工确认预约
→ 客户到店签到
→ 调理师开始服务
→ 调理师填写服务记录
→ 客户确认服务完成
→ 套餐核销
→ 客户查看套餐余额和服务记录
→ 触发服务后回访
→ 触发复评计划
→ 会员权益、复购和转介绍
```

## 合规边界

系统默认使用以下表达：

- 健康评估
- 健康状态分析
- 调理建议
- 服务建议
- 生活方式建议
- 风险提示
- 建议咨询专业医疗机构

避免使用以下表达：

- 自动诊断
- 自动确诊
- 治疗疾病
- 医疗处方
- 保证疗效
- 根治
- 治愈

## 更多文档

- [架构说明](docs/architecture/phase-one-architecture.md)
- [产品模块说明](docs/product/module-overview.md)
- [API 文档](docs/api/phase-one-api.md)
