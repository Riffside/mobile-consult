=== Riffside Mobile Consult ===
Contributors: mamadflat
Tags: contact, mobile, whatsapp, telegram, wechat, instagram
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

دکمه شناور مشاوره موبایل. سازنده: riffside.ir

== Description ==
A lightweight, standalone mobile consultation menu by riffside.ir.
Includes WhatsApp, Telegram, WeChat, Instagram and a configurable contact-form URL.
No third-party scripts, analytics, remote fonts or automatic external requests.
Links are opened only when visitors choose a configured channel.
Empty channels display a disabled coming-soon state. WeChat can use a shared URL or a copyable ID.
The native disclosure works without JavaScript; JavaScript adds the close button, Escape and outside-click dismissal, and ID copying.
The widget displays at viewport widths of 800px or less and inherits the site's font.

== Installation ==
1. Upload riffside-mobile-consult-0.1.1.zip through Plugins > Add New > Upload Plugin.
2. Activate Riffside Mobile Consult.
3. Open Settings > مشاوره شناور and enter channel information and the contact-page URL.

== Frequently Asked Questions ==
= Where are settings stored? =
In the rfmc_settings WordPress option. Deactivation preserves settings.

= Does this require a particular theme? =
No. It bundles its own CSS, JavaScript and icons. The theme must include the standard wp_footer hook.

= What happens when no contact URL is configured? =
The form button uses /contact/#message-form on the current site. Change this URL when installing on a different site.

== Changelog ==
= 0.1.1 =
General-purpose public packaging and bilingual documentation.
= 0.1 =
Initial version: mobile floating menu, four social channels, contact form, close button and settings screen.
