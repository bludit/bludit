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

Bludit - il CMS semplice, veloce e flessibile.

Con Bludit, puoi creare il tuo sito web o blog in pochi secondi. È completamente gratuito, open-source e facile da usare. Bludit memorizza i contenuti in formato JSON, eliminando la necessità di installare o configurare un database. Tutto ciò di cui hai bisogno è un server web con supporto PHP.

Come CMS flat-file, Bludit offre una flessibilità e velocità senza pari. Inoltre, con il supporto per codice Markdown e HTML, creare e gestire contenuti non è mai stato così facile.

## Risorse

- [Plugin](https://plugins.bludit.com)
- [Temi](https://themes.bludit.com)
- [Documentazione](https://docs.bludit.com)
- Notizie e annunci su [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms) e [Reddit](https://www.reddit.com/r/bludit/)
- Conversazioni e chat su [Discord](https://discord.gg/CFaXEdZWds)
- Aiuto e supporto su [Forum](https://forum.bludit.org)
- Segnalazioni di bug su [Github Issues](https://github.com/bludit/bludit/issues)

## Requisiti

- Server web con supporto PHP.
- PHP versione 8.0 o superiore.
- Modulo PHP [mbstring](http://php.net/manual/en/book.mbstring.php) per supporto completo UTF-8.
- Modulo PHP [gd](http://php.net/manual/en/book.image.php) per elaborazione immagini.
- Modulo PHP [dom](http://php.net/manual/en/book.dom.php) per manipolazione DOM.
- Modulo PHP [json](http://php.net/manual/en/book.json.php) per manipolazione JSON.

## Installazione

1. Scarica l'ultima versione dalla pagina ufficiale: [Bludit.com](https://www.bludit.com)
2. Estrai il file zip in una directory, come `bludit`.
3. Carica la directory `bludit` sul tuo server web o hosting.
4. Visita il tuo dominio (ad esempio, https://example.com/bludit/).
5. Segui l'installatore Bludit per configurare il tuo sito.

> **Nota — utilizzo dietro Cloudflare, nginx, Apache o un altro reverse proxy:** Bludit legge l'IP del client solo da `REMOTE_ADDR`. Gli header del proxy come `X-Forwarded-For` o `CF-Connecting-IP` **non** sono considerati attendibili a livello PHP, perché qualsiasi client può falsificarli. Se il tuo sito si trova dietro un reverse proxy, configura il server web in modo che riscriva `REMOTE_ADDR` con l'IP reale del client prima che PHP lo legga; altrimenti la lista di blocco contro gli attacchi di forza bruta al login bloccherà il proxy stesso (impedendo a chiunque di accedere dopo un certo numero di tentativi falliti) e le statistiche conteranno tutto il traffico come un unico visitatore.
>
> - **Apache** — abilita [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) ed elenca gli intervalli IP del tuo proxy con `RemoteIPTrustedProxy`. Per Cloudflare, usa l'header `CF-Connecting-IP` e gli intervalli IP pubblicati su [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) e [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Se i visitatori si trovano in una rete privata (intranet) dietro un proxy che controlli, usa invece `RemoteIPInternalProxy`, perché `RemoteIPTrustedProxy` ignora gli indirizzi privati dei client.
> - **nginx** — usa il modulo integrato [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) con `set_real_ip_from` + `real_ip_header`.
>
> Non è necessaria alcuna configurazione per installazioni dirette, su localhost o in una intranet senza reverse proxy.

## Installazione rapida per test

Puoi usare il server web integrato di PHP (`php -S localhost:8000`) oppure Docker:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Poi apri http://localhost:8000

## Aggiornare Bludit

I seguenti passaggi sono validi per l'aggiornamento a qualsiasi versione di Bludit della stessa versione principale. La versione principale è la prima cifra del numero di versione, ad esempio Bludit v3.x.

1. **Fai un backup completo**, senza discussioni: un backup integrale di file e directory. Significa copiare TUTTI i file in una nuova cartella.
2. **Ricorda quale versione di Bludit stai usando** per un eventuale ripristino.
3. **Scarica l'ultima versione** dalla [pagina ufficiale](https://www.bludit.com).
4. **Estrai il file zip**.
5. **Sostituisci i file esistenti** con i nuovi file, ma **non eliminare né sostituire la cartella `bl-content/`**: contiene tutti i tuoi contenuti e le tue impostazioni.
6. **Svuota la cache del browser** e leggi la nota qui sotto.
7. **Accedi all'area di amministrazione** e controlla le tue impostazioni.
8. Fatto.

> **Nota:** Se il tuo sito si trova dietro un sistema di cache del server (ad esempio, Cloudflare ne fornisce uno per impostazione predefinita), devi eliminare i file anche lì. È inoltre una buona idea svuotare la cache del browser. Bludit cerca di ricaricare i nuovi file, ma alcuni componenti come TinyMCE potrebbero non ricaricarsi e causare problemi nell'interfaccia o errori JavaScript.

## Supporta Bludit

Bludit è open-source e gratuito da usare, ma se trovi il progetto utile e vuoi supportarne lo sviluppo, puoi contribuire su [Patreon](https://www.patreon.com/join/bludit). Come segno della nostra apprezzamento, i sostenitori riceveranno Bludit PRO.

Se preferisci, puoi anche fare una donazione una tantum per offrirci un caffè o una birra. Ogni contributo ci aiuta a continuare a migliorare Bludit e fornire la migliore esperienza possibile ai nostri utenti.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Licenza

Bludit è software open-source con licenza [MIT](../../../LICENSE). Le librerie di terze parti incluse mantengono le proprie licenze. I plugin e i temi Bludit PRO non sono coperti dalla licenza MIT.
