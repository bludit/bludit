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

Bludit - o CMS simples, rápido e flexível.

Com o Bludit, você pode criar seu próprio site ou blog em segundos. É completamente gratuito, de código aberto e fácil de usar. O Bludit armazena o conteúdo em formato JSON, eliminando a necessidade de instalação ou configuração de banco de dados. Tudo o que você precisa é de um servidor web com suporte a PHP.

Como um CMS de arquivos planos, o Bludit oferece flexibilidade e velocidade incomparáveis. Além disso, com suporte a código Markdown e HTML, criar e gerenciar conteúdo nunca foi tão fácil.

## Recursos

- [Plugins](https://plugins.bludit.com)
- [Temas](https://themes.bludit.com)
- [Documentação](https://docs.bludit.com)
- Notícias e anúncios no [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms) e [Reddit](https://www.reddit.com/r/bludit/)
- Conversa e chat no [Discord](https://discord.gg/CFaXEdZWds)
- Ajuda e suporte no [Fórum](https://forum.bludit.org)
- Relatórios de bugs no [Github Issues](https://github.com/bludit/bludit/issues)

## Requisitos

- Servidor web com suporte a PHP.
- PHP v8.0 ou versão superior.
- Módulo PHP [mbstring](http://php.net/manual/en/book.mbstring.php) para suporte completo a UTF-8.
- Módulo PHP [gd](http://php.net/manual/en/book.image.php) para processamento de imagens.
- Módulo PHP [dom](http://php.net/manual/en/book.dom.php) para manipulação de DOM.
- Módulo PHP [json](http://php.net/manual/en/book.json.php) para manipulação de JSON.

## Instalação

1. Baixe a versão mais recente da página oficial: [Bludit.com](https://www.bludit.com)
2. Extraia o arquivo zip em um diretório, como `bludit`.
3. Carregue o diretório `bludit` para o seu servidor web ou hospedagem.
4. Visite o seu domínio (ex.: https://example.com/bludit/).
5. Siga o instalador do Bludit para configurar o seu site.

> **Nota — uso atrás do Cloudflare, nginx, Apache ou outro proxy reverso:** o Bludit lê o IP do cliente somente de `REMOTE_ADDR`. Cabeçalhos de proxy como `X-Forwarded-For` ou `CF-Connecting-IP` **não** são considerados confiáveis na camada PHP, pois qualquer cliente pode falsificá-los. Se o seu site estiver atrás de um proxy reverso, configure o servidor web para reescrever `REMOTE_ADDR` com o IP real do cliente antes que o PHP o leia; caso contrário, a lista de bloqueio contra ataques de força bruta no login bloqueará o próprio proxy (impedindo que qualquer pessoa faça login após várias tentativas malsucedidas) e as estatísticas contarão todo o tráfego como um único visitante.
>
> - **Apache** — ative o [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) e liste os intervalos de IP do seu proxy com `RemoteIPTrustedProxy`. Para o Cloudflare, use o cabeçalho `CF-Connecting-IP` e os intervalos de IP publicados em [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) e [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Se os visitantes estiverem em uma rede privada (intranet) atrás de um proxy que você controla, use `RemoteIPInternalProxy`, pois `RemoteIPTrustedProxy` ignora endereços privados de clientes.
> - **nginx** — use o módulo integrado [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) com `set_real_ip_from` + `real_ip_header`.
>
> Nenhuma configuração é necessária para instalações diretas, em localhost ou em intranet sem proxy reverso.

## Instalação rápida para testes

Você pode usar o servidor web integrado do PHP (`php -S localhost:8000`) ou Docker:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Em seguida, abra http://localhost:8000

## Atualizar o Bludit

As etapas a seguir são válidas para atualizar para qualquer versão do Bludit da mesma versão principal. A versão principal é o primeiro dígito no número da versão, por exemplo, Bludit v3.x.

1. **Faça um backup completo**, sem discussão aqui, backup completo dos arquivos e diretórios. Isso significa copiar TODOS os arquivos para uma nova pasta.
2. **Lembre-se de qual versão do Bludit você está usando** para um possível rollback.
3. **Baixe a versão mais recente** da [página oficial](https://www.bludit.com).
4. **Extraia o arquivo zip**.
5. **Substitua os arquivos existentes** pelos novos arquivos, mas **não exclua nem substitua a pasta `bl-content/`**: ela contém todo o seu conteúdo e suas configurações.
6. **Limpe o cache do seu navegador**, e por favor leia a nota abaixo.
7. **Faça login na área de administração** e verifique suas configurações.
8. Concluído.

> **Nota:** Se o seu site estiver atrás de algum tipo de sistema de cache de servidor (por exemplo, Cloudflare fornece um por padrão), você precisa limpar os arquivos lá também. Também é uma boa ideia limpar o cache do seu navegador. O Bludit tenta recarregar os arquivos com os novos, mas alguns componentes como TinyMCE podem não recarregar e provocar problemas na interface do usuário ou gerar erros de JavaScript.

## Apoie o Bludit

O Bludit é de código aberto e gratuito para uso, mas se você achar o projeto útil e quiser apoiar seu desenvolvimento, pode contribuir no [Patreon](https://www.patreon.com/join/bludit). Como sinal de nossa apreciação, os apoiadores receberão o Bludit PRO.

Se preferir, você também pode fazer uma doação única para nos comprar um café ou uma cerveja. Cada contribuição nos ajuda a continuar melhorando o Bludit e fornecer a melhor experiência possível aos nossos usuários.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Licença

O Bludit é software de código aberto licenciado sob a [licença MIT](../../../LICENSE). As bibliotecas de terceiros incluídas mantêm as suas próprias licenças. Os plugins e temas Bludit PRO não são abrangidos pela licença MIT.
