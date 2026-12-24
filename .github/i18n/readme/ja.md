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

Bludit - シンプルで高速で柔軟なCMS。

Bluditを使えば、数秒で自分のウェブサイトやブログを作成できます。完全に無料でオープンソースで使いやすいです。BluditはコンテンツをJSON形式で保存するため、データベースのインストールや設定は必要ありません。必要なのはPHPをサポートするウェブサーバーだけです。

フラットファイルCMSとして、Bluditは比類のない柔軟性と速度を提供します。さらに、MarkdownとHTMLコードのサポートにより、コンテンツの作成と管理がこれまで以上に簡単になりました。

## リソース

- [プラグイン](https://plugins.bludit.com)
- [テーマ](https://themes.bludit.com)
- [ドキュメント](https://docs.bludit.com)
- ニュースと発表は[Twitter](https://twitter.com/bludit)、[Facebook](https://www.facebook.com/bluditcms)、[Reddit](https://www.reddit.com/r/bludit/)で
- トークとチャットは[Discord](https://discord.gg/CFaXEdZWds)で
- ヘルプとサポートは[フォーラム](https://forum.bludit.org)で
- バグレポートは[Github Issues](https://github.com/bludit/bludit/issues)で

## 要件

- PHPをサポートするウェブサーバー。
- PHPバージョン8.0以上。
- UTF-8の完全サポートのためのPHP [mbstring](http://php.net/manual/en/book.mbstring.php)モジュール。
- 画像処理のためのPHP [gd](http://php.net/manual/en/book.image.php)モジュール。
- DOM操作のためのPHP [dom](http://php.net/manual/en/book.dom.php)モジュール。
- JSON操作のためのPHP [json](http://php.net/manual/en/book.json.php)モジュール。

## インストール

1. 公式ページから最新バージョンをダウンロード：[Bludit.com](https://www.bludit.com)
2. zipファイルをディレクトリに展開、例えば`bludit`。
3. `bludit`ディレクトリをウェブサーバーまたはホスティングにアップロード。
4. ドメインにアクセス（例: https://example.com/bludit/）。
5. Bluditインストーラーに従ってサイトを設定。

> **注意 — Cloudflare、nginx、Apache、その他のリバースプロキシの背後で運用する場合：** BluditはクライアントのIPを`REMOTE_ADDR`からのみ読み取ります。`X-Forwarded-For`や`CF-Connecting-IP`などのプロキシヘッダーは、どのクライアントでも偽装できるため、PHP側では信頼**しません**。サイトがリバースプロキシの背後にある場合は、PHPに渡る前に`REMOTE_ADDR`が実際のクライアントIPに書き換えられるようウェブサーバーを設定してください。設定しないと、ログインのブルートフォース対策のブロックリストがプロキシ自体をブロックし（ログイン失敗が一定回数に達すると誰もログインできなくなります）、訪問者統計ではすべてのアクセスが1人の訪問者として集計されます。
>
> - **Apache** — [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html)を有効にし、`RemoteIPTrustedProxy`でプロキシのIP範囲を指定します。Cloudflareの場合は、ヘッダー`CF-Connecting-IP`と、[cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4)および[cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6)で公開されているIP範囲を使用します。訪問者が自分の管理するプロキシの背後のプライベートネットワーク（イントラネット）にいる場合は、代わりに`RemoteIPInternalProxy`を使用してください。`RemoteIPTrustedProxy`はクライアントのプライベートアドレスを無視するためです。
> - **nginx** — 組み込みの[`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html)を`set_real_ip_from` + `real_ip_header`とともに使用します。
>
> リバースプロキシを使用しない直接公開、localhost、イントラネットでの運用では設定は不要です。

## テストのためのクイックインストール

PHPの組み込みウェブサーバー（`php -S localhost:8000`）またはDockerを使用できます：

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

その後 http://localhost:8000 を開いてください

## Bluditのアップグレード

以下の手順は、同じメジャーバージョン内の任意のBluditバージョンへのアップグレードに有効です。メジャーバージョンとはバージョン番号の最初の数字のことで、例えばBludit v3.xです。

1. **完全なバックアップを作成してください**。これは必須です。ファイルとディレクトリをすべてバックアップします。つまり、すべてのファイルを新しいフォルダにコピーします。
2. ロールバックに備えて、**使用中のBluditのバージョンを控えておいてください**。
3. [公式ページ](https://www.bludit.com)から**最新バージョンをダウンロードします**。
4. **zipファイルを展開します**。
5. **既存のファイルを**新しいファイルに置き換えます。ただし、**`bl-content/`フォルダは削除も置き換えもしないでください**。すべてのコンテンツと設定が含まれています。
6. **ブラウザのキャッシュをクリアし**、以下の注意をお読みください。
7. **管理エリアにログインし**、設定を確認します。
8. 完了です。

> **注意：** ウェブサイトがサーバーキャッシュシステムの背後にある場合（例えば、Cloudflareはデフォルトで提供しています）、そちらのファイルも削除する必要があります。ブラウザのキャッシュもクリアすることをお勧めします。Bluditは新しいファイルを再読み込みしようとしますが、TinyMCEなど一部のコンポーネントは再読み込みされず、UIの問題やJavaScriptエラーを引き起こすことがあります。

## Bluditをサポート

Bluditはオープンソースで無料ですが、プロジェクトが有用だと感じて開発をサポートしたい場合は、[Patreon](https://www.patreon.com/join/bludit)で貢献できます。私たちの感謝の印として、サポーターはBludit PROを受け取ります。

好みに応じて、コーヒーやビールを買うための1回限りの寄付も可能です。すべての貢献がBluditの改善とユーザーへの最高の体験提供に役立ちます。

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## ライセンス

Bluditは[MITライセンス](../../../LICENSE)下のオープンソースソフトウェアです。同梱されているサードパーティ製ライブラリには、それぞれのライセンスが適用されます。Bludit PROのプラグインとテーマはMITライセンスの対象外です。
