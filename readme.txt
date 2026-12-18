=== HIB Quick FAQ ===
Contributors: hansivar
Tags: faq, accordion, frequently asked questions, questions
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Build a searchable FAQ accordion with categories, links to individual questions, and answers you can edit with blocks.

== Description ==

Visitors often need one detail buried in a long help page. Group related questions, let readers search the answers and share a link that opens the right explanation.

**Features**

* Write answers with paragraphs, images, links, and lists.
* Let readers filter by category, search, or follow a link to one answer.
* Reuse a published group by shortcode and optionally add FAQPage structured data.

**Ways to use it**

* Categorize festival questions under Tickets, Transport and Access and enable the filter.
* Show a studio timetable with the first question already open by setting its number to 1.

**Getting started**

Insert HIB Quick FAQ in a page. Write a section heading in the sidebar. Give the first question a title and optional category, then add paragraphs, lists, links or images as answer blocks. Select Add question for more. Use the block mover or drag handle to reorder questions. Each item has duplicate and remove actions. Choose a design and check it on a phone. To reuse an entire top-level group from a published, unprotected page or post, enter [hib_quick_faq source="123" index="1"] with its actual post ID and group number.

**Shortcode example**

`[hib_quick_faq items="Where do we meet?|By the red gate.|Arrival" design="cards"]`

For a plain shortcode, save one row per question in HIB Tools → Quick FAQ, separating the question, answer and optional category with vertical bars. Empty questions and answers are skipped. Give each question a unique permanent link name before sharing it. A visitor can still open answers without JavaScript. Enable FAQPage only for eligible visible answers when your SEO plugin is not already adding that markup.

[Read the HIB Quick FAQ guide](https://www.hansivar.no/hib-quick-faq.html#how)

**Privacy**

All features work locally without sharing. See External services for optional, private website sharing.

== External services ==

Website sharing is optional and off by default. Only an administrator who checks the consent box and selects Share once sends the website domain (no URL path), plugin identifier and a random removal key to HIB Tools at plugins.hansivar.no. This lets the developer privately see where this plugin is used. There is no background reporting. The service records the submission time and a hash of the key. It expires after 90 days. To remove it sooner, choose Withdraw and delete submission in this plugin before uninstalling. A withdrawal sends the same three fields to identify your own submission. Uninstalling alone does not contact the service.

[Service terms](https://www.hansivar.no/shop/terms/) · [Privacy policy](https://www.hansivar.no/shop/privacy/)

== Installation ==

1. Install HIB Quick FAQ from Plugins > Add New Plugin or upload the plugin ZIP.
2. Activate it and open HIB Tools > Quick FAQ in your dashboard.
3. Review the defaults in the live preview and save your changes. Add the HIB Quick FAQ block or use the shortcode above to place it in a post or page.

== Frequently Asked Questions ==

= Can I share one answer? =

Yes. Expand a question and copy its Link to answer address. Follow the link on another device to confirm that the correct question opens.

= Can I show several groups on a page? =

Yes. Each group has separate controls and search results. Give them different headings so visitors can tell them apart.

= Will structured data guarantee a special search result? =

No. The option describes your published answers for search engines. Search engines decide how to display them.

= What happens if I deactivate or delete the plugin? =

Deactivation keeps your settings. To remove them on deletion, select Erase settings in Plugin preferences and save before deleting the plugin.

== Screenshots ==

1. Workshop questions with a search field and an expanded answer.
2. The settings page shows the FAQ options and a live preview.
3. Editing workshop questions in the WordPress block editor.
4. A visitor narrows the questions with a search on a phone.

== Changelog ==

= 1.0.2 =

* Add optional, private website sharing for site administrators. Sharing is off by default.
* Allow administrators to withdraw submissions or let them expire after 90 days.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.1 =

* Use literal translation strings and validate settings before preview and save.
* Improve handling of labels, form attributes, and save confirmations.
* Load component styles inside the block editor canvas.

= 1.0.0 =

* First public release of HIB Quick FAQ.
* Organize answers in an accessible accordion with search, categories and links to individual questions.
* Includes US English and Norwegian Bokmål.

== Upgrade Notice ==

= 1.0.2 =

This edition uses WordPress.org updates. Existing settings and content are preserved when you replace the previous HIB edition in place.

== Credits ==

Developed by Hans Ivar Bendiksen, HIB Tools. The settings panel uses Fraunces and Inter under the SIL Open Font License 1.1. Both license notices are included in the fonts folder.

== Source code ==

The PHP, JavaScript, and CSS are included in this plugin. No build step is required to use it.
