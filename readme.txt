=== MPCash Chat ===
Contributors: mpcashchat
Tags: live chat, chat, customer support, chat widget, africa
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add the MPCash Chat live chat to your WordPress site in one minute: paste your widget key and talk with your visitors.

== Description ==

MPCash Chat lets your visitors talk with you directly from your website. An assistant answers first, then your advisors take over the conversation.

* One field to fill in: your widget key.
* The chat bubble appears on every page of your site.
* Leave the key empty to hide the chat at any time.
* Lightweight: a single script loaded asynchronously, nothing in your database except the key.

== External services ==

This plugin connects to the MPCash Chat service, operated by MPCash, to display the chat widget and exchange messages.

* What is loaded: the script https://search.maximumpublicash.com/chat-api/chat.js, on every front-end page, only when a widget key is saved.
* What is sent: your widget key, the address of the page being visited and the messages the visitor types in the chat. The visitor's browser also sends standard technical information (IP address, browser type) to the service.
* When: when a page of your site is displayed and when a visitor uses the chat.

Service provider: MPCash – https://maximumpublicash.com
Terms of use and privacy policy: https://maximumpublicash.com

== Installation ==

1. In your WordPress dashboard, go to Plugins > Add New and search for "MPCash Chat", then install and activate it.
2. Go to Settings > MPCash Chat.
3. Paste your 32-character widget key and click "Save Changes".
4. Visit your site: the chat bubble is displayed.

== Frequently Asked Questions ==

= Where do I find my widget key? =

Your widget key is given by MPCash when your chat space is created.

= How do I hide the chat? =

Go to Settings > MPCash Chat, empty the key field and save, or deactivate the plugin.

= Does the plugin slow down my site? =

No. The chat script is loaded asynchronously in the footer and does not block the display of your pages.

== Changelog ==

= 1.0.0 =
* First public version.

== Upgrade Notice ==

= 1.0.0 =
First public version.
