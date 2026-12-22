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

Bludit: het eenvoudige, snelle en flexibele CMS.

Met Bludit bouw je in enkele seconden je eigen website of blog. Het is volledig gratis, open source en eenvoudig in gebruik. Bludit slaat inhoud op in JSON-formaat, waardoor je geen database hoeft te installeren of configureren. Je hebt alleen een webserver met PHP-ondersteuning nodig.

Als flat-file-CMS biedt Bludit ongekende flexibiliteit en snelheid. Dankzij ondersteuning voor zowel Markdown als HTML was het maken en beheren van inhoud nog nooit zo eenvoudig.

## Bronnen

- [Plug-ins](https://plugins.bludit.com)
- [Thema's](https://themes.bludit.com)
- [Documentatie](https://docs.bludit.com)
- Nieuws en aankondigingen: [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- Chat: [Discord](https://discord.gg/CFaXEdZWds)
- Hulp en ondersteuning: [Forum](https://forum.bludit.org)
- Bugmeldingen: [Github Issues](https://github.com/bludit/bludit/issues)

## Vereisten

- Webserver met PHP-ondersteuning.
- PHP 8.0 of hoger.
- PHP-module [mbstring](http://php.net/manual/en/book.mbstring.php) voor volledige UTF-8-ondersteuning.
- PHP-module [gd](http://php.net/manual/en/book.image.php) voor beeldverwerking.
- PHP-module [dom](http://php.net/manual/en/book.dom.php) voor DOM-bewerkingen.
- PHP-module [json](http://php.net/manual/en/book.json.php) voor JSON-bewerkingen.

## Installatie

1. Download de nieuwste versie van de officiële pagina: [Bludit.com](https://www.bludit.com)
2. Pak het zipbestand uit in een map, bijvoorbeeld `bludit`.
3. Upload de map `bludit` naar je webserver of hosting.
4. Ga naar je domein (bijv. https://example.com/bludit/).
5. Volg het installatieprogramma van Bludit om je website in te stellen.

> **Let op — draaien achter Cloudflare, nginx, Apache of een andere reverse proxy:** Bludit leest het IP-adres van de client alleen uit `REMOTE_ADDR`. Proxyheaders zoals `X-Forwarded-For` of `CF-Connecting-IP` worden op PHP-niveau **niet** vertrouwd, omdat elke client ze kan vervalsen. Staat je site achter een reverse proxy, stel de webserver dan zo in dat `REMOTE_ADDR` wordt herschreven naar het echte IP-adres van de client voordat PHP het leest. Anders blokkeert de brute-forceblokkeerlijst van de login de proxy zelf (waardoor na genoeg mislukte pogingen niemand meer kan inloggen) en tellen de bezoekersstatistieken al het verkeer als één bezoeker.
>
> - **Apache** — schakel [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) in en geef de IP-reeksen van je proxy op met `RemoteIPTrustedProxy`. Gebruik voor Cloudflare de header `CF-Connecting-IP` en de IP-reeksen die op [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) en [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6) staan. Bevinden de bezoekers zich op een privénetwerk (intranet) achter een proxy die je zelf beheert, gebruik dan `RemoteIPInternalProxy`, omdat `RemoteIPTrustedProxy` privéadressen van clients negeert.
> - **nginx** — gebruik de ingebouwde module [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) met `set_real_ip_from` + `real_ip_header`.
>
> Voor directe installaties, localhost of een intranet zonder reverse proxy is geen configuratie nodig.

## Snelle installatie om te testen

Je kunt de ingebouwde webserver van PHP (`php -S localhost:8000`) of Docker gebruiken:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Open daarna http://localhost:8000

## Bludit bijwerken

De volgende stappen gelden voor het bijwerken naar elke versie van Bludit binnen dezelfde hoofdversie. De hoofdversie is het eerste cijfer van het versienummer, bijvoorbeeld Bludit v3.x.

1. **Maak een volledige back-up**, zonder discussie: een back-up van alle bestanden en mappen. Kopieer dus ALLE bestanden naar een nieuwe map.
2. **Onthoud welke versie van Bludit je gebruikt**, voor het geval je terug moet.
3. **Download de nieuwste versie** van de [officiële pagina](https://www.bludit.com).
4. **Pak het zipbestand uit**.
5. **Vervang de bestaande bestanden** door de nieuwe, maar **verwijder of vervang de map `bl-content/` niet**: die bevat al je inhoud en instellingen.
6. **Wis je browsercache** en lees de opmerking hieronder.
7. **Log in op het beheergedeelte** en controleer je instellingen.
8. Klaar.

> **Opmerking:** Als je website achter een servercache staat (Cloudflare biedt er bijvoorbeeld standaard een), moet je de bestanden daar ook wissen. Het is ook verstandig om je browsercache te wissen. Bludit probeert de nieuwe bestanden te laden, maar sommige onderdelen, zoals TinyMCE, worden mogelijk niet opnieuw geladen en kunnen problemen in de interface of JavaScript-fouten veroorzaken.

## Steun Bludit

Bludit is open source en gratis te gebruiken, maar als je het project nuttig vindt en de ontwikkeling wilt steunen, kun je bijdragen via [Patreon](https://www.patreon.com/join/bludit). Als blijk van waardering ontvangen supporters Bludit PRO.

Je kunt ook een eenmalige donatie doen om ons te trakteren op koffie of bier. Elke bijdrage helpt ons Bludit te blijven verbeteren en onze gebruikers de best mogelijke ervaring te bieden.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Licentie

Bludit is opensourcesoftware, uitgebracht onder de [MIT-licentie](../../../LICENSE). Meegeleverde bibliotheken van derden behouden hun eigen licenties. Bludit PRO-plug-ins en -thema's vallen niet onder de MIT-licentie.
