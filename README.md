# 响应式多端自适应官网 (ThinkPHP 8.x + WindCSS)

基于 ThinkPHP 8.2 和 WindCSS 构建的现代化响应式网站，支持 PC、平板、移动端完美适配，采用 Docker 容器化部署。

## 🛠 技术栈

- **Frontend**: ThinkPHP View Engine + WindCSS Runtime CDN
- **Backend**: ThinkPHP 8.2 (PHP 8.2-FPM)
- **Database**: MySQL 8.0 (utf8mb4)
- **Web Server**: Nginx Alpine
- **Container**: Docker + Docker Compose

## ✨ 核心功能

### 前台功能
- ✅ 响应式首页（支持 PC/平板/移动端）
- ✅ 文章列表展示（带分页）
- ✅ 文章详情页
- ✅ 现代化 UI 设计（WindCSS + 玻璃态效果）
- ✅ 移动端菜单适配

### 后台管理功能
- ✅ 用户认证系统（登录/注册/退出）
- ✅ 文章管理（CRUD 完整功能）
  - 创建文章
  - 编辑文章
  - 删除文章
  - 文章列表（带分页）
- ✅ 后台仪表盘
- ✅ 权限中间件保护

### 技术特性
- ✅ 100% 容器化部署
- ✅ ORM 数据库操作（ThinkPHP ORM）
- ✅ 密码加密存储（bcrypt）
- ✅ Session 会话管理
- ✅ 友好的错误页面（404/500）
- ✅ UTF-8 全链路支持（无乱码）

## 🚀 快速启动

### 前置要求
- Docker Desktop 已安装并运行
- 端口 3976 未被占用

### 启动步骤


 **启动容器**
```bash
docker compose up -d --build
```

 **等待启动完成**
容器启动需要 1-2 分钟，等待数据库初始化完成。

 **访问应用**
- 前台首页: http://localhost:3976
- 后台登录: http://localhost:3976/login

### 停止服务
```bash
docker compose down
```

### 查看日志
```bash
docker compose logs -f
```

## 🔗 服务地址

| 服务 | 地址 | 说明 |
|------|------|------|
| 前台首页 | http://localhost:3976 | 响应式官网首页 |
| 后台登录 | http://localhost:3976/login | 管理员登录入口 |
| 后台管理 | http://localhost:3976/admin | 需要登录后访问 |
| 数据库 | db:3306 (内部网络) | 仅容器内部访问 |

## 🧪 测试账号

### 管理员账户
- **用户名**: `admin`
- **密码**: `admin123`

### 前台访问
无需登录，直接访问首页即可体验多端适配效果。

## 📁 项目结构

```
.
├── backend/                 # 后端代码目录
│   ├── app/
│   │   ├── controller/     # 控制器
│   │   │   ├── Index.php   # 前台控制器
│   │   │   ├── Auth.php    # 认证控制器
│   │   │   └── Admin.php   # 后台管理控制器
│   │   ├── model/          # 模型
│   │   │   ├── Article.php # 文章模型
│   │   │   └── User.php    # 用户模型
│   │   └── middleware/     # 中间件
│   │       └── Auth.php    # 认证中间件
│   ├── view/               # 视图模板
│   │   ├── layout.html     # 布局模板
│   │   ├── index/          # 前台视图
│   │   ├── auth/           # 认证视图
│   │   ├── admin/          # 后台视图
│   │   └── error/          # 错误页面
│   ├── route/              # 路由配置
│   ├── config/             # 配置文件
│   ├── public/             # 公共资源
│   ├── init.sql            # 数据库初始化脚本
│   ├── Dockerfile          # PHP 容器配置
│   └── composer.json       # PHP 依赖
├── nginx/                  # Nginx 配置
│   └── conf.d/
│       └── default.conf    # 站点配置
├── docker-compose.yml      # Docker 编排文件
└── README.md              # 项目文档
```

## 🎯 功能路由

### 前台路由
- `GET /` - 首页（文章列表）
- `GET /read/:id` - 文章详情页

### 认证路由
- `GET /login` - 登录页面
- `POST /login` - 处理登录
- `GET /register` - 注册页面
- `POST /register` - 处理注册
- `GET /logout` - 退出登录

### 后台路由（需要登录）
- `GET /admin` - 后台仪表盘
- `GET /admin/articles` - 文章列表
- `GET /admin/article/create` - 创建文章页面
- `POST /admin/article/store` - 保存新文章
- `GET /admin/article/edit/:id` - 编辑文章页面
- `POST /admin/article/update/:id` - 更新文章
- `POST /admin/article/delete/:id` - 删除文章

