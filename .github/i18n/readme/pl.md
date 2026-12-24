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

Bludit — prosty, szybki i elastyczny CMS.

Z Bludit stworzysz własną stronę internetową lub blog w kilka sekund. Jest całkowicie darmowy, otwartoźródłowy i łatwy w użyciu. Bludit przechowuje treści w formacie JSON, dzięki czemu nie trzeba instalować ani konfigurować bazy danych. Wystarczy serwer WWW z obsługą PHP.

Jako CMS typu Flat-File Bludit zapewnia wyjątkową elastyczność i szybkość. Dzięki obsłudze Markdown i HTML tworzenie treści i zarządzanie nimi nigdy nie było łatwiejsze.

## Zasoby

- [Wtyczki](https://plugins.bludit.com)
- [Motywy](https://themes.bludit.com)
- [Dokumentacja](https://docs.bludit.com)
- Aktualności i ogłoszenia: [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- Czat: [Discord](https://discord.gg/CFaXEdZWds)
- Pomoc i wsparcie: [Forum](https://forum.bludit.org)
- Zgłaszanie błędów: [Github Issues](https://github.com/bludit/bludit/issues)

## Wymagania

- Serwer WWW z obsługą PHP.
- PHP w wersji 8.0 lub nowszej.
- Moduł PHP [mbstring](http://php.net/manual/en/book.mbstring.php) do pełnej obsługi UTF-8.
- Moduł PHP [gd](http://php.net/manual/en/book.image.php) do przetwarzania obrazów.
- Moduł PHP [dom](http://php.net/manual/en/book.dom.php) do operacji na DOM.
- Moduł PHP [json](http://php.net/manual/en/book.json.php) do obsługi formatu JSON.

## Instalacja

1. Pobierz najnowszą wersję z oficjalnej strony: [Bludit.com](https://www.bludit.com)
2. Rozpakuj plik zip do katalogu, na przykład `bludit`.
3. Prześlij katalog `bludit` na swój serwer WWW lub hosting.
4. Otwórz swoją domenę (np. https://example.com/bludit/).
5. Postępuj zgodnie z instalatorem Bludit, aby skonfigurować stronę.

> **Uwaga — działanie za Cloudflare, nginx, Apache lub innym odwrotnym proxy:** Bludit odczytuje adres IP klienta wyłącznie z `REMOTE_ADDR`. Nagłówki proxy, takie jak `X-Forwarded-For` czy `CF-Connecting-IP`, **nie** są uznawane za zaufane w warstwie PHP, ponieważ każdy klient może je sfałszować. Jeśli Twoja strona działa za odwrotnym proxy, skonfiguruj serwer WWW tak, aby zastępował `REMOTE_ADDR` prawdziwym adresem IP klienta, zanim odczyta go PHP. W przeciwnym razie lista blokad chroniąca logowanie przed atakami brute force zablokuje samo proxy (po wystarczającej liczbie nieudanych prób nikt nie będzie mógł się zalogować), a statystyki policzą cały ruch jako jednego odwiedzającego.
>
> - **Apache** — włącz [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) i podaj zakresy adresów IP swojego proxy za pomocą `RemoteIPTrustedProxy`. W przypadku Cloudflare użyj nagłówka `CF-Connecting-IP` oraz zakresów adresów IP opublikowanych na [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) i [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Jeśli odwiedzający korzystają z sieci prywatnej (intranetu) za proxy, które kontrolujesz, użyj zamiast tego `RemoteIPInternalProxy`, ponieważ `RemoteIPTrustedProxy` ignoruje prywatne adresy klientów.
> - **nginx** — użyj wbudowanego modułu [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) z `set_real_ip_from` + `real_ip_header`.
>
> W przypadku instalacji bezpośrednich, na localhost lub w intranecie bez odwrotnego proxy konfiguracja nie jest potrzebna.

## Szybka instalacja do testów

Możesz użyć wbudowanego serwera WWW PHP (`php -S localhost:8000`) lub Dockera:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Następnie otwórz http://localhost:8000

## Aktualizacja Bludit

Poniższe kroki dotyczą aktualizacji do dowolnej wersji Bludit w ramach tej samej wersji głównej. Wersja główna to pierwsza cyfra numeru wersji, na przykład Bludit v3.x.

1. **Wykonaj pełną kopię zapasową** — bez dyskusji, kopię wszystkich plików i katalogów. Oznacza to skopiowanie WSZYSTKICH plików do nowego folderu.
2. **Zapamiętaj, której wersji Bludit używasz**, na wypadek konieczności jej przywrócenia.
3. **Pobierz najnowszą wersję** z [oficjalnej strony](https://www.bludit.com).
4. **Rozpakuj plik zip**.
5. **Zastąp istniejące pliki** nowymi, ale **nie usuwaj ani nie zastępuj folderu `bl-content/`**: zawiera on całą treść i ustawienia Twojej strony.
6. **Wyczyść pamięć podręczną przeglądarki** i przeczytaj poniższą uwagę.
7. **Zaloguj się do panelu administracyjnego** i sprawdź ustawienia.
8. Gotowe.

> **Uwaga:** Jeśli Twoja strona działa za serwerowym systemem pamięci podręcznej (na przykład Cloudflare domyślnie go zapewnia), musisz wyczyścić pliki również tam. Warto też wyczyścić pamięć podręczną przeglądarki. Bludit próbuje ponownie wczytać nowe pliki, ale niektóre komponenty, takie jak TinyMCE, mogą się nie odświeżyć i powodować problemy z interfejsem lub błędy JavaScript.

## Wesprzyj Bludit

Bludit jest otwartoźródłowy i darmowy, ale jeśli uważasz projekt za przydatny i chcesz wesprzeć jego rozwój, możesz to zrobić na [Patreon](https://www.patreon.com/join/bludit). W podziękowaniu wspierający otrzymują Bludit PRO.

Jeśli wolisz, możesz też przekazać jednorazową darowiznę i postawić nam kawę lub piwo. Każde wsparcie pomaga nam ulepszać Bludit i zapewniać użytkownikom jak najlepsze wrażenia.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Licencja

Bludit to oprogramowanie open source udostępniane na [licencji MIT](../../../LICENSE). Dołączone biblioteki innych firm zachowują własne licencje. Wtyczki i motywy Bludit PRO nie są objęte licencją MIT.
