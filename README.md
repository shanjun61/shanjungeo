# 山君GEO (ShanJun GEO)

> 阜阳山君 — GEO（生成式引擎优化）开源内容管理与分发系统框架。

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](LICENSE)

山君GEO 是一套面向 GEO（生成式引擎优化）的开源内容管理与多站点分发系统框架。它将知识库、素材库、AI 生成任务、审核发布和数据分析串联为一条可持续运营的工作链路。山君网络科技主营 GEO 优化服务。

## 版本说明

当前项目为山君GEO运营系统的开源版本，已迭代至 2.0 阶段。

“2.0”用于表示项目进入第二阶段迭代，覆盖内容生成、知识库/RAG、素材管理、任务自动化、多站点分发、数据分析等核心能力。

---

## ✨ 功能特性

| 特性 | 说明 |
|------|------|
| 🤖 多模型内容生成 | 兼容 OpenAI 风格接口和 Gemini 原生接口，支持 chat / embedding 模型 |
| 🧠 知识库与 RAG | 知识库上传、切片、向量化，文章生成时智能召回相关资料 |
| 🗂 素材管理 | 标题库、关键词库、图片库、作者库、知识库集中管理 |
| 📦 任务自动化 | 任务创建、草稿池、审核、发布、队列执行 |
| 📡 多站点分发 | GEOFlow Agent、WordPress REST 与通用 HTTP API 渠道 |
| 📊 数据分析 | 系统总览、访问日志、AI 爬虫识别和趋势分析 |
| 🎨 前台与主题 | 多主题支持、SEO 优化、Open Graph、Schema 输出 |
| 🐳 Docker 部署 | Docker Compose 一键部署 |

---

## 🚀 快速开始

### Docker 部署

```bash
# 1. 克隆仓库
git clone https://github.com/shanjungeo/shanjungeo.git
cd shanjungeo

# 2. 配置环境变量
cp .env.example .env
vi .env

# 3. 启动服务
docker compose build
docker compose up -d
```

### 本地部署

**要求：** PHP 8.2+、PostgreSQL、Redis、Composer 2.x

```bash
git clone https://github.com/shanjungeo/shanjungeo.git
cd shanjungeo

cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link

php artisan serve --host=127.0.0.1 --port=8080
```

---

## 🏗 技术栈

| 层级 | 技术 |
|------|------|
| 框架 | Laravel 12 |
| 数据库 | PostgreSQL + pgvector |
| 缓存/队列 | Redis |
| 前端 | Blade + Vite + Tailwind CSS |
| 部署 | Docker Compose |

---

## 📌 项目定位

山君GEO 主要用于 GEO（生成式引擎优化）内容运营场景，帮助企业围绕知识库、内容生成、内容审核、多站点发布和数据分析建立标准化工作流。

系统适用于：

- GEO 内容管理
- AI 内容生成与审核
- 多站点内容分发
- 企业知识库运营
- 搜索引擎与 AI 搜索优化内容生产

---

## 📄 开源协议

本项目基于 Apache License 2.0 开源。

---

## 👤 作者

**阜阳山君**

---

⭐ 如果这个项目对你有帮助，请给一个 Star！
