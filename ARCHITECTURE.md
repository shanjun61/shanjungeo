# 山君GEO 系统架构图

```mermaid
graph TB
    subgraph CLIENT["🌐 客户端"]
        BROWSER["浏览器<br/>前台 / 后台"]
        API_CLIENT["API 客户端<br/>第三方系统"]
        AI_CRAWLER["AI 爬虫<br/>GPTBot / ClaudeBot"]
    end

    subgraph EDGE["📡 边缘层"]
        CDN["CDN / 反向代理<br/>Nginx / Caddy"]
        SSL["SSL 终止"]
    end

    subgraph WEB["🖥 Web 服务层 (Docker: app / web)"]
        direction TB
        NGINX["Nginx<br/>静态资源 + 反向代理"]
        PHP_FPM["PHP-FPM 8.4<br/>请求处理"]
        PUBLIC_DIR["public/<br/>index.php 入口"]

        subgraph ROUTES["路由 (routes/)"]
            WEB_R["web.php<br/>前台 + Blade 后台"]
            API_R["api.php<br/>REST API v1"]
            CONSOLE_R["console.php<br/>Artisan 调度"]
            CHANNELS_R["channels.php<br/>WebSocket"]
        end

        subgraph MIDDLEWARE["中间件管道 (app/Http/Middleware/)"]
            direction LR
            MW_LOCALE["Locale<br/>语言设置"]
            MW_AUTH["Auth<br/>认证校验"]
            MW_LOG["Log<br/>操作日志"]
            MW_API["API<br/>Token/Scope"]
            MW_VIEW["View Log<br/>访问记录"]
        end

        subgraph CTRL["控制器 (app/Http/Controllers/)"]
            direction LR
            subgraph SITE_CTRL["前台 Site"]
                HOME_C["HomeController<br/>首页"]
                ARTICLE_C["ArticleController<br/>文章详情"]
                CATEGORY_C["CategoryController<br/>分类列表"]
                ARCHIVE_C["ArchiveController<br/>归档"]
            end
            subgraph ADMIN_CTRL["后台 Admin"]
                AUTH_C["AdminAuthController<br/>登录/登出"]
                DASH_C["DashboardController<br/>仪表盘"]
            end
        end
    end

    subgraph VIEW["🎨 视图层 (resources/views/)"]
        direction TB
        subgraph ADMIN_VIEWS["后台 Blade"]
            ADMIN_LAYOUT["layouts/app.blade.php"]
            ADMIN_AUTH["auth/login.blade.php"]
            ADMIN_DASH["dashboard.blade.php"]
            ADMIN_MODULES["20+ 功能模块视图<br/>articles/ tasks/ distribution/<br/>ai-models/ knowledge-bases/<br/>site-settings/ analytics/ ..."]
        end
        subgraph SITE_VIEWS["前台 Blade"]
            SITE_LAYOUT["site/layout.blade.php"]
            SITE_HOME["site/home.blade.php"]
            SITE_ARTICLE["site/article.blade.php"]
            SITE_CATEGORY["site/category.blade.php"]
            SITE_ARCHIVE["site/archive.blade.php"]
            SITE_PARTIALS["site/partials/<br/>header/ footer/ sidebar"]
        end
        subgraph THEMES["主题包 (theme/)"]
            TOUTIAO["toutiao-news-20260426<br/>头条新闻风格"]
            NETEASE["netease-news-20260507<br/>网易新闻风格"]
            APPLE["apple_support_clone<br/>Apple 支持风格"]
            NETEASE_EN["tdwh-netease-news-en<br/>网易英文版"]
            DEFAULT_T["default<br/>默认主题"]
        end
    end

    subgraph BUSINESS["🧠 业务逻辑层 (app/)"]
        direction TB
        subgraph MODELS["数据模型 (Models/ 34个)"]
            direction LR
            CORE_M["核心: Article<br/>Category Author User Admin"]
            CONTENT_M["内容: Title TitleLibrary<br/>Keyword KeywordLibrary<br/>Image ImageLibrary<br/>KnowledgeBase KnowledgeChunk<br/>Prompt"]
            DIST_M["分发: DistributionChannel<br/>DistributionLog<br/>ArticleDistribution"]
            SYS_M["系统: Task TaskRun<br/>SiteSetting AiModel<br/>SystemUpdateBackup"]
        end

        subgraph PROVIDERS["服务提供者 (Providers/)"]
            APP_PROV["AppServiceProvider<br/>视图合成注册"]
            HORIZON_PROV["HorizonServiceProvider<br/>队列监控授权"]
        end

        subgraph COMPOSERS["视图合成器 (View/Composers/)"]
            SITE_COMP["SiteLayoutComposer<br/>站点名称/导航/版权"]
        end
    end

    subgraph DATA["💾 数据层 (Docker: postgres / redis)"]
        direction LR
        PG[("PostgreSQL 16<br/>+ pgvector 扩展<br/><br/>数据库: shanjun_geo<br/>向量存储: embedding_vector")]
        REDIS[("Redis 7<br/><br/>缓存: cache_store<br/>队列: queue<br/>会话: session<br/>广播: reverb")]
        STORAGE[("存储 (storage/)<br/><br/>本地文件<br/>图片上传<br/>日志文件")]
    end

    subgraph QUEUE["⚡ 队列与调度 (Docker: queue / scheduler)"]
        direction LR
        HORIZON["Laravel Horizon<br/>队列监控面板"]
        QUEUE_WORKER["queue:work redis<br/>队列消费进程<br/>队列: shanjungeo, distribution, default"]
        SCHEDULER["schedule:work<br/>定时任务调度<br/>每分钟扫描"]
        REVERB["Laravel Reverb<br/>WebSocket 服务<br/>实时推送"]
    end

    subgraph DEVOPS["🐳 DevOps (Docker Compose)"]
        direction LR
        COMPOSE["docker-compose.yml<br/>docker-compose.prod.yml"]
        DOCKERFILE["Dockerfile / Dockerfile.prod<br/>PHP 8.4 CLI / FPM"]
        ENTRYPOINT["entrypoint.sh<br/>composer install<br/>migrate + seed<br/>key:generate"]
        NGINX_CONF["nginx/ 配置<br/>站点 + 伪静态"]
    end

    subgraph CONFIG["⚙️ 配置 (config/ + .env)"]
        direction LR
        SHANJUN["shanjungeo.php<br/>站点名称/主题/版本<br/>更新检查/上传限制"]
        DB_CONF["database.php<br/>pgsql + pgvector"]
        QUEUE_CONF["queue.php<br/>Redis 连接"]
        AUTH_CONF["auth.php<br/>Admin Guard"]
        I18N["6 语言包<br/>zh_CN en ja<br/>es ru pt_BR"]
    end

    subgraph STATIC["📦 前端资源"]
        direction LR
        VITE["Vite 构建<br/>vite.config.js"]
        CSS["resources/css/<br/>Tailwind CSS"]
        JS["resources/js/<br/>Alpine.js"]
        ASSETS["public/assets/<br/>图片/字体/图标"]
        THEME_ASSETS["public/themes/<br/>主题静态资源"]
        PREVIEWS["public/previews/<br/>主题预览 HTML"]
    end

    subgraph DB_STRUCTURE["🗄 数据库迁移 (database/migrations/ 30个)"]
        direction LR
        BASE_M["基础表: users<br/>cache jobs"]
        CORE_MIG["核心表: admins<br/>articles categories<br/>authors site_settings"]
        GEO_M["GEO 表: knowledge_bases<br/>knowledge_chunks<br/>ai_models prompts<br/>titles keywords images"]
        DIST_MIG["分发表: distribution_channels<br/>distribution_logs<br/>article_distributions"]
        SYS_MIG["系统表: system_updates<br/>view_logs url_imports"]
    end

    %% 数据流关系
    CLIENT --> EDGE
    EDGE --> WEB
    NGINX --> PUBLIC_DIR
    PUBLIC_DIR --> PHP_FPM
    PHP_FPM --> ROUTES
    ROUTES --> MIDDLEWARE
    MIDDLEWARE --> CTRL
    CTRL --> VIEW
    CTRL --> MODELS
    VIEW --> COMPOSERS
    MODELS --> PG
    MODELS --> REDIS
    QUEUE --> REDIS
    QUEUE --> PG
    PROVIDERS --> COMPOSERS
    COMPOSERS --> VIEW

    %% 样式
    classDef client fill:#e1f5fe,stroke:#0288d1,stroke-width:2px
    classDef edge fill:#f3e5f5,stroke:#7b1fa2,stroke-width:2px
    classDef web fill:#e8f5e9,stroke:#388e3c,stroke-width:2px
    classDef view fill:#fff3e0,stroke:#f57c00,stroke-width:2px
    classDef business fill:#e3f2fd,stroke:#1976d2,stroke-width:2px
    classDef data fill:#fce4ec,stroke:#c62828,stroke-width:2px
    classDef queue fill:#e8eaf6,stroke:#283593,stroke-width:2px
    classDef devops fill:#eceff1,stroke:#546e7a,stroke-width:2px
    classDef config fill:#f1f8e9,stroke:#558b2f,stroke-width:2px

    class CLIENT,BROWSER,API_CLIENT,AI_CRAWLER client
    class EDGE,CDN,SSL edge
    class WEB,NGINX,PHP_FPM,PUBLIC_DIR,ROUTES,MIDDLEWARE,CTRL,SITE_CTRL,ADMIN_CTRL web
    class VIEW,ADMIN_VIEWS,SITE_VIEWS,THEMES view
    class BUSINESS,MODELS,PROVIDERS,COMPOSERS business
    class DATA,PG,REDIS,STORAGE data
    class QUEUE,HORIZON,QUEUE_WORKER,SCHEDULER,REVERB queue
    class DEVOPS,COMPOSE,DOCKERFILE,ENTRYPOINT,NGINX_CONF devops
    class CONFIG,SHANJUN,DB_CONF,QUEUE_CONF,AUTH_CONF,I18N config
```

