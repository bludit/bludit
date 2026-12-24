# [Bludit](https://www.bludit.com/de/)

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

Bludit - das einfache, schnelle und flexible CMS.

Mit Bludit können Sie Ihre eigene Website oder Ihren Blog in Sekunden erstellen. Es ist völlig kostenlos, open-source und einfach zu bedienen. Bludit speichert Inhalte im JSON-Format, sodass keine Datenbankinstallation oder -konfiguration erforderlich ist. Alles, was Sie brauchen, ist ein Webserver mit PHP-Unterstützung.

Als Flat-File-CMS bietet Bludit unvergleichliche Flexibilität und Geschwindigkeit. Zudem macht die Unterstützung für Markdown- und HTML-Code das Erstellen und Verwalten von Inhalten einfacher denn je.

## Ressourcen

- [Plugins](https://plugins.bludit.com)
- [Themes](https://themes.bludit.com)
- [Dokumentation](https://docs.bludit.com)
- Neuigkeiten und Ankündigungen auf [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms) und [Reddit](https://www.reddit.com/r/bludit/)
- Gespräche und Chat auf [Discord](https://discord.gg/CFaXEdZWds)
- Hilfe und Support auf [Forum](https://forum.bludit.org)
- Fehlermeldungen auf [Github Issues](https://github.com/bludit/bludit/issues)

## Anforderungen

- Webserver mit PHP-Unterstützung.
- PHP Version 8.0 oder höher.
- PHP-Modul [mbstring](http://php.net/manual/en/book.mbstring.php) für vollständige UTF-8-Unterstützung.
- PHP-Modul [gd](http://php.net/manual/en/book.image.php) für Bildverarbeitung.
- PHP-Modul [dom](http://php.net/manual/en/book.dom.php) für DOM-Manipulation.
- PHP-Modul [json](http://php.net/manual/en/book.json.php) für JSON-Manipulation.

## Installation

1. Laden Sie die neueste Version von der offiziellen Seite herunter: [Bludit.com](https://www.bludit.com/de/)
2. Entpacken Sie die Zip-Datei in ein Verzeichnis, wie `bludit`.
3. Laden Sie das Verzeichnis `bludit` auf Ihren Webserver oder Ihr Hosting hoch.
4. Besuchen Sie Ihre Domain (z. B. https://example.com/bludit/).
5. Folgen Sie dem Bludit-Installer, um Ihre Website einzurichten.

> **Hinweis — Betrieb hinter Cloudflare, nginx, Apache oder einem anderen Reverse Proxy:** Bludit liest die Client-IP ausschließlich aus `REMOTE_ADDR`. Proxy-Header wie `X-Forwarded-For` oder `CF-Connecting-IP` gelten auf PHP-Ebene als **nicht** vertrauenswürdig, da jeder Client sie fälschen kann. Wenn Ihre Website hinter einem Reverse Proxy läuft, konfigurieren Sie den Webserver so, dass er `REMOTE_ADDR` auf die echte Client-IP umschreibt, bevor PHP sie sieht. Andernfalls sperrt die Brute-Force-Sperrliste der Anmeldung den Proxy selbst (sodass sich nach genügend fehlgeschlagenen Versuchen niemand mehr anmelden kann), und die Besucherstatistik zählt den gesamten Datenverkehr als einen einzigen Besucher.
>
> - **Apache** — Aktivieren Sie [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) und geben Sie die IP-Bereiche Ihres Proxys mit `RemoteIPTrustedProxy` an. Verwenden Sie für Cloudflare den Header `CF-Connecting-IP` und die unter [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) und [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6) veröffentlichten IP-Bereiche. Wenn sich die Besucher in einem privaten Netzwerk (Intranet) hinter einem von Ihnen kontrollierten Proxy befinden, verwenden Sie stattdessen `RemoteIPInternalProxy`, da `RemoteIPTrustedProxy` private Client-Adressen ignoriert.
> - **nginx** — Verwenden Sie das integrierte Modul [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) mit `set_real_ip_from` + `real_ip_header`.
>
> Für direkte, localhost- oder Intranet-Installationen ohne Reverse Proxy ist keine Konfiguration erforderlich.

## Schnelle Installation zum Testen

Sie können den integrierten PHP-Webserver (`php -S localhost:8000`) oder Docker verwenden:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Dann öffnen Sie http://localhost:8000

## Bludit aktualisieren

Die folgenden Schritte gelten für die Aktualisierung auf jede Version von Bludit derselben Hauptversion. Die Hauptversion ist die erste Ziffer in der Versionsnummer, zum Beispiel Bludit v3.x.

1. **Erstellen Sie ein vollständiges Backup**, keine Diskussion hier, vollständiges Backup der Dateien und Verzeichnisse. Das bedeutet, ALLE Dateien in einen neuen Ordner zu kopieren.
2. **Merken Sie sich, welche Version von Bludit Sie verwenden** für ein mögliches Rollback.
3. **Laden Sie die neueste Version** von der [offiziellen Seite](https://www.bludit.com) herunter.
4. **Entpacken Sie die Zip-Datei**.
5. **Ersetzen Sie vorhandene Dateien** durch die neuen Dateien, aber **löschen oder ersetzen Sie nicht den Ordner `bl-content/`**: Er enthält alle Ihre Inhalte und Einstellungen.
6. **Löschen Sie Ihren Browser-Cache**, und lesen Sie bitte den Hinweis unten.
7. **Melden Sie sich im Administrationsbereich an** und überprüfen Sie Ihre Einstellungen.
8. Fertig.

> **Hinweis:** Wenn Ihre Website hinter einem Server-Cache-System steht (z.B. bietet Cloudflare standardmäßig eines an), müssen Sie die Dateien dort ebenfalls löschen. Es ist auch eine gute Idee, Ihren Browser-Cache zu löschen. Bludit versucht, die Dateien mit den neuen zu laden, aber einige Komponenten wie TinyMCE werden möglicherweise nicht neu geladen und können Probleme in der Benutzeroberfläche verursachen oder JavaScript-Fehler werfen.

## Bludit unterstützen

Bludit ist open-source und kostenlos zu verwenden, aber wenn Sie das Projekt nützlich finden und seine Entwicklung unterstützen möchten, können Sie auf [Patreon](https://www.patreon.com/join/bludit) beitragen. Als Zeichen unserer Wertschätzung erhalten Unterstützer Bludit PRO.

Falls gewünscht, können Sie auch eine einmalige Spende machen, um uns einen Kaffee oder ein Bier zu spenden. Jeder Beitrag hilft uns, Bludit weiter zu verbessern und die beste Erfahrung für unsere Nutzer zu bieten.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Lizenz

Bludit ist open-source-Software unter der [MIT-Lizenz](../../../LICENSE). Mitgelieferte Bibliotheken von Drittanbietern behalten ihre eigenen Lizenzen. Bludit PRO-Plugins und -Themes fallen nicht unter die MIT-Lizenz.
