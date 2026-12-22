# [Bludit](https://www.bludit.com/)

[![English](https://img.shields.io/badge/Language-English-blue.svg)](../../../README.md)
[![Español](https://img.shields.io/badge/Language-Español-green.svg)](es.md)
[![العربية](https://img.shields.io/badge/Language-العربية-yellow.svg)](ar.md)
[![中文](https://img.shields.io/badge/Language-中文-red.svg)](zh.md)
[![Français](https://img.shields.io/badge/Language-Français-purple.svg)](fr.md)
[![Deutsch](https://img.shields.io/badge/Language-Deutsch-orange.svg)](de.md)
[![हिंदी](https://img.shields.io/badge/Language-हिंदी-lightblue.svg)](hi.md)
[![日本語](https://img.shields.io/badge/Language-日本語-pink.svg)](ja.md)
[![Português](https://img.shields.io/badge/Language-Português-darkgreen.svg)](pt.md)
[![Русский](https://img.shields.io/badge/Language-Русский-cyan.svg)](ru.md)
[![Italiano](https://img.shields.io/badge/Language-Italiano-brightgreen.svg)](it.md)
[![Türkçe](https://img.shields.io/badge/Language-Türkçe-red.svg)](tr.md)
[![Polski](https://img.shields.io/badge/Language-Polski-crimson.svg)](pl.md)
[![Nederlands](https://img.shields.io/badge/Language-Nederlands-ff6600.svg)](nl.md)
[![Bahasa Indonesia](https://img.shields.io/badge/Language-Bahasa_Indonesia-teal.svg)](id.md)
[![Tiếng Việt](https://img.shields.io/badge/Language-Tiếng_Việt-gold.svg)](vi.md)
[![Українська](https://img.shields.io/badge/Language-Українська-0057b7.svg)](uk.md)
[![한국어](https://img.shields.io/badge/Language-한국어-navy.svg)](ko.md)
[![繁體中文](https://img.shields.io/badge/Language-繁體中文-maroon.svg)](zh-TW.md)

Bludit：簡單、快速且靈活的 CMS。

使用 Bludit，您只需幾秒鐘即可建立自己的網站或部落格。它完全免費、開放原始碼且易於使用。Bludit 以 JSON 格式儲存內容，無須安裝或設定資料庫。您只需要一台支援 PHP 的網頁伺服器。

作為 Flat-File（平面檔案）CMS，Bludit 提供絕佳的靈活性與速度。再加上支援 Markdown 和 HTML，建立與管理內容從未如此簡單。

## 資源

- [外掛](https://plugins.bludit.com)
- [佈景主題](https://themes.bludit.com)
- [說明文件](https://docs.bludit.com)
- 最新消息與公告：[Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- 聊天交流：[Discord](https://discord.gg/CFaXEdZWds)
- 協助與支援：[Forum](https://forum.bludit.org)
- 回報錯誤：[Github Issues](https://github.com/bludit/bludit/issues)

## 系統需求

- 支援 PHP 的網頁伺服器。
- PHP 8.0 或更高版本。
- PHP [mbstring](http://php.net/manual/en/book.mbstring.php) 模組，提供完整的 UTF-8 支援。
- PHP [gd](http://php.net/manual/en/book.image.php) 模組，用於影像處理。
- PHP [dom](http://php.net/manual/en/book.dom.php) 模組，用於 DOM 操作。
- PHP [json](http://php.net/manual/en/book.json.php) 模組，用於 JSON 處理。

## 安裝

1. 從官方頁面下載最新版本：[Bludit.com](https://www.bludit.com)
2. 將 zip 檔解壓縮到目錄中，例如 `bludit`。
3. 將 `bludit` 目錄上傳到您的網頁伺服器或主機。
4. 造訪您的網域（例如 https://example.com/bludit/ ）。
5. 依照 Bludit 安裝程式的指示設定您的網站。

> **注意 — 在 Cloudflare、nginx、Apache 或其他反向代理後方執行：** Bludit 只會從 `REMOTE_ADDR` 讀取用戶端 IP。`X-Forwarded-For` 或 `CF-Connecting-IP` 等代理標頭在 PHP 層**不**受信任，因為任何用戶端都能偽造。如果您的網站位於反向代理後方，請設定網頁伺服器，在 PHP 讀取之前將 `REMOTE_ADDR` 改寫為真實的用戶端 IP；否則，登入防暴力破解封鎖清單會封鎖代理本身（登入失敗達到一定次數後，所有人都會無法登入），且訪客統計會將所有流量計為同一位訪客。
>
> - **Apache** — 啟用 [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html)，並使用 `RemoteIPTrustedProxy` 列出代理的 IP 範圍。若使用 Cloudflare，請使用標頭 `CF-Connecting-IP` 以及 [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) 和 [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6) 上公布的 IP 範圍。如果訪客位於您所控制的代理後方的私人網路（內部網路）中，請改用 `RemoteIPInternalProxy`，因為 `RemoteIPTrustedProxy` 會忽略用戶端的私人位址。
> - **nginx** — 使用內建的 [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) 模組，並設定 `set_real_ip_from` + `real_ip_header`。
>
> 未使用反向代理的直接部署、localhost 或內部網路部署無須任何設定。

## 快速安裝以供測試

您可以使用 PHP 內建的網頁伺服器（`php -S localhost:8000`）或 Docker：

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

然後開啟 http://localhost:8000

## 升級 Bludit

以下步驟適用於升級到相同主要版本中的任何 Bludit 版本。主要版本是版本號碼的第一個數字，例如 Bludit v3.x。

1. **進行完整備份**，這一步沒有商量餘地，請備份所有檔案和目錄。也就是將「所有」檔案複製到新的資料夾。
2. **記下您目前使用的 Bludit 版本**，以便需要時還原。
3. 從[官方頁面](https://www.bludit.com)**下載最新版本**。
4. **解壓縮 zip 檔**。
5. 用新檔案**取代現有檔案**，但**請勿刪除或取代 `bl-content/` 資料夾**：其中包含您的所有內容和設定。
6. **清除瀏覽器快取**，並請閱讀下方的注意事項。
7. **登入管理區**並檢查您的設定。
8. 完成。

> **注意：** 如果您的網站位於伺服器快取系統後方（例如 Cloudflare 預設就會提供），您也需要清除那裡的檔案。建議一併清除瀏覽器快取。Bludit 會嘗試重新載入新檔案，但 TinyMCE 等部分元件可能不會重新載入，進而造成介面問題或 JavaScript 錯誤。

## 支持 Bludit

Bludit 是開放原始碼且可免費使用的軟體。如果您覺得本專案實用並希望支持其開發，可以在 [Patreon](https://www.patreon.com/join/bludit) 上贊助。為表達感謝，贊助者將獲得 Bludit PRO。

您也可以選擇一次性捐款，請我們喝杯咖啡或啤酒。每一份贊助都能幫助我們持續改進 Bludit，並為使用者提供最佳體驗。

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## 授權條款

Bludit 是採用 [MIT 授權條款](../../../LICENSE) 的開放原始碼軟體。隨附的第三方函式庫保留其各自的授權條款。Bludit PRO 外掛與佈景主題不在 MIT 授權條款的涵蓋範圍內。