---

## 📐 分层架构概要

```
┌─────────────────────────────────────────────────────────┐
│                     🌐 客户端                            │
│         浏览器 (前台/后台)  │  API 客户端  │  AI 爬虫      │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────┴───────────────────────────────────┐
│                  📡 边缘层                               │
│         CDN / 反向代理 (Nginx/Caddy) + SSL               │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────┴───────────────────────────────────┐
│               🖥 Web 服务层 (PHP-FPM 8.4)                │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐   │
│  │ 路由      │ │ 中间件    │ │ 控制器    │ │ 视图合成  │   │
│  │ 4 路由文件 │ │ 9 中间件  │ │ 7 控制器  │ │ 1 合成器  │   │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘   │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────┴───────────────────────────────────┐
│                  🎨 视图层                               │
│  ┌────────────────┐ ┌────────────┐ ┌────────────────┐   │
│  │  后台 Blade     │ │  前台 Blade │ │  5 套主题包     │   │
│  │  20+ 功能模块   │ │  4 页面     │ │  (theme/)      │   │
│  └────────────────┘ └────────────┘ └────────────────┘   │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────┴───────────────────────────────────┐
│                  🧠 业务逻辑层                            │
│  ┌──────────────────────────┐ ┌────────────────────┐    │
│  │  34 个 Eloquent 模型      │ │  2 个 ServiceProvider │  │
│  │  核心 / 内容 / 分发 / 系统 │ │  启动 + 注册         │   │
│  └──────────────────────────┘ └────────────────────┘    │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────┴───────────────────────────────────┐
│                    💾 数据层                             │
│  ┌────────────────┐ ┌────────────┐ ┌────────────────┐   │
│  │ PostgreSQL 16   │ │  Redis 7   │ │ 本地文件存储    │   │
│  │ + pgvector      │ │ 缓存/队列   │ │ storage/       │   │
│  └────────────────┘ └────────────┘ └────────────────┘   │
└─────────────────────────────────────────────────────────┘
                      │
┌─────────────────────┴───────────────────────────────────┐
│             ⚡ 队列与调度 (异步)                          │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐   │
│  │ Horizon   │ │ Queue:work│ │ Scheduler │ │ Reverb   │   │
│  │ 监控面板  │ │ 消费进程  │ │ 定时任务  │ │ WebSocket│   │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘   │
└─────────────────────────────────────────────────────────┘
```

