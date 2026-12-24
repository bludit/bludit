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

Bludit: 간단하고 빠르며 유연한 CMS.

Bludit을 사용하면 단 몇 초 만에 나만의 웹사이트나 블로그를 만들 수 있습니다. 완전히 무료이고 오픈 소스이며 사용하기 쉽습니다. Bludit은 콘텐츠를 JSON 형식으로 저장하므로 데이터베이스를 설치하거나 설정할 필요가 없습니다. PHP를 지원하는 웹 서버만 있으면 됩니다.

플랫 파일(Flat-File) CMS인 Bludit은 뛰어난 유연성과 속도를 제공합니다. Markdown과 HTML을 모두 지원하여 콘텐츠를 만들고 관리하기가 그 어느 때보다 쉽습니다.

## 리소스

- [플러그인](https://plugins.bludit.com)
- [테마](https://themes.bludit.com)
- [문서](https://docs.bludit.com)
- 소식 및 공지: [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- 채팅: [Discord](https://discord.gg/CFaXEdZWds)
- 도움말 및 지원: [Forum](https://forum.bludit.org)
- 버그 신고: [Github Issues](https://github.com/bludit/bludit/issues)

## 요구 사항

- PHP를 지원하는 웹 서버.
- PHP 8.0 이상.
- 완전한 UTF-8 지원을 위한 PHP [mbstring](http://php.net/manual/en/book.mbstring.php) 모듈.
- 이미지 처리를 위한 PHP [gd](http://php.net/manual/en/book.image.php) 모듈.
- DOM 조작을 위한 PHP [dom](http://php.net/manual/en/book.dom.php) 모듈.
- JSON 처리를 위한 PHP [json](http://php.net/manual/en/book.json.php) 모듈.

## 설치

1. 공식 페이지에서 최신 버전을 다운로드합니다: [Bludit.com](https://www.bludit.com)
2. zip 파일을 `bludit` 같은 디렉터리에 압축 해제합니다.
3. `bludit` 디렉터리를 웹 서버나 호스팅에 업로드합니다.
4. 도메인에 접속합니다(예: https://example.com/bludit/).
5. Bludit 설치 프로그램의 안내에 따라 웹사이트를 설정합니다.

> **참고 — Cloudflare, nginx, Apache 또는 다른 리버스 프록시 뒤에서 실행하는 경우:** Bludit은 클라이언트 IP를 `REMOTE_ADDR`에서만 읽습니다. `X-Forwarded-For`나 `CF-Connecting-IP` 같은 프록시 헤더는 어떤 클라이언트든 위조할 수 있으므로 PHP 계층에서 신뢰하지 **않습니다**. 사이트가 리버스 프록시 뒤에 있다면 PHP가 읽기 전에 `REMOTE_ADDR`를 실제 클라이언트 IP로 바꾸도록 웹 서버를 설정하세요. 그렇지 않으면 로그인 무차별 대입 차단 목록이 프록시 자체를 차단하고(로그인 실패가 일정 횟수를 넘으면 아무도 로그인할 수 없음), 방문자 통계는 모든 트래픽을 한 명의 방문자로 집계합니다.
>
> - **Apache** — [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html)를 활성화하고 `RemoteIPTrustedProxy`로 프록시의 IP 범위를 지정하세요. Cloudflare의 경우 `CF-Connecting-IP` 헤더와 [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) 및 [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6)에 게시된 IP 범위를 사용하세요. 방문자가 직접 관리하는 프록시 뒤의 사설 네트워크(인트라넷)에 있다면 대신 `RemoteIPInternalProxy`를 사용하세요. `RemoteIPTrustedProxy`는 클라이언트의 사설 주소를 무시하기 때문입니다.
> - **nginx** — 내장 모듈 [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html)을 `set_real_ip_from` + `real_ip_header`와 함께 사용하세요.
>
> 리버스 프록시가 없는 직접 연결, localhost 또는 인트라넷 환경에서는 설정이 필요하지 않습니다.

## 테스트용 빠른 설치

PHP 내장 웹 서버(`php -S localhost:8000`) 또는 Docker를 사용할 수 있습니다:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

그런 다음 http://localhost:8000 을 여세요

## Bludit 업그레이드

다음 단계는 동일한 메이저 버전 내의 모든 Bludit 버전으로 업그레이드할 때 적용됩니다. 메이저 버전은 버전 번호의 첫 번째 숫자입니다(예: Bludit v3.x).

1. **전체 백업을 만드세요.** 반드시 모든 파일과 디렉터리를 백업해야 합니다. 즉, 모든 파일을 새 폴더에 복사하세요.
2. 롤백에 대비해 **현재 사용 중인 Bludit 버전을 기억해 두세요**.
3. [공식 페이지](https://www.bludit.com)에서 **최신 버전을 다운로드하세요**.
4. **zip 파일의 압축을 푸세요**.
5. **기존 파일을** 새 파일로 교체하되, **`bl-content/` 폴더는 삭제하거나 교체하지 마세요**. 모든 콘텐츠와 설정이 들어 있습니다.
6. **브라우저 캐시를 지우고** 아래 참고 사항을 읽어 주세요.
7. **관리자 영역에 로그인하여** 설정을 확인하세요.
8. 완료되었습니다.

> **참고:** 웹사이트가 서버 캐시 시스템 뒤에 있다면(예: Cloudflare는 기본으로 제공) 그곳의 파일도 삭제해야 합니다. 브라우저 캐시도 지우는 것이 좋습니다. Bludit은 새 파일을 다시 불러오려고 하지만 TinyMCE 같은 일부 구성 요소는 다시 로드되지 않아 UI 문제나 JavaScript 오류가 발생할 수 있습니다.

## Bludit 후원하기

Bludit은 오픈 소스이며 무료로 사용할 수 있습니다. 프로젝트가 유용하고 개발을 지원하고 싶다면 [Patreon](https://www.patreon.com/join/bludit)에서 후원할 수 있습니다. 감사의 표시로 후원자에게는 Bludit PRO를 제공합니다.

원하신다면 커피나 맥주 한 잔을 사 주는 일회성 기부도 가능합니다. 모든 후원은 Bludit을 계속 개선하고 사용자에게 최상의 경험을 제공하는 데 도움이 됩니다.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## 라이선스

Bludit은 [MIT 라이선스](../../../LICENSE)에 따라 배포되는 오픈 소스 소프트웨어입니다. 함께 제공되는 서드파티 라이브러리에는 각각의 라이선스가 적용됩니다. Bludit PRO 플러그인과 테마에는 MIT 라이선스가 적용되지 않습니다.
