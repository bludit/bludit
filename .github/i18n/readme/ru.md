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

Bludit - простой, быстрый и гибкий CMS.

С Bludit вы можете создать собственный веб-сайт или блог всего за несколько секунд. Это полностью бесплатный, с открытым исходным кодом и простой в использовании CMS. Bludit хранит контент в формате JSON, что устраняет необходимость установки или настройки базы данных. Все, что вам нужно — это веб-сервер с поддержкой PHP.

Как Flat-File CMS, Bludit предлагает непревзойденную гибкость и скорость. Кроме того, с поддержкой как Markdown, так и HTML кода, создание и управление контентом стало еще проще.

## Ресурсы

- [Плагины](https://plugins.bludit.com)
- [Темы](https://themes.bludit.com)
- [Документация](https://docs.bludit.com)
- Новости и объявления в [Твиттере](https://twitter.com/bludit), [Фейсбуке](https://www.facebook.com/bluditcms) и [Реддите](https://www.reddit.com/r/bludit/)
- Общение и чат в [Discord](https://discord.gg/CFaXEdZWds)
- Помощь и поддержка на [форуме](https://forum.bludit.org)
- Сообщения об ошибках на [Github Issues](https://github.com/bludit/bludit/issues)

## Требования

- Веб-сервер с поддержкой PHP.
- PHP версии 8.0 или выше.
- PHP-модуль [mbstring](http://php.net/manual/en/book.mbstring.php) для полной поддержки UTF-8.
- PHP-модуль [gd](http://php.net/manual/en/book.image.php) для обработки изображений.
- PHP-модуль [dom](http://php.net/manual/en/book.dom.php) для работы с DOM.
- PHP-модуль [json](http://php.net/manual/en/book.json.php) для работы с JSON.

## Установка

1. Скачайте последнюю версию с официальной страницы: [Bludit.com](https://www.bludit.com)
2. Распакуйте zip-файл в каталог, например `bludit`.
3. Загрузите каталог `bludit` на ваш веб-сервер или хостинг.
4. Перейдите на ваш домен (например, https://example.com/bludit/).
5. Следуйте установщику Bludit для настройки вашего сайта.

> **Примечание — работа за Cloudflare, nginx, Apache или другим обратным прокси:** Bludit берёт IP-адрес клиента только из `REMOTE_ADDR`. Заголовкам прокси, таким как `X-Forwarded-For` или `CF-Connecting-IP`, на уровне PHP доверия **нет**, поскольку их может подделать любой клиент. Если ваш сайт работает за обратным прокси, настройте веб-сервер так, чтобы он подставлял в `REMOTE_ADDR` реальный IP-адрес клиента до передачи запроса в PHP. Иначе защита входа от перебора паролей заблокирует сам прокси (и после нескольких неудачных попыток никто не сможет войти в систему), а статистика будет считать весь трафик одним посетителем.
>
> - **Apache** — включите [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) и укажите диапазоны IP-адресов вашего прокси с помощью `RemoteIPTrustedProxy`. Для Cloudflare используйте заголовок `CF-Connecting-IP` и диапазоны IP-адресов, опубликованные на [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) и [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Если посетители находятся в частной сети (интранете) за прокси, который вы контролируете, используйте вместо этого `RemoteIPInternalProxy`, поскольку `RemoteIPTrustedProxy` игнорирует частные адреса клиентов.
> - **nginx** — используйте встроенный модуль [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) с `set_real_ip_from` + `real_ip_header`.
>
> При прямом подключении, на localhost или в интранете без обратного прокси настройка не требуется.

## Быстрая установка для тестирования

Вы можете использовать встроенный веб-сервер PHP (`php -S localhost:8000`) или Docker:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Затем откройте http://localhost:8000

## Обновление Bludit

Следующие шаги действительны для обновления до любой версии Bludit той же основной версии. Основная версия - это первая цифра в номере версии, например, Bludit v3.x.

1. **Сделайте полную резервную копию**, никаких обсуждений, полная резервная копия файлов и каталогов. Это означает копирование ВСЕХ файлов в новую папку.
2. **Запомните, какую версию Bludit вы используете** для возможного отката.
3. **Загрузите последнюю версию** с [официальной страницы](https://www.bludit.com).
4. **Извлеките zip-файл**.
5. **Замените существующие файлы** новыми файлами, но **не удаляйте и не заменяйте папку `bl-content/`**: в ней хранятся всё содержимое и настройки вашего сайта.
6. **Очистите кеш браузера**, и пожалуйста, прочитайте примечание ниже.
7. **Войдите в административную область** и проверьте свои настройки.
8. Готово.

> **Примечание:** Если ваш веб-сайт находится за какой-либо системой кеширования сервера (например, Cloudflare предоставляет ее по умолчанию), вам также необходимо очистить файлы там. Также рекомендуется очистить кеш браузера. Bludit пытается перезагрузить файлы с новыми, но некоторые компоненты, такие как TinyMCE, могут не перезагрузиться и вызвать проблемы в пользовательском интерфейсе или вызвать ошибки JavaScript.

## Поддержать Bludit

Bludit - это проект с открытым исходным кодом и бесплатный для использования, но если вы считаете его полезным и хотите поддержать развитие, вы можете сделать пожертвование на [Patreon](https://www.patreon.com/join/bludit). В знак нашей благодарности, поддерживающие получат Bludit PRO.

Если хотите, вы также можете сделать одноразовое пожертвование, чтобы угостить нас кофе или пивом. Каждое пожертвование помогает нам продолжать улучшать Bludit и предоставлять лучший опыт нашим пользователям.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Лицензия

Bludit - это программное обеспечение с открытым исходным кодом, лицензированное по [MIT лицензии](../../../LICENSE). Включённые в состав сторонние библиотеки сохраняют собственные лицензии. Плагины и темы Bludit PRO не подпадают под действие лицензии MIT.
