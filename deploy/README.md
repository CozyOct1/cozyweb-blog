# CozyWeb 博客部署

CozyWeb 主站由 Typecho 1.3.0 与本仓库的 Printer 主题提供。根目录保存当前的主题代码和 CozyWeb 品牌资源，保留了上游许可。

- `typecho/` 保存 Apache/PHP 容器构建文件和 Compose 配置。沿用服务器布局时，将这些文件放入 `/opt/homelab/compose/typecho/`，在同一位置的 `typecho/` 子目录解包 Typecho 1.3.0 的发行文件（`index.php` 应位于该子目录根位置）。先准备 Compose 所需的 `typecho_frontend` 外部 Docker 网络和网站数据目录，再构建容器。发行文件来自 [Typecho Releases](https://github.com/typecho/typecho/releases)。
- `site/` 收录站点根目录的 Apache 重写、robots、sitemap 和 favicon。将这些文件放在已经初始化的 Typecho 网站根目录，并把本仓库的主题文件安装到 `usr/themes/Printer/`，在 Typecho 后台激活。
- `typecho/disable-xmlrpc-pingback.py` 是现有 SQLite 站点的一次性配置迁移。它使用当前生产路径，运行前先备份数据库，并按部署位置调整脚本中的数据库路径。

站点数据库、`config.inc.php` 和 `usr/uploads/` 由部署环境保管。
