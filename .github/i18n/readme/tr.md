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

Bludit: Basit, Hızlı ve Esnek CMS.

Bludit ile kendi web sitenizi veya blogunuzu saniyeler içinde oluşturabilirsiniz. Tamamen ücretsiz, açık kaynaklı ve kullanımı kolaydır. Bludit içeriği JSON formatında saklar, bu nedenle veritabanı kurmanız veya yapılandırmanız gerekmez. Tek ihtiyacınız PHP destekli bir web sunucusudur.

Flat-File (düz dosya) bir CMS olan Bludit, üstün esneklik ve hız sunar. Markdown ve HTML desteği sayesinde içerik oluşturmak ve yönetmek hiç bu kadar kolay olmamıştı.

## Kaynaklar

- [Eklentiler](https://plugins.bludit.com)
- [Temalar](https://themes.bludit.com)
- [Belgeler](https://docs.bludit.com)
- Haberler ve duyurular: [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- Sohbet: [Discord](https://discord.gg/CFaXEdZWds)
- Yardım ve destek: [Forum](https://forum.bludit.org)
- Hata bildirimleri: [Github Issues](https://github.com/bludit/bludit/issues)

## Gereksinimler

- PHP destekli web sunucusu.
- PHP 8.0 veya üzeri.
- Tam UTF-8 desteği için PHP [mbstring](http://php.net/manual/en/book.mbstring.php) modülü.
- Görüntü işleme için PHP [gd](http://php.net/manual/en/book.image.php) modülü.
- DOM işlemleri için PHP [dom](http://php.net/manual/en/book.dom.php) modülü.
- JSON işlemleri için PHP [json](http://php.net/manual/en/book.json.php) modülü.

## Kurulum

1. En son sürümü resmi sayfadan indirin: [Bludit.com](https://www.bludit.com)
2. Zip dosyasını `bludit` gibi bir dizine çıkarın.
3. `bludit` dizinini web sunucunuza veya barındırma hesabınıza yükleyin.
4. Alan adınızı ziyaret edin (ör. https://example.com/bludit/).
5. Web sitenizi kurmak için Bludit yükleyicisini izleyin.

> **Not — Cloudflare, nginx, Apache veya başka bir ters proxy arkasında çalıştırma:** Bludit, istemci IP adresini yalnızca `REMOTE_ADDR` değerinden okur. `X-Forwarded-For` veya `CF-Connecting-IP` gibi proxy başlıklarına PHP katmanında **güvenilmez**, çünkü herhangi bir istemci bunları taklit edebilir. Siteniz bir ters proxy arkasındaysa web sunucusunu, PHP okumadan önce `REMOTE_ADDR` değerini gerçek istemci IP adresiyle değiştirecek şekilde yapılandırın. Aksi takdirde oturum açma kaba kuvvet engelleme listesi proxy'nin kendisini engeller (yeterli sayıda başarısız denemeden sonra hiç kimse oturum açamaz) ve ziyaretçi istatistikleri tüm trafiği tek bir ziyaretçi olarak sayar.
>
> - **Apache** — [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) modülünü etkinleştirin ve proxy'nizin IP aralıklarını `RemoteIPTrustedProxy` ile belirtin. Cloudflare için `CF-Connecting-IP` başlığını ve [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) ile [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6) adreslerinde yayımlanan IP aralıklarını kullanın. Ziyaretçiler, sizin denetiminizdeki bir proxy'nin arkasında özel bir ağdaysa (intranet) bunun yerine `RemoteIPInternalProxy` kullanın, çünkü `RemoteIPTrustedProxy` özel istemci adreslerini yok sayar.
> - **nginx** — yerleşik [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) modülünü `set_real_ip_from` + `real_ip_header` ile kullanın.
>
> Ters proxy kullanılmayan doğrudan, localhost veya intranet kurulumları için yapılandırma gerekmez.

## Test için hızlı kurulum

PHP'nin yerleşik web sunucusunu (`php -S localhost:8000`) veya Docker'ı kullanabilirsiniz:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Ardından http://localhost:8000 adresini açın

## Bludit'i Güncelleme

Aşağıdaki adımlar, aynı ana sürüm içindeki herhangi bir Bludit sürümüne güncelleme için geçerlidir. Ana sürüm, sürüm numarasının ilk rakamıdır; örneğin Bludit v3.x.

1. **Tam yedek alın**; bu adım tartışmaya kapalıdır, tüm dosya ve dizinleri yedekleyin. Yani TÜM dosyaları yeni bir klasöre kopyalayın.
2. Olası bir geri dönüş için **hangi Bludit sürümünü kullandığınızı not edin**.
3. [Resmi sayfadan](https://www.bludit.com) **en son sürümü indirin**.
4. **Zip dosyasını çıkarın**.
5. **Mevcut dosyaları** yeni dosyalarla değiştirin, ancak **`bl-content/` klasörünü silmeyin veya değiştirmeyin**: tüm içeriğiniz ve ayarlarınız bu klasördedir.
6. **Tarayıcı önbelleğinizi temizleyin** ve lütfen aşağıdaki notu okuyun.
7. **Yönetim alanına giriş yapın** ve ayarlarınızı kontrol edin.
8. Tamamlandı.

> **Not:** Web siteniz bir sunucu önbellek sisteminin arkasındaysa (örneğin Cloudflare varsayılan olarak bir tane sunar) dosyaları orada da temizlemeniz gerekir. Tarayıcı önbelleğinizi temizlemek de iyi bir fikirdir. Bludit dosyaları yenileriyle yeniden yüklemeye çalışır, ancak TinyMCE gibi bazı bileşenler yeniden yüklenmeyebilir ve arayüzde sorunlara veya JavaScript hatalarına yol açabilir.

## Bludit'i Destekleyin

Bludit açık kaynaklıdır ve ücretsizdir; ancak projeyi faydalı buluyor ve geliştirilmesini desteklemek istiyorsanız [Patreon](https://www.patreon.com/join/bludit) üzerinden katkıda bulunabilirsiniz. Teşekkürümüzün bir göstergesi olarak destekçiler Bludit PRO alır.

Dilerseniz bize bir kahve veya bira ısmarlamak için tek seferlik bağış da yapabilirsiniz. Her katkı, Bludit'i geliştirmeye devam etmemize ve kullanıcılarımıza mümkün olan en iyi deneyimi sunmamıza yardımcı olur.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Lisans

Bludit, [MIT lisansı](../../../LICENSE) ile lisanslanmış açık kaynaklı bir yazılımdır. Birlikte sunulan üçüncü taraf kütüphaneler kendi lisanslarını korur. Bludit PRO eklentileri ve temaları MIT lisansı kapsamında değildir.
