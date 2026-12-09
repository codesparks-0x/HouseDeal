# HouseDeal

[![Tests](https://github.com/codesparks-0x/HouseDeal/actions/workflows/tests.yml/badge.svg)](https://github.com/codesparks-0x/HouseDeal/actions/workflows/tests.yml)

> 开箱即用的房产交易网站模板 · 现代化 UI · 完整前后端 · RESTful API

基于 Laravel 构建，对标贝壳/链家等主流房产平台架构，支持二手房、新房、租房的全流程交易管理。

## 核心功能

### 前台
- 现代化首页（Tailwind CSS）：Hero 区、分类导航、精选房源、最新房源
- 房源列表：多维筛选（关键词/类型/状态/价格区间）、卡片式展示、分页
- 房源详情：图片画廊、户型信息、单价计算、地图位置、经纪人信息、看房预约
- 小区找房：楼盘信息展示、楼盘下房源列表
- 用户中心：仪表盘统计、我的房源 CRUD、收藏、看房预约、消息中心
- 认证系统：注册/登录/密码重置

### 后台管理
- 数据仪表盘、房源管理(CRUD)、用户管理、经纪人管理、交易管理(状态流转)、小区管理

### API 接口
- RESTful API（`/api/v1/*`），支持前后端分离
- 公开接口：房源/小区/经纪人列表与详情
- 认证接口：用户房源管理、收藏、看房预约、消息

### 技术特性
- **通用模板（白标）**：品牌信息集中在 `config/site.php`，换品牌只需修改 `.env` 的 `SITE_*` 配置，无需改动视图
- **Service 层架构**：业务逻辑统一收敛到 `app/Services/*Service.php`，Controller 只做校验与视图调度
- 现代化 UI：Tailwind CSS + Font Awesome + Vue 3
- 三角色权限：管理员/经纪人/普通用户
- 安全保护：auth + admin 中间件、CSRF 防护、房源所有权校验
- 软删除、消息通知、浏览量统计
- Docker 部署：一键 docker-compose 启动

## 技术栈

| 类别 | 技术 |
| --- | --- |
| 后端 | Laravel 11 (PHP ^8.2) + Laravel Sanctum |
| 数据库 | MySQL 8.0+（Docker 默认 8.0） |
| 前端 UI | Tailwind CSS (CDN) + Font Awesome |
| 前端框架 | Vue 3 (CDN) |
| 部署 | Docker + docker-compose |

## 快速开始

### 本地开发
```bash
git clone https://github.com/codesparks-0x/HouseDeal.git
cd HouseDeal
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Docker 部署
```bash
git clone https://github.com/codesparks-0x/HouseDeal.git
cd HouseDeal
docker-compose up -d --build
docker exec housedeal-app php artisan migrate --seed
# 访问 http://localhost:8080
```

## 默认账号

| 角色 | 邮箱 | 密码 |
| --- | --- | --- |
| 管理员 | admin@housedeal.com | admin123 |
| 经纪人 | agent@housedeal.com | agent123 |

## API 接口

### 公开接口
| 方法 | 路径 | 说明 |
| --- | --- | --- |
| GET | `/api/v1/houses` | 房源列表（支持筛选） |
| GET | `/api/v1/houses/{id}` | 房源详情 |
| GET | `/api/v1/houses/featured/list` | 精选房源 |
| GET | `/api/v1/communities` | 小区列表 |
| GET | `/api/v1/communities/{id}` | 小区详情 |
| GET | `/api/v1/agents` | 经纪人列表 |

### 认证接口（需 Bearer Token）
| 方法 | 路径 | 说明 |
| --- | --- | --- |
| POST | `/api/v1/login` | 登录，签发 Bearer Token |
| POST | `/api/v1/logout` | 退出登录（撤销当前 Token） |
| GET | `/api/v1/user` | 当前用户信息 |
| GET | `/api/v1/user/houses` | 我的房源 |
| POST | `/api/v1/houses` | 发布房源 |
| PUT | `/api/v1/houses/{id}` | 更新房源 |
| DELETE | `/api/v1/houses/{id}` | 删除房源 |
| GET | `/api/v1/user/favorites` | 我的收藏 |
| POST | `/api/v1/user/favorites/{id}` | 收藏/取消 |
| GET | `/api/v1/user/viewings` | 我的看房预约 |
| POST | `/api/v1/user/viewings` | 预约看房 |
| GET | `/api/v1/user/messages` | 消息列表 |
| POST | `/api/v1/user/messages/{id}/read` | 标记消息已读 |

## 数据模型

```
User ──┬── House（发布的房源）
       ├── Viewing（看房预约）
       ├── Message（消息）
       └── House（收藏）

House ──┬── Community（所属楼盘）
        ├── Agent（经纪人）
        ├── Deal（交易）
        └── Viewing（看房预约）

Community ──┬── House
            └── CommunityFacility（周边设施）
```

## 后续升级路线

- [x] 升级 Laravel 11 + PHP 8.2+
- [ ] 引入 Inertia.js + Vue 3 SPA 体验
- [ ] 集成高德/百度地图 API
- [ ] 图片上传（Spatie Media Library + OSS）
- [ ] Elasticsearch 全文搜索
- [ ] 微信/支付宝在线支付
- [ ] Laravel Echo 实时消息
- [x] 单元测试 & Feature 测试

## License

MIT
