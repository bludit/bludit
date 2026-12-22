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

Bludit — проста, швидка та гнучка CMS.

З Bludit ви можете створити власний вебсайт або блог за лічені секунди. Це повністю безкоштовна, відкрита та проста у використанні система. Bludit зберігає вміст у форматі JSON, тому не потрібно встановлювати чи налаштовувати базу даних. Потрібен лише вебсервер із підтримкою PHP.

Як Flat-File CMS, Bludit пропонує неперевершену гнучкість і швидкість. А завдяки підтримці Markdown і HTML створювати вміст і керувати ним ще ніколи не було так легко.

## Ресурси

- [Плагіни](https://plugins.bludit.com)
- [Теми](https://themes.bludit.com)
- [Документація](https://docs.bludit.com)
- Новини та оголошення: [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- Спілкування: [Discord](https://discord.gg/CFaXEdZWds)
- Допомога та підтримка: [Forum](https://forum.bludit.org)
- Повідомлення про помилки: [Github Issues](https://github.com/bludit/bludit/issues)

## Вимоги

- Вебсервер із підтримкою PHP.
- PHP версії 8.0 або новішої.
- Модуль PHP [mbstring](http://php.net/manual/en/book.mbstring.php) для повної підтримки UTF-8.
- Модуль PHP [gd](http://php.net/manual/en/book.image.php) для обробки зображень.
- Модуль PHP [dom](http://php.net/manual/en/book.dom.php) для роботи з DOM.
- Модуль PHP [json](http://php.net/manual/en/book.json.php) для роботи з JSON.

## Встановлення

1. Завантажте останню версію з офіційної сторінки: [Bludit.com](https://www.bludit.com)
2. Розпакуйте zip-файл у каталог, наприклад `bludit`.
3. Завантажте каталог `bludit` на свій вебсервер або хостинг.
4. Відкрийте свій домен (наприклад, https://example.com/bludit/).
5. Дотримуйтеся вказівок інсталятора Bludit, щоб налаштувати сайт.

> **Примітка — робота за Cloudflare, nginx, Apache або іншим зворотним проксі:** Bludit бере IP-адресу клієнта лише з `REMOTE_ADDR`. Заголовкам проксі, як-от `X-Forwarded-For` чи `CF-Connecting-IP`, на рівні PHP довіри **немає**, оскільки їх може підробити будь-який клієнт. Якщо ваш сайт працює за зворотним проксі, налаштуйте вебсервер так, щоб він підставляв у `REMOTE_ADDR` справжню IP-адресу клієнта до передачі запиту в PHP. Інакше захист входу від перебору паролів заблокує сам проксі (і після кількох невдалих спроб ніхто не зможе увійти в систему), а статистика рахуватиме весь трафік як одного відвідувача.
>
> - **Apache** — увімкніть [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) і вкажіть діапазони IP-адрес вашого проксі за допомогою `RemoteIPTrustedProxy`. Для Cloudflare використовуйте заголовок `CF-Connecting-IP` і діапазони IP-адрес, опубліковані на [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) та [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Якщо відвідувачі перебувають у приватній мережі (інтранеті) за проксі, який ви контролюєте, використовуйте натомість `RemoteIPInternalProxy`, оскільки `RemoteIPTrustedProxy` ігнорує приватні адреси клієнтів.
> - **nginx** — використовуйте вбудований модуль [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) з `set_real_ip_from` + `real_ip_header`.
>
> Для прямого підключення, localhost або інтранету без зворотного проксі налаштування не потрібне.

## Швидке встановлення для тестування

Ви можете використати вбудований вебсервер PHP (`php -S localhost:8000`) або Docker:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Потім відкрийте http://localhost:8000

## Оновлення Bludit

Наведені кроки підходять для оновлення до будь-якої версії Bludit у межах тієї самої основної версії. Основна версія — це перша цифра в номері версії, наприклад Bludit v3.x.

1. **Зробіть повну резервну копію** — без обговорень, копію всіх файлів і каталогів. Тобто скопіюйте ВСІ файли в нову папку.
2. **Запам'ятайте, яку версію Bludit ви використовуєте**, на випадок повернення до неї.
3. **Завантажте останню версію** з [офіційної сторінки](https://www.bludit.com).
4. **Розпакуйте zip-файл**.
5. **Замініть наявні файли** новими, але **не видаляйте й не замінюйте папку `bl-content/`**: у ній зберігаються весь вміст і налаштування вашого сайту.
6. **Очистьте кеш браузера** та прочитайте примітку нижче.
7. **Увійдіть до панелі адміністратора** та перевірте налаштування.
8. Готово.

> **Примітка:** Якщо ваш сайт працює за серверною системою кешування (наприклад, Cloudflare надає її за замовчуванням), потрібно очистити файли й там. Також варто очистити кеш браузера. Bludit намагається завантажити нові файли, але деякі компоненти, як-от TinyMCE, можуть не оновитися та спричинити проблеми в інтерфейсі або помилки JavaScript.

## Підтримайте Bludit

Bludit має відкритий код і є безкоштовним, але якщо проєкт для вас корисний і ви хочете підтримати його розвиток, зробіть внесок на [Patreon](https://www.patreon.com/join/bludit). На знак подяки прихильники отримують Bludit PRO.

За бажання ви також можете зробити одноразову пожертву, щоб пригостити нас кавою чи пивом. Кожен внесок допомагає нам удосконалювати Bludit і забезпечувати користувачам найкращий досвід.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Ліцензія

Bludit — це програмне забезпечення з відкритим кодом, що поширюється за [ліцензією MIT](../../../LICENSE). Включені до складу сторонні бібліотеки зберігають власні ліцензії. Плагіни й теми Bludit PRO не підпадають під дію ліцензії MIT.
