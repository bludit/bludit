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

Bludit: CMS yang Sederhana, Cepat, dan Fleksibel.

Dengan Bludit, Anda dapat membuat situs web atau blog sendiri hanya dalam hitungan detik. Bludit sepenuhnya gratis, sumber terbuka, dan mudah digunakan. Bludit menyimpan konten dalam format JSON, sehingga tidak perlu memasang atau mengonfigurasi basis data. Anda hanya memerlukan server web dengan dukungan PHP.

Sebagai CMS Flat-File, Bludit menawarkan fleksibilitas dan kecepatan yang luar biasa. Dengan dukungan Markdown dan HTML, membuat dan mengelola konten menjadi lebih mudah dari sebelumnya.

## Sumber Daya

- [Plugin](https://plugins.bludit.com)
- [Tema](https://themes.bludit.com)
- [Dokumentasi](https://docs.bludit.com)
- Berita dan pengumuman di [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- Obrolan di [Discord](https://discord.gg/CFaXEdZWds)
- Bantuan dan dukungan di [Forum](https://forum.bludit.org)
- Laporan bug di [Github Issues](https://github.com/bludit/bludit/issues)

## Persyaratan

- Server web dengan dukungan PHP.
- PHP versi 8.0 atau lebih tinggi.
- Modul PHP [mbstring](http://php.net/manual/en/book.mbstring.php) untuk dukungan penuh UTF-8.
- Modul PHP [gd](http://php.net/manual/en/book.image.php) untuk pemrosesan gambar.
- Modul PHP [dom](http://php.net/manual/en/book.dom.php) untuk manipulasi DOM.
- Modul PHP [json](http://php.net/manual/en/book.json.php) untuk manipulasi JSON.

## Instalasi

1. Unduh versi terbaru dari halaman resmi: [Bludit.com](https://www.bludit.com)
2. Ekstrak berkas zip ke sebuah direktori, misalnya `bludit`.
3. Unggah direktori `bludit` ke server web atau hosting Anda.
4. Kunjungi domain Anda (misalnya https://example.com/bludit/).
5. Ikuti penginstal Bludit untuk menyiapkan situs web Anda.

> **Catatan — berjalan di belakang Cloudflare, nginx, Apache, atau reverse proxy lain:** Bludit membaca IP klien hanya dari `REMOTE_ADDR`. Header proxy seperti `X-Forwarded-For` atau `CF-Connecting-IP` **tidak** dipercaya di lapisan PHP karena klien mana pun dapat memalsukannya. Jika situs Anda berada di belakang reverse proxy, konfigurasikan server web agar menulis ulang `REMOTE_ADDR` menjadi IP klien yang sebenarnya sebelum dibaca PHP. Jika tidak, daftar blokir brute-force pada login akan memblokir proxy itu sendiri (sehingga tidak ada yang bisa login setelah sejumlah percobaan gagal) dan statistik pengunjung akan menghitung semua lalu lintas sebagai satu pengunjung.
>
> - **Apache** — aktifkan [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) dan cantumkan rentang IP proxy Anda dengan `RemoteIPTrustedProxy`. Untuk Cloudflare, gunakan header `CF-Connecting-IP` dan rentang IP yang dipublikasikan di [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) dan [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Jika pengunjung berada di jaringan privat (intranet) di belakang proxy yang Anda kendalikan, gunakan `RemoteIPInternalProxy` sebagai gantinya, karena `RemoteIPTrustedProxy` mengabaikan alamat privat klien.
> - **nginx** — gunakan modul bawaan [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) dengan `set_real_ip_from` + `real_ip_header`.
>
> Tidak diperlukan konfigurasi untuk pemasangan langsung, localhost, atau intranet tanpa reverse proxy.

## Instalasi cepat untuk pengujian

Anda dapat menggunakan server web bawaan PHP (`php -S localhost:8000`) atau Docker:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Lalu buka http://localhost:8000

## Memperbarui Bludit

Langkah-langkah berikut berlaku untuk pembaruan ke versi Bludit mana pun dalam versi mayor yang sama. Versi mayor adalah angka pertama pada nomor versi, misalnya Bludit v3.x.

1. **Buat cadangan lengkap**, tanpa kompromi, untuk semua berkas dan direktori. Artinya, salin SEMUA berkas ke folder baru.
2. **Ingat versi Bludit yang Anda gunakan** untuk kemungkinan kembali ke versi tersebut.
3. **Unduh versi terbaru** dari [halaman resmi](https://www.bludit.com).
4. **Ekstrak berkas zip**.
5. **Ganti berkas yang ada** dengan berkas baru, tetapi **jangan hapus atau ganti folder `bl-content/`**: folder ini berisi semua konten dan pengaturan Anda.
6. **Bersihkan cache peramban Anda**, dan harap baca catatan di bawah.
7. **Masuk ke area admin** dan periksa pengaturan Anda.
8. Selesai.

> **Catatan:** Jika situs web Anda berada di belakang sistem cache server (misalnya, Cloudflare menyediakannya secara bawaan), Anda juga perlu menghapus cache berkas di sana. Sebaiknya bersihkan juga cache peramban Anda. Bludit mencoba memuat ulang berkas yang baru, tetapi beberapa komponen seperti TinyMCE mungkin tidak dimuat ulang dan dapat menimbulkan masalah pada antarmuka atau kesalahan JavaScript.

## Dukung Bludit

Bludit bersifat sumber terbuka dan gratis, tetapi jika Anda merasa proyek ini bermanfaat dan ingin mendukung pengembangannya, Anda dapat berkontribusi di [Patreon](https://www.patreon.com/join/bludit). Sebagai tanda terima kasih, para pendukung akan menerima Bludit PRO.

Jika mau, Anda juga dapat memberikan donasi satu kali untuk mentraktir kami kopi atau bir. Setiap kontribusi membantu kami terus menyempurnakan Bludit dan memberikan pengalaman terbaik bagi pengguna.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Lisensi

Bludit adalah perangkat lunak sumber terbuka di bawah [lisensi MIT](../../../LICENSE). Pustaka pihak ketiga yang disertakan tetap menggunakan lisensinya masing-masing. Plugin dan tema Bludit PRO tidak tercakup dalam lisensi MIT.
