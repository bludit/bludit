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

Bludit: CMS đơn giản, nhanh và linh hoạt.

Với Bludit, bạn có thể tạo trang web hoặc blog của riêng mình chỉ trong vài giây. Bludit hoàn toàn miễn phí, mã nguồn mở và dễ sử dụng. Bludit lưu nội dung ở định dạng JSON nên không cần cài đặt hay cấu hình cơ sở dữ liệu. Bạn chỉ cần một máy chủ web có hỗ trợ PHP.

Là một CMS dạng Flat-File, Bludit mang lại sự linh hoạt và tốc độ vượt trội. Nhờ hỗ trợ cả Markdown và HTML, việc tạo và quản lý nội dung trở nên dễ dàng hơn bao giờ hết.

## Tài nguyên

- [Plugin](https://plugins.bludit.com)
- [Giao diện](https://themes.bludit.com)
- [Tài liệu](https://docs.bludit.com)
- Tin tức và thông báo trên [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms), [Reddit](https://www.reddit.com/r/bludit/)
- Trò chuyện trên [Discord](https://discord.gg/CFaXEdZWds)
- Trợ giúp và hỗ trợ trên [Forum](https://forum.bludit.org)
- Báo lỗi trên [Github Issues](https://github.com/bludit/bludit/issues)

## Yêu cầu

- Máy chủ web có hỗ trợ PHP.
- PHP phiên bản 8.0 trở lên.
- Mô-đun PHP [mbstring](http://php.net/manual/en/book.mbstring.php) để hỗ trợ đầy đủ UTF-8.
- Mô-đun PHP [gd](http://php.net/manual/en/book.image.php) để xử lý hình ảnh.
- Mô-đun PHP [dom](http://php.net/manual/en/book.dom.php) để thao tác DOM.
- Mô-đun PHP [json](http://php.net/manual/en/book.json.php) để thao tác JSON.

## Cài đặt

1. Tải phiên bản mới nhất từ trang chính thức: [Bludit.com](https://www.bludit.com)
2. Giải nén tệp zip vào một thư mục, chẳng hạn `bludit`.
3. Tải thư mục `bludit` lên máy chủ web hoặc hosting của bạn.
4. Truy cập tên miền của bạn (ví dụ: https://example.com/bludit/).
5. Làm theo trình cài đặt Bludit để thiết lập trang web.

> **Lưu ý — chạy phía sau Cloudflare, nginx, Apache hoặc một reverse proxy khác:** Bludit chỉ đọc IP của máy khách từ `REMOTE_ADDR`. Các header proxy như `X-Forwarded-For` hoặc `CF-Connecting-IP` **không** được tin cậy ở tầng PHP vì bất kỳ máy khách nào cũng có thể giả mạo chúng. Nếu trang web của bạn nằm sau reverse proxy, hãy cấu hình máy chủ web để ghi lại `REMOTE_ADDR` thành IP thật của máy khách trước khi PHP đọc. Nếu không, danh sách chặn tấn công dò mật khẩu đăng nhập sẽ chặn chính proxy (khiến không ai có thể đăng nhập sau một số lần thử thất bại) và thống kê sẽ tính toàn bộ lưu lượng là một khách truy cập duy nhất.
>
> - **Apache** — bật [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) và khai báo các dải IP của proxy bằng `RemoteIPTrustedProxy`. Với Cloudflare, hãy dùng header `CF-Connecting-IP` và các dải IP được công bố tại [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) và [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). Nếu khách truy cập ở trong mạng riêng (intranet) phía sau một proxy do bạn kiểm soát, hãy dùng `RemoteIPInternalProxy` thay thế, vì `RemoteIPTrustedProxy` bỏ qua địa chỉ riêng của máy khách.
> - **nginx** — dùng mô-đun tích hợp sẵn [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) với `set_real_ip_from` + `real_ip_header`.
>
> Không cần cấu hình khi triển khai trực tiếp, trên localhost hoặc mạng nội bộ mà không có reverse proxy.

## Cài đặt nhanh để thử nghiệm

Bạn có thể dùng máy chủ web tích hợp của PHP (`php -S localhost:8000`) hoặc Docker:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

Sau đó mở http://localhost:8000

## Nâng cấp Bludit

Các bước sau áp dụng khi nâng cấp lên bất kỳ phiên bản Bludit nào trong cùng phiên bản chính. Phiên bản chính là chữ số đầu tiên trong số phiên bản, ví dụ Bludit v3.x.

1. **Sao lưu toàn bộ**, đây là bước bắt buộc, gồm mọi tệp và thư mục. Nghĩa là sao chép TẤT CẢ các tệp vào một thư mục mới.
2. **Ghi nhớ phiên bản Bludit bạn đang dùng** để có thể quay lại khi cần.
3. **Tải phiên bản mới nhất** từ [trang chính thức](https://www.bludit.com).
4. **Giải nén tệp zip**.
5. **Thay thế các tệp hiện có** bằng các tệp mới, nhưng **không xóa hoặc thay thế thư mục `bl-content/`**: thư mục này chứa toàn bộ nội dung và thiết lập của bạn.
6. **Xóa bộ nhớ đệm của trình duyệt** và vui lòng đọc lưu ý bên dưới.
7. **Đăng nhập vào khu vực quản trị** và kiểm tra các thiết lập.
8. Hoàn tất.

> **Lưu ý:** Nếu trang web của bạn nằm sau một hệ thống bộ nhớ đệm phía máy chủ (ví dụ, Cloudflare có sẵn theo mặc định), bạn cũng cần xóa các tệp đã lưu ở đó. Bạn cũng nên xóa bộ nhớ đệm của trình duyệt. Bludit cố gắng tải lại các tệp mới, nhưng một số thành phần như TinyMCE có thể không được tải lại và gây ra sự cố giao diện hoặc lỗi JavaScript.

## Hỗ trợ Bludit

Bludit là mã nguồn mở và miễn phí, nhưng nếu bạn thấy dự án hữu ích và muốn hỗ trợ phát triển, bạn có thể đóng góp trên [Patreon](https://www.patreon.com/join/bludit). Để tri ân, những người ủng hộ sẽ nhận được Bludit PRO.

Nếu muốn, bạn cũng có thể quyên góp một lần để mời chúng tôi một ly cà phê hoặc bia. Mọi đóng góp đều giúp chúng tôi tiếp tục cải thiện Bludit và mang lại trải nghiệm tốt nhất cho người dùng.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Giấy phép

Bludit là phần mềm mã nguồn mở được cấp phép theo [giấy phép MIT](../../../LICENSE). Các thư viện bên thứ ba đi kèm giữ nguyên giấy phép riêng của chúng. Các plugin và giao diện Bludit PRO không thuộc phạm vi giấy phép MIT.
