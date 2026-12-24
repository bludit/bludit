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

Bludit - نظام إدارة المحتوى البسيط والسريع والمرن.

مع Bludit، يمكنك بناء موقعك الإلكتروني أو مدونتك في ثوانٍ معدودة. إنه مجاني تمامًا، مفتوح المصدر، وسهل الاستخدام. يخزن Bludit المحتوى بتنسيق JSON، مما يلغي الحاجة إلى تثبيت أو تهيئة قاعدة بيانات. كل ما تحتاجه هو خادم ويب يدعم PHP.

كـ Flat-File CMS، يقدم Bludit مرونة وسرعة لا مثيل لهما. بالإضافة إلى ذلك، مع دعم كود Markdown وHTML، أصبح إنشاء وإدارة المحتوى أسهل من أي وقت مضى.

## الموارد

- [الإضافات](https://plugins.bludit.com)
- [القوالب](https://themes.bludit.com)
- [الوثائق](https://docs.bludit.com)
- الأخبار والإعلانات على [تويتر](https://twitter.com/bludit)، [فيسبوك](https://www.facebook.com/bluditcms)، و[ريديت](https://www.reddit.com/r/bludit/)
- الحديث والدردشة على [ديسكورد](https://discord.gg/CFaXEdZWds)
- المساعدة والدعم على [المنتدى](https://forum.bludit.org)
- تقارير الأخطاء على [مشكلات غيت هب](https://github.com/bludit/bludit/issues)

## المتطلبات

- خادم ويب يدعم PHP.
- إصدار PHP 8.0 أو أعلى.
- وحدة PHP [mbstring](http://php.net/manual/en/book.mbstring.php) لدعم UTF-8 الكامل.
- وحدة PHP [gd](http://php.net/manual/en/book.image.php) لمعالجة الصور.
- وحدة PHP [dom](http://php.net/manual/en/book.dom.php) للتعامل مع DOM.
- وحدة PHP [json](http://php.net/manual/en/book.json.php) للتعامل مع JSON.

## التثبيت

1. قم بتنزيل الإصدار الأحدث من الصفحة الرسمية: [Bludit.com](https://www.bludit.com)
2. استخرج ملف الـ zip إلى دليل، مثل `bludit`.
3. ارفع دليل `bludit` إلى خادم الويب أو الاستضافة الخاص بك.
4. قم بزيارة نطاقك (مثل https://example.com/bludit/).
5. اتبع مثبت Bludit لإعداد موقعك.

> **ملاحظة — التشغيل خلف Cloudflare أو nginx أو Apache أو أي وكيل عكسي آخر:** يقرأ Bludit عنوان IP الخاص بالعميل من `REMOTE_ADDR` فقط. **لا** يتم الوثوق بترويسات الوكيل مثل `X-Forwarded-For` أو `CF-Connecting-IP` على مستوى PHP لأن أي عميل يمكنه تزويرها. إذا كان موقعك خلف وكيل عكسي، فاضبط خادم الويب ليعيد كتابة `REMOTE_ADDR` إلى عنوان IP الحقيقي للعميل قبل أن يصل إلى PHP، وإلا فإن قائمة الحظر الخاصة بالحماية من هجمات تخمين كلمة المرور ستحظر الوكيل نفسه (مما يمنع الجميع من تسجيل الدخول بعد عدد كافٍ من المحاولات الفاشلة)، وستحسب إحصاءات الزوار كل الزيارات على أنها زائر واحد.
>
> - **Apache** — فعّل [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) وأدرج نطاقات عناوين IP الخاصة بالوكيل باستخدام `RemoteIPTrustedProxy`. بالنسبة إلى Cloudflare، استخدم الترويسة `CF-Connecting-IP` ونطاقات عناوين IP المنشورة على [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) و[cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6). إذا كان الزوار على شبكة خاصة (إنترانت) خلف وكيل تتحكم فيه، فاستخدم `RemoteIPInternalProxy` بدلاً من ذلك، لأن `RemoteIPTrustedProxy` يتجاهل عناوين العملاء الخاصة.
> - **nginx** — استخدم الوحدة المدمجة [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) مع `set_real_ip_from` + `real_ip_header`.
>
> لا يلزم أي إعداد عند التشغيل المباشر أو على localhost أو على شبكة داخلية من دون وكيل عكسي.

## تثبيت سريع للاختبار

يمكنك استخدام خادم الويب المدمج في PHP (`php -S localhost:8000`) أو Docker:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

ثم افتح http://localhost:8000

## ترقية Bludit

الخطوات التالية صالحة للترقية إلى أي إصدار من Bludit ضمن الإصدار الرئيسي نفسه. الإصدار الرئيسي هو الرقم الأول في رقم الإصدار، على سبيل المثال Bludit v3.x.

1. **قم بعمل نسخة احتياطية كاملة**، دون نقاش، نسخة احتياطية كاملة من الملفات والمجلدات. هذا يعني نسخ جميع الملفات إلى مجلد جديد.
2. **تذكّر إصدار Bludit الذي تستخدمه** تحسبًا للحاجة إلى الرجوع إليه.
3. **قم بتنزيل أحدث إصدار** من [الصفحة الرسمية](https://www.bludit.com).
4. **استخرج ملف zip**.
5. **استبدل الملفات الموجودة** بالملفات الجديدة، ولكن **لا تحذف مجلد `bl-content/` ولا تستبدله**: فهو يحتوي على كل المحتوى والإعدادات الخاصة بك.
6. **امسح ذاكرة التخزين المؤقت للمتصفح**، ويرجى قراءة الملاحظة أدناه.
7. **سجّل الدخول إلى منطقة الإدارة** وتحقق من إعداداتك.
8. تم.

> **ملاحظة:** إذا كان موقعك خلف نظام تخزين مؤقت على الخادم (على سبيل المثال، يوفر Cloudflare واحدًا افتراضيًا)، فعليك مسح الملفات هناك أيضًا. ومن الجيد كذلك مسح ذاكرة التخزين المؤقت للمتصفح. يحاول Bludit إعادة تحميل الملفات الجديدة، لكن بعض المكونات مثل TinyMCE قد لا يُعاد تحميلها، مما قد يسبب مشكلات في واجهة المستخدم أو أخطاء JavaScript.

## دعم Bludit

Bludit مفتوح المصدر ومجاني الاستخدام، لكن إذا وجدت المشروع مفيدًا وترغب في دعم تطويره، يمكنك المساهمة على [باتيريون](https://www.patreon.com/join/bludit). كرمز لتقديرنا، سيحصل الداعمون على Bludit PRO.

إذا كنت تفضل، يمكنك أيضًا تقديم تبرع لمرة واحدة لشراء قهوة أو بيرة لنا. كل مساهمة تساعدنا على مواصلة تحسين Bludit وتقديم أفضل تجربة ممكنة لمستخدمينا.

- [باي بال](https://www.paypal.me/bludit/10)
- BTC (بيتكوين): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (إيثريوم): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## الترخيص

Bludit هو برمجية مفتوحة المصدر مرخصة بموجب [ترخيص MIT](../../../LICENSE). تحتفظ مكتبات الأطراف الثالثة المضمنة بتراخيصها الخاصة. لا يشمل ترخيص MIT إضافات وقوالب Bludit PRO.