---

## 🐳 Docker 服务拓扑

```
                    ┌──────────────┐
                    │   宿主机端口   │
                    │  :18080 HTTP  │
                    │  :18081 WS    │
                    └──────┬───────┘
                           │
              ┌────────────┼────────────┐
              │            │            │
         ┌────┴────┐ ┌────┴────┐ ┌────┴────┐
         │   web   │ │   app   │ │ reverb  │
         │  Nginx  │ │php-fpm  │ │  :8080  │
         │  :80    │→│  :9000  │ │         │
         └─────────┘ └─────────┘ └─────────┘
                           │
         ┌─────────────────┼─────────────────┐
         │                 │                 │
    ┌────┴────┐      ┌────┴────┐      ┌────┴────┐
    │postgres │      │  redis  │      │  queue   │
    │  :5432  │      │  :6379  │      │  worker  │
    │pgvector │      │         │      │          │
    └─────────┘      └─────────┘      └─────────┘
         │                                  │
    ┌────┴────┐                       ┌────┴────┐
    │  init   │                       │scheduler│
    │一次性迁移│                       │schedule │
    │+ seed   │                       │  :work  │
    └─────────┘                       └─────────┘
```

---

## 🗄 核心数据模型 ER

```
┌──────────┐     ┌──────────┐     ┌──────────┐
│  Admin   │     │  Author  │     │ Category │
│ 后台管理员│     │   作者    │     │   分类    │
└────┬─────┘     └────┬─────┘     └────┬─────┘
     │                │                │
     │ 1:N            │ 1:N            │ 1:N
     ▼                ▼                ▼
┌──────────────────────────────────────────────┐
│                  Article                       │
│  文章 (slug, title, content, status, ...)      │
│  is_featured, is_hot, view_count, ...         │
└────┬───────┬───────┬────────┬────────┬───────┘
     │       │       │        │        │
     │ 1:N   │ 1:N   │ N:N    │ 1:N    │ 1:N
     ▼       ▼       ▼        ▼        ▼
┌────────┐┌──────┐┌──────┐┌────────┐┌──────────┐
│Article ││Task  ││Title ││Article ││Article   │
│Image   ││Run   ││      ││Review  ││Distribution│
└────────┘└──────┘└──────┘└────────┘└─────┬────┘
                                           │
                                    ┌──────┴──────┐
                                    │Distribution │
                                    │Channel      │
                                    │分发渠道      │
                                    └─────────────┘

┌──────────────┐    ┌──────────────┐    ┌──────────────┐
│KnowledgeBase │───→│KnowledgeChunk│    │  AiModel     │
│   知识库      │1:N │   知识块      │    │  AI 模型      │
└──────┬───────┘    └──────┬───────┘    └──────────────┘
       │                   │
       │                   │ embedding_vector (pgvector)
       ▼                   ▼
┌──────────────┐    ┌──────────────┐
│  Prompt      │    │  embedding   │
│  提示词模板   │    │  向量索引     │
└──────────────┘    └──────────────┘

┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐
│  Title   │ │ Keyword  │ │  Image   │ │SiteSetting│
│ 标题库    │ │ 关键词库  │ │ 图片库    │ │  站点设置  │
└────┬─────┘ └────┬─────┘ └────┬─────┘ └──────────┘
     │            │            │
     └────────────┼────────────┘
                  │ 关联任务
                  ▼
            ┌──────────┐
            │   Task   │
            │   任务    │
            └──────────┘
```

