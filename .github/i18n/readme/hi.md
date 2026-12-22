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

Bludit - सरल, तेज और लचीला CMS.

Bludit के साथ, आप कुछ सेकंड में अपनी खुद की वेबसाइट या ब्लॉग बना सकते हैं। यह पूरी तरह से मुफ्त, ओपन-सोर्स और उपयोग में आसान है। Bludit सामग्री को JSON प्रारूप में संग्रहीत करता है, जो डेटाबेस इंस्टॉलेशन या कॉन्फ़िगरेशन की आवश्यकता को समाप्त कर देता है। आपको केवल PHP सपोर्ट वाले वेब सर्वर की आवश्यकता है।

एक Flat-File CMS के रूप में, Bludit अद्वितीय लचीलापन और गति प्रदान करता है। इसके अलावा, Markdown और HTML कोड के समर्थन के साथ, सामग्री बनाना और प्रबंधित करना कभी इतना आसान नहीं रहा।

## संसाधन

- [प्लगइन्स](https://plugins.bludit.com)
- [थीम्स](https://themes.bludit.com)
- [दस्तावेज़ीकरण](https://docs.bludit.com)
- समाचार और घोषणाएं [ट्विटर](https://twitter.com/bludit), [फेसबुक](https://www.facebook.com/bluditcms) और [रेडिट](https://www.reddit.com/r/bludit/) पर
- बातचीत और चैट [डिस्कॉर्ड](https://discord.gg/CFaXEdZWds) पर
- मदद और समर्थन [फोरम](https://forum.bludit.org) पर
- बग रिपोर्ट [गिटहब इश्यूज](https://github.com/bludit/bludit/issues) पर

## आवश्यकताएँ

- PHP सपोर्ट वाला वेबसर्वर।
- PHP v8.0 या उच्च संस्करण।
- पूर्ण UTF-8 समर्थन के लिए PHP [mbstring](http://php.net/manual/en/book.mbstring.php) मॉड्यूल।
- छवि प्रसंस्करण के लिए PHP [gd](http://php.net/manual/en/book.image.php) मॉड्यूल।
- DOM मैनिपुलेशन के लिए PHP [dom](http://php.net/manual/en/book.dom.php) मॉड्यूल।
- JSON मैनिपुलेशन के लिए PHP [json](http://php.net/manual/en/book.json.php) मॉड्यूल।

## इंस्टॉलेशन

1. आधिकारिक पेज से नवीनतम संस्करण डाउनलोड करें: [Bludit.com](https://www.bludit.com)
2. ज़िप फ़ाइल को एक डायरेक्टरी में निकालें, जैसे `bludit`।
3. `bludit` डायरेक्टरी को अपने वेब सर्वर या होस्टिंग पर अपलोड करें।
4. अपना डोमेन विज़िट करें (उदा., https://example.com/bludit/)।
5. अपनी वेबसाइट सेट अप करने के लिए Bludit इंस्टॉलर का पालन करें।

> **नोट — Cloudflare, nginx, Apache या किसी अन्य रिवर्स प्रॉक्सी के पीछे चलाना:** Bludit क्लाइंट का IP केवल `REMOTE_ADDR` से पढ़ता है। `X-Forwarded-For` या `CF-Connecting-IP` जैसे प्रॉक्सी हेडर पर PHP स्तर पर भरोसा **नहीं** किया जाता, क्योंकि कोई भी क्लाइंट उन्हें जाली बना सकता है। यदि आपकी साइट रिवर्स प्रॉक्सी के पीछे है, तो वेब सर्वर को इस तरह कॉन्फ़िगर करें कि PHP तक पहुँचने से पहले `REMOTE_ADDR` में क्लाइंट का असली IP लिखा जाए। अन्यथा लॉगिन की ब्रूट-फ़ोर्स ब्लॉकलिस्ट प्रॉक्सी को ही ब्लॉक कर देगी (पर्याप्त असफल प्रयासों के बाद कोई भी लॉगिन नहीं कर पाएगा) और विज़िटर आँकड़े सारे ट्रैफ़िक को एक ही विज़िटर के रूप में गिनेंगे।
>
> - **Apache** — [`mod_remoteip`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) सक्षम करें और `RemoteIPTrustedProxy` से अपने प्रॉक्सी की IP रेंज सूचीबद्ध करें। Cloudflare के लिए `CF-Connecting-IP` हेडर और [cloudflare.com/ips-v4](https://www.cloudflare.com/ips-v4) तथा [cloudflare.com/ips-v6](https://www.cloudflare.com/ips-v6) पर प्रकाशित IP रेंज का उपयोग करें। यदि विज़िटर आपके नियंत्रण वाले प्रॉक्सी के पीछे किसी निजी नेटवर्क (इंट्रानेट) पर हैं, तो इसके बजाय `RemoteIPInternalProxy` का उपयोग करें, क्योंकि `RemoteIPTrustedProxy` क्लाइंट के निजी पतों को अनदेखा करता है।
> - **nginx** — `set_real_ip_from` + `real_ip_header` के साथ अंतर्निहित [`ngx_http_realip_module`](https://nginx.org/en/docs/http/ngx_http_realip_module.html) मॉड्यूल का उपयोग करें।
>
> रिवर्स प्रॉक्सी के बिना सीधे, localhost या इंट्रानेट पर चलाने के लिए किसी कॉन्फ़िगरेशन की आवश्यकता नहीं है।

## परीक्षण के लिए त्वरित इंस्टॉलेशन

आप PHP बिल्ट-इन वेब सर्वर (`php -S localhost:8000`) या Docker का उपयोग कर सकते हैं:

```bash
docker pull bludit/docker:latest
docker run -d --name bludit -p 8000:80 bludit/docker:latest
```

फिर http://localhost:8000 खोलें

## Bludit का अपग्रेड करें

निम्नलिखित चरण समान मुख्य संस्करण के भीतर Bludit के किसी भी संस्करण में अपग्रेड करने के लिए मान्य हैं। मुख्य संस्करण, संस्करण संख्या का पहला अंक होता है, उदाहरण के लिए Bludit v3.x।

1. **पूरा बैकअप लें**, इसमें कोई बहस नहीं, सभी फ़ाइलों और डायरेक्टरियों का पूरा बैकअप। यानी सभी फ़ाइलों को एक नए फ़ोल्डर में कॉपी करें।
2. संभावित रोलबैक के लिए **याद रखें कि आप Bludit का कौन सा संस्करण उपयोग कर रहे हैं**।
3. [आधिकारिक पेज](https://www.bludit.com) से **नवीनतम संस्करण डाउनलोड करें**।
4. **ज़िप फ़ाइल निकालें**।
5. **मौजूदा फ़ाइलों को** नई फ़ाइलों से बदलें, लेकिन **`bl-content/` फ़ोल्डर को न हटाएँ और न बदलें**: इसमें आपकी सारी सामग्री और सेटिंग्स हैं।
6. **अपने ब्राउज़र का कैश साफ़ करें**, और कृपया नीचे दिया गया नोट पढ़ें।
7. **एडमिन क्षेत्र में लॉग इन करें** और अपनी सेटिंग्स जाँचें।
8. हो गया।

> **नोट:** यदि आपकी वेबसाइट किसी सर्वर कैश सिस्टम के पीछे है (उदाहरण के लिए, Cloudflare डिफ़ॉल्ट रूप से एक प्रदान करता है), तो आपको वहाँ भी फ़ाइलें साफ़ करनी होंगी। अपने ब्राउज़र का कैश साफ़ करना भी अच्छा रहेगा। Bludit नई फ़ाइलों को फिर से लोड करने का प्रयास करता है, लेकिन TinyMCE जैसे कुछ घटक फिर से लोड नहीं हो सकते और UI में समस्याएँ या JavaScript त्रुटियाँ पैदा कर सकते हैं।

## Bludit का समर्थन करें

Bludit ओपन-सोर्स और उपयोग करने के लिए मुफ्त है, लेकिन यदि आपको प्रोजेक्ट उपयोगी लगता है और इसके विकास का समर्थन करना चाहते हैं, तो आप [पैट्रियन](https://www.patreon.com/join/bludit) पर योगदान दे सकते हैं। हमारी सराहना के प्रतीक के रूप में, समर्थक Bludit PRO प्राप्त करेंगे।

यदि आप चाहें, तो आप हमें कॉफी या बीयर खरीदने के लिए एक बार का दान भी कर सकते हैं। हर योगदान हमें Bludit को बेहतर बनाने और हमारे उपयोगकर्ताओं के लिए सर्वोत्तम संभव अनुभव प्रदान करने में मदद करता है।

- [पेपाल](https://www.paypal.me/bludit/10)
- BTC (बिटकॉइन): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (ईथीरियम): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## लाइसेंस

Bludit [MIT लाइसेंस](../../../LICENSE) के तहत लाइसेंस प्राप्त ओपन सोर्स सॉफ्टवेयर है। साथ में शामिल तृतीय-पक्ष लाइब्रेरी अपने-अपने लाइसेंस के अधीन रहती हैं। Bludit PRO के प्लगइन और थीम MIT लाइसेंस के अंतर्गत नहीं आते।
