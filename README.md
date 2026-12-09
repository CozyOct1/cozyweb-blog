# CozyWeb 博客

CozyWeb 主站的 Typecho 部署与 Printer 主题定制，供维护博客、站点导航和分享资源使用。主题基于 [Ouxxxxxjoe/Printer-Typecho](https://github.com/Ouxxxxxjoe/Printer-Typecho)，本站加入了 CozyWeb 标识、分享图片和游戏厅导航。

[![访问 CozyWeb](https://img.shields.io/badge/CozyWeb-博客-176B58)](https://cozyweb.cloud/)
[![Printer 主题许可证](https://img.shields.io/badge/Printer-MIT-176B58)](LICENSE)

## 在现有 Typecho 上启用主题

在已安装的 Typecho 站点中使用。CozyWeb 当前运行 Typecho 1.3.0 和 PHP 8.2。

1. 将本仓库根目录的主题 PHP 文件及 `assets/`、`css/`、`inc/` 和 `screenshot.png` 放到站点的 `usr/themes/Printer/`。
2. 登录 Typecho 后台，在 **控制台 → 外观** 启用 Printer。
3. 打开 [Printer 主题手册](PRINTER.md)，按需要配置站点标识、字体、配色和社交链接。

安装后打开首页和文章页，检查主题、页头导航和图标。容器部署、sitemap 及站点根目录文件见 [部署说明](deploy/README.md)。

## 仓库结构

| 路径 | 用途 |
| --- | --- |
| 根目录 PHP 模板、`assets/`、`css/`、`inc/` | 线上 Printer 主题及 CozyWeb 定制 |
| [`Printerllm/`](Printerllm/README.md) | 上游可选插件，详细行为和开关见插件手册 |
| [`deploy/`](deploy/README.md) | Typecho 容器配置、站点根目录文件和运维脚本 |
| [`PRINTER.md`](PRINTER.md) | 上游主题安装、功能、配置与致谢 |

## 许可与致谢

Printer 主题沿用 [MIT 许可证](LICENSE)。主题和视觉来源见 [上游致谢](PRINTER.md#致谢)。