---

## 🔄 请求生命周期

```
HTTP 请求
    │
    ▼
┌──────────────┐
│  public/     │  ← 入口 index.php
│  index.php   │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│  bootstrap/  │  ← 加载框架, 注册 Provider
│  app.php     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│  HTTP Kernel │  ← 全局中间件
└──────┬───────┘
       │
       ▼
┌──────────────┐
│   Router     │  ← 匹配路由 (web/api)
└──────┬───────┘
       │
       ▼
┌──────────────┐
│  Middleware   │  ← 路由中间件链
│  9 个中间件   │     locale → auth → log → ...
└──────┬───────┘
       │
       ▼
┌──────────────┐
│  Controller  │  ← 业务处理
│  7 个控制器   │     查询 Model → 组装数据
└──────┬───────┘
       │
       ▼
┌──────────────┐
│  View/JSON   │  ← 响应
│  Blade 渲染   │     HTML 页面 / JSON API
│  或 JSON 序列化│
└──────────────┘
```

---

## 🌍 多语言架构

```
lang/
├── zh_CN/          ← 中文简体 (默认)
│   ├── admin.php   ← 后台翻译
│   ├── site.php    ← 前台翻译
│   └── ...
├── en/             ← 英文
├── ja/             ← 日文
├── es/             ← 西班牙文
├── ru/             ← 俄文
└── pt_BR/          ← 葡萄牙文(巴西)

Session locale → Middleware (AdminWebLocale / SiteWebLocale)
              → app()->setLocale()
              → trans() / __() 读取对应语言包
```

---

## 📊 技术栈一览

| 层级 | 技术选型 |
|------|---------|
| 后端框架 | Laravel 12 |
| PHP 版本 | 8.2+ (Docker 8.4) |
| 数据库 | PostgreSQL 16 + pgvector |
| 缓存/队列 | Redis 7 |
| WebSocket | Laravel Reverb |
| 队列监控 | Laravel Horizon |
| 前端构建 | Vite + Tailwind CSS |
| JS 框架 | Alpine.js |
| 容器化 | Docker Compose |
| Web 服务器 | Nginx (生产) / php artisan serve (开发) |
| 进程管理 | PHP-FPM (生产) |
| 包管理 | Composer 2.x / npm |
| 许可协议 | Apache License 2.0 |