## 🗄️ 数据库结构

### articles 表
```sql
CREATE TABLE `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### users 表
```sql
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 🔧 开发指南

### 本地开发

1. **修改代码**
   - 后端代码位于 `backend/` 目录
   - 视图模板位于 `backend/view/` 目录
   - 修改后无需重启容器，刷新浏览器即可看到效果

2. **查看日志**
```bash
# 查看所有服务日志
docker compose logs -f

# 查看特定服务日志
docker compose logs -f app
docker compose logs -f web
docker compose logs -f db
```

3. **进入容器**
```bash
# 进入 PHP 容器
docker compose exec app bash

# 进入数据库容器
docker compose exec db mysql -uroot -proot longmao
```

### 添加新功能

1. **创建控制器**
```php
// backend/app/controller/YourController.php
<?php
namespace app\controller;

use app\BaseController;

class YourController extends BaseController
{
    public function index()
    {
        return view('your/index');
    }
}
```

2. **添加路由**
```php
// backend/route/app.php
Route::get('your-route', 'YourController/index');
```

3. **创建视图**
```html
<!-- backend/view/your/index.html -->
{extend name="layout" /}
{block name="content"}
    <h1>Your Content</h1>
{/block}
```

## 🐳 Docker 配置说明

### 服务架构
- **web**: Nginx Alpine - 反向代理和静态文件服务
- **app**: PHP 8.2-FPM - 应用服务器
- **db**: MySQL 8.0 - 数据库服务

### 网络配置
所有服务在 `app-network` 桥接网络中通信：
- Nginx 通过 `app:9000` 连接 PHP-FPM
- PHP 通过 `db:3306` 连接 MySQL

### 数据持久化
- MySQL 数据存储在 Docker Volume `db_data` 中
- 即使删除容器，数据也不会丢失

## 🎨 UI 设计特点

- **WindCSS Runtime**: 无需构建，CDN 实时编译
- **玻璃态效果**: 现代化的毛玻璃背景
- **响应式布局**: 移动端优先设计
- **动画效果**: 流畅的过渡和悬停效果
- **暗色模式**: 后台管理采用深色主题

## 🔒 安全特性

- ✅ 密码 bcrypt 加密存储
- ✅ Session 会话管理
- ✅ 中间件权限验证
- ✅ XSS 防护（模板自动转义）
- ✅ SQL 注入防护（ORM 参数化查询）
- ✅ CSRF 防护（ThinkPHP 内置）
## 📊 性能优化

- ✅ Nginx 静态文件缓存
- ✅ PHP OPcache 启用
- ✅ 数据库连接池
- ✅ 分页查询优化
- ✅ CDN 资源加载

## 🐛 常见问题

### 1. 端口被占用
```bash
# 修改 docker-compose.yml 中的端口映射
ports:
  - "3976:80"  # 改为其他端口，如 "8080:80"
```

### 2. 数据库连接失败
```bash
# 检查容器状态
docker compose ps

# 重启数据库容器
docker compose restart db

# 查看数据库日志
docker compose logs db
```

### 3. 权限问题
```bash
# 修复文件权限
chmod -R 755 backend/
chmod -R 777 backend/runtime/
```

### 4. 清空数据重新初始化
```bash
# 停止并删除所有容器和数据卷
docker compose down -v

# 重新启动
docker compose up -d --build
```

## 📝 更新日志

### v1.0.0 (2026-01-30)
- ✅ 初始版本发布
- ✅ 实现前台文章展示功能
- ✅ 实现用户认证系统
- ✅ 实现后台文章管理（CRUD）
- ✅ 添加分页功能
- ✅ 完善错误处理页面
- ✅ 100% Docker 容器化部署

## 📄 许可证

本项目采用 MIT 许可证。

## 🤝 贡献指南

欢迎提交 Issue 和 Pull Request！

1. Fork 本仓库
2. 创建特性分支 (`git checkout -b feature/AmazingFeature`)
3. 提交更改 (`git commit -m 'Add some AmazingFeature'`)
4. 推送到分支 (`git push origin feature/AmazingFeature`)
5. 开启 Pull Request

## 📧 联系方式

如有问题或建议，请通过以下方式联系：
- 提交 Issue
- 发送邮件

---

**Built with ❤️ using ThinkPHP 8.x & WindCSS**
