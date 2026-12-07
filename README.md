# Riffside Mobile Consult

افزونه مستقل دکمه شناور مشاوره در موبایل برای وردپرس.

- **Version:** 0.1.1
- **Author:** [riffside.ir](https://riffside.ir)
- **WordPress:** 6.0 or later; PHP 7.4 or later

## امکانات

- واتساپ با شماره دارای کد کشور یا لینک معتبر واتساپ
- لینک تلگرام، ویچت و اینستاگرام
- شناسه قابل کپی ویچت، در صورت نداشتن لینک اشتراک‌گذاری
- آدرس قابل تنظیم صفحه تماس یا فرم
- دکمه ضربدر، بستن با Escape و لمس بیرون پنل
- نمایش فقط در عرض ۸۰۰ پیکسل و کمتر
- نمایش «به‌زودی» برای گزینه‌های بدون اطلاعات
- پشتیبانی از راست‌به‌چپ و استفاده از فونت سایت

## نصب

فایل نصب ZIP را از Releases دانلود و از بخش «افزونه‌ها ← افزودن افزونه ← بارگذاری افزونه» نصب کنید. پس از فعال‌سازی، «تنظیمات ← مشاوره شناور» را باز کنید.

اگر آدرس فرم خالی بماند، افزونه از مسیر /contact/#message-form روی همان سایت استفاده می‌کند. برای سایت دیگر، آدرس فرم آن سایت را وارد کنید.

## استقلال و حریم خصوصی

افزونه به قالب خاص یا افزونهٔ دیگری وابسته نیست. قالب باید فراخوانی استاندارد wp_footer را داشته باشد. فایل‌های CSS، JavaScript و آیکون‌ها همراه افزونه‌اند؛ سرویس رهگیری یا اسکریپت خارجی بارگذاری نمی‌شود. اطلاعات کانال‌ها در گزینه rfmc_settings همان وردپرس ذخیره می‌شود و داخل این مخزن قرار ندارد. غیرفعال‌سازی افزونه تنظیمات را حفظ می‌کند.

## Validation

PHP syntax and JavaScript syntax were checked. WordPress integration tests cover input sanitization, enabled/disabled states, empty channels, WeChat ID fallback, contact URL rendering, author and version metadata.

Run against a local WordPress installation with this plugin active:

~~~sh
wp eval-file tests/wp-cli.php --path=/path/to/wordpress
~~~

Mobile UI checks: open/close, close button, Escape, outside click, contact-form navigation, saved settings, and desktop hiding. Social account links remain unconfigured until the site owner provides them.

## License

GPL-2.0-or-later. See LICENSE.
