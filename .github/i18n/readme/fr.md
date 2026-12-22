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

Bludit - le CMS simple, rapide et flexible.

Avec Bludit, vous pouvez créer votre propre site web ou blog en quelques secondes. Il est complètement gratuit, open-source et facile à utiliser. Bludit stocke le contenu au format JSON, éliminant le besoin d'installer ou de configurer une base de données. Tout ce dont vous avez besoin est un serveur web avec support PHP.

En tant que CMS flat-file, Bludit offre une flexibilité et une vitesse inégalées. De plus, avec le support pour le code Markdown et HTML, créer et gérer du contenu n'a jamais été aussi simple.

## Ressources

- [Plugins](https://plugins.bludit.com)
- [Thèmes](https://themes.bludit.com)
- [Documentation](https://docs.bludit.com)
- Actualités et annonces sur [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms) et [Reddit](https://www.reddit.com/r/bludit/)
- Discussion et chat sur [Discord](https://discord.gg/CFaXEdZWds)
- Aide et support sur [Forum](https://forum.bludit.org)
- Rapports de bugs sur [Github Issues](https://github.com/bludit/bludit/issues)

## Exigences

- Serveur web avec support PHP.
- PHP version 8.0 ou supérieure.
- Module PHP [mbstring](http://php.net/manual/en/book.mbstring.php) pour un support UTF-8 complet.
- Module PHP [gd](http://php.net/manual/en/book.image.php) pour le traitement d'images.
- Module PHP [dom](http://php.net/manual/en/book.dom.php) pour la manipulation DOM.
- Module PHP [json](http://php.net/manual/en/book.json.php) pour la manipulation JSON.

## Installation

1. Téléchargez la dernière version depuis la page officielle : [Bludit.com](https://www.bludit.com)
2. Extrayez le fichier zip dans un répertoire, tel que `bludit`.
3. Téléchargez le répertoire `bludit` sur votre serveur web ou hébergement.
4. Visitez votre domaine (par exemple, https://example.com/bludit/).
5. Suivez l'installateur Bludit pour configurer votre site.

> **Remarque — utilisation derrière Cloudflare, nginx, Apache ou un autre proxy inverse :** Bludit lit l'adresse IP du client uniquement depuis `REMOTE_ADDR`. Les en-têtes de proxy comme `X-Forwarded-For` ou `CF-Connecting-IP` ne sont **pas** considérés comme fiables au niveau de PHP, car n'importe quel client peut les falsifier. Si votre site se trouve derrière un proxy inverse, configurez le serveur web pour qu'il remplace `REMOTE_ADDR` par la véritable adresse IP du client avant que PHP ne la lise. Sinon, la liste de blocage contre les attaques par force brute bloquera le proxy lui-même (et plus personne ne pourra se connecter après un certain nombre de tentatives échouées), et les statistiques compteront tout le trafic comme un seul visiteur.
>
> - **Apache** — activez [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) et indiquez les plages d'adresses IP de votre proxy avec `RemoteIPTrustedProxy`. Pour Cloudflare, utilisez l'en-tête `CF-Connecting-IP` et les plages d'adresses IP publiées sur [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) et [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Si les visiteurs se trouvent sur un réseau privé (intranet) derrière un proxy que vous contrôlez, utilisez plutôt `RemoteIPInternalProxy`, car `RemoteIPTrustedProxy` ignore les adresses privées des clients.
> - **nginx** — utilisez le module intégré [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) avec `set_real_ip_from` + `real_ip_header`.
>
> Aucune configuration n'est nécessaire pour les installations directes, en localhost ou en intranet sans proxy inverse.

## Installation rapide pour tests

Vous pouvez utiliser le serveur web intégré de PHP (`php -S localhost:8000`) ou Docker :

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Ensuite, ouvrez http://localhost:8000

## Mettre à jour Bludit

Les étapes suivantes sont valables pour une mise à jour vers n'importe quelle version de Bludit de la même version majeure. La version majeure est le premier chiffre du numéro de version, par exemple Bludit v3.x.

1. **Faites une sauvegarde complète**, sans discussion : une sauvegarde intégrale des fichiers et des répertoires. Cela signifie copier TOUS les fichiers dans un nouveau dossier.
2. **Notez la version de Bludit que vous utilisez** en vue d'un éventuel retour en arrière.
3. **Téléchargez la dernière version** depuis la [page officielle](https://www.bludit.com).
4. **Extrayez le fichier zip**.
5. **Remplacez les fichiers existants** par les nouveaux fichiers, mais **ne supprimez pas et ne remplacez pas le dossier `bl-content/`** : il contient tout votre contenu et vos paramètres.
6. **Videz le cache de votre navigateur** et lisez la remarque ci-dessous.
7. **Connectez-vous à l'espace d'administration** et vérifiez vos paramètres.
8. Terminé.

> **Remarque :** Si votre site se trouve derrière un système de cache serveur (par exemple, Cloudflare en fournit un par défaut), vous devez également y purger les fichiers. Il est aussi conseillé de vider le cache de votre navigateur. Bludit essaie de recharger les nouveaux fichiers, mais certains composants comme TinyMCE peuvent ne pas se recharger et provoquer des problèmes d'interface ou des erreurs JavaScript.

## Soutenir Bludit

Bludit est open-source et gratuit à utiliser, mais si vous trouvez le projet utile et souhaitez soutenir son développement, vous pouvez contribuer sur [Patreon](https://www.patreon.com/join/bludit). En signe de notre appréciation, les supporters recevront Bludit PRO.

Si vous préférez, vous pouvez également faire un don unique pour nous offrir un café ou une bière. Chaque contribution nous aide à continuer d'améliorer Bludit et à fournir la meilleure expérience possible à nos utilisateurs.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Licence

Bludit est un logiciel open-source sous [licence MIT](../../../LICENSE). Les bibliothèques tierces incluses conservent leurs propres licences. Les plugins et thèmes Bludit PRO ne sont pas couverts par la licence MIT.
