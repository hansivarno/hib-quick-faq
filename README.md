[![HIB Quick FAQ](.github/assets/banner-1544x500.png)](https://www.hansivar.no/hib-quick-faq.html)

# HIB Quick FAQ

Build a searchable FAQ accordion with categories, links to individual questions, and answers you can edit with blocks.

[Download the plugin ZIP](https://github.com/hansivarno/hib-quick-faq/releases/latest/download/hib-quick-faq.zip) · [User guide](https://www.hansivar.no/hib-quick-faq.html#how) · [Norsk veiledning](https://www.hansivar.no/no/hib-quick-faq.html#how) · [Release history](https://github.com/hansivarno/hib-quick-faq/releases)

WordPress 6.6+ · PHP 8.1+ · English and Norwegian Bokmål

## Features

- Write answers with paragraphs, images, links, and lists.
- Let readers filter by category, search, or follow a link to one answer.
- Reuse a published group by shortcode and optionally add FAQPage structured data.

## Install and update

- **From GitHub with [hub2wp](https://github.com/WP-Autoplugin/hub2wp)** — install `hansivarno/hib-quick-faq` and keep release tracking enabled to receive updates in WordPress.
- **Manual installation** — download `hib-quick-faq.zip` above, go to **Plugins → Add New Plugin → Upload Plugin**, select the ZIP and activate it. To get future releases from GitHub, set up tracking in hub2wp or install each new release manually.

Use one update source per installation. The WordPress.org update information in the packaged readme applies to directory installations once available.

## Get started

Insert HIB Quick FAQ in a page. Write a section heading in the sidebar. Give the first question a title and optional category, then add paragraphs, lists, links or images as answer blocks. Select Add question for more. Use the block mover or drag handle to reorder questions. Each item has duplicate and remove actions. Choose a design and check it on a phone. To reuse an entire top-level group from a published, unprotected page or post, enter [hib_quick_faq source="123" index="1"] with its actual post ID and group number.

```text
[hib_quick_faq items="Where do we meet?|By the red gate.|Arrival" design="cards"]
```

For a plain shortcode, save one row per question in HIB Tools → Quick FAQ, separating the question, answer and optional category with vertical bars. Empty questions and answers are skipped. Give each question a unique permanent link name before sharing it. A visitor can still open answers without JavaScript. Enable FAQPage only for eligible visible answers when your SEO plugin is not already adding that markup.

## Screenshots

![Workshop questions with a search field and an expanded answer.](.github/assets/screenshot-1.png)

Workshop questions with a search field and an expanded answer.

![The settings page shows the FAQ options and a live preview.](.github/assets/screenshot-2.png)

The settings page shows the FAQ options and a live preview.

![Editing workshop questions in the WordPress block editor.](.github/assets/screenshot-3.png)

Editing workshop questions in the WordPress block editor.

![A visitor narrows the questions with a search on a phone.](.github/assets/screenshot-4.png)

A visitor narrows the questions with a search on a phone.

## Support and licensing

[Get help from HIB Tools](https://www.hansivar.no/shop/support/) · [Browse HIB Essentials](https://www.hansivar.no/shop/free/)

Released under [GPL-2.0-or-later](LICENSE.txt). See [credits and source information](readme.txt) for bundled libraries and fonts.

Stable tag: 1.0.2
