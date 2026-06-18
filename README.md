<!-- SEO Meta -->
<!--
  Title: Magento 2 Auto Internal Linking Extension: Crosslinks for Hyva + Luma | Panth Infotech
  Description: Panth Crosslinks automatically converts configured keywords in Magento 2 product, category, and CMS content into internal anchor links. Admin grid for rules, three reference types (URL, product SKU, category ID), per-page and per-keyword limits, time-based activation, excluded-tag safety, and nofollow support. Works on Magento 2.4.4 to 2.4.8 with PHP 8.1 to 8.4. Built by Top Rated Plus Magento developer Kishan Savaliya.
  Keywords: magento 2 internal linking, magento 2 crosslinks extension, magento auto internal links, magento keyword links, magento 2 anchor injection, magento seo internal links, hyva internal linking, luma internal linking, magento 2 contextual links, magento 2 automatic crosslinks
  Author: Kishan Savaliya (Panth Infotech)
  Canonical: https://kishansavaliya.com/magento-2-crosslinks.html
-->

# Magento 2 Auto Internal Linking Extension: Crosslinks for Hyva + Luma

[![Magento 2.4.4 - 2.4.8](https://img.shields.io/badge/Magento-2.4.4%20--%202.4.8-orange?logo=magento&logoColor=white)](https://magento.com)
[![PHP 8.1 - 8.4](https://img.shields.io/badge/PHP-8.1%20--%208.4-blue?logo=php&logoColor=white)](https://php.net)
[![Hyva + Luma](https://img.shields.io/badge/Themes-Hyva%20%2B%20Luma-14b8a6)](https://www.hyva.io)
[![Live Demo & Details](https://img.shields.io/badge/Live%20Demo%20%26%20Details-magento--2--crosslinks-0D9488?style=flat)](https://kishansavaliya.com/magento-2-crosslinks.html)
[![Packagist](https://img.shields.io/badge/Packagist-mage2kishan%2Fmodule--crosslinks-orange?logo=packagist&logoColor=white)](https://packagist.org/packages/mage2kishan/module-crosslinks)
[![Upwork Top Rated Plus](https://img.shields.io/badge/Upwork-Top%20Rated%20Plus-14a800?logo=upwork&logoColor=white)](https://www.upwork.com/freelancers/~016dd1767321100e21)
[![Website](https://img.shields.io/badge/Website-kishansavaliya.com-0D9488)](https://kishansavaliya.com)

> **Automatically turn keywords in your store content into internal links.** Panth Crosslinks scans product descriptions, category descriptions, and CMS pages at render time and injects anchor tags for every keyword you define. Set up rules once in the admin grid and they apply across your entire catalog without touching a single description by hand.

**Product page:** [kishansavaliya.com/magento-2-crosslinks.html](https://kishansavaliya.com/magento-2-crosslinks.html)

---

## Quick Answer

**What is Panth Crosslinks?** It is a Magento 2 internal linking extension that reads an admin-managed list of keyword-to-URL rules and automatically injects anchor tags into product, category, and CMS content at render time.

**What does it add to my store?**

- An **admin grid** where you define keyword rules with a target URL, a product SKU, or a category ID.
- **Automatic link injection** into product descriptions, short descriptions, category descriptions, CMS pages, and CMS blocks.
- **Per-keyword and per-page limits** so pages never get over-linked.
- **Time-based activation** so you can schedule campaign links with start and end dates.
- **Safe rendering** that skips headings, existing anchors, buttons, scripts, and styles.

**Which themes are supported?** Both **Hyva** and **Luma**. The replacement happens on the PHP side before the template renders, so the theme makes no difference.

**What does it need?** Magento 2.4.4 to 2.4.8, PHP 8.1 to 8.4, and the free `mage2kishan/module-core` package.

---

## 🚀 Need Custom Magento 2 Development?

> **Get a free quote for your project in 24 hours** for custom modules, Hyva themes, performance work, M1 to M2 migrations, and Adobe Commerce Cloud.

<p align="center">
  <a href="https://kishansavaliya.com/get-quote">
    <img src="https://img.shields.io/badge/Get%20a%20Free%20Quote%20%E2%86%92-Reply%20within%2024%20hours-DC2626?style=for-the-badge" alt="Get a Free Quote" />
  </a>
</p>

<table>
<tr>
<td width="50%" align="center">

### 🏆 Kishan Savaliya
**Top Rated Plus on Upwork**

[![Hire on Upwork](https://img.shields.io/badge/Hire%20on%20Upwork-Top%20Rated%20Plus-14a800?style=for-the-badge&logo=upwork&logoColor=white)](https://www.upwork.com/freelancers/~016dd1767321100e21)

100% Job Success • 10+ Years Magento Experience
Adobe Certified • Hyva Specialist

</td>
<td width="50%" align="center">

### 🏢 Panth Infotech Agency
**Magento Development Team**

[![Visit Agency](https://img.shields.io/badge/Visit%20Agency-Panth%20Infotech-14a800?style=for-the-badge&logo=upwork&logoColor=white)](https://www.upwork.com/agencies/1881421506131960778/)

Custom Modules • Theme Design • Migrations
Performance • SEO • Adobe Commerce Cloud

</td>
</tr>
</table>

**Visit our website:** [kishansavaliya.com](https://kishansavaliya.com) &nbsp;|&nbsp; **Get a quote:** [kishansavaliya.com/get-quote](https://kishansavaliya.com/get-quote)

---

## Table of Contents

- [Who Is It For](#who-is-it-for)
- [Key Features](#key-features)
- [Screenshots](#screenshots)
- [Compatibility](#compatibility)
- [Installation](#installation)
- [Configuration](#configuration)
- [Managing Crosslink Rules](#managing-crosslink-rules)
- [How It Works](#how-it-works)
- [FAQ](#faq)
- [Support](#support)
- [About Panth Infotech](#about-panth-infotech)
- [Quick Links](#quick-links)

---

## Who Is It For

- **SEO-focused merchants** who want consistent internal linking across a large catalog without editing every description manually.
- **Content teams** that launch new category pages or promotions and need keyword links to go live the same day across hundreds of products.
- **Stores with scheduled campaigns** that need crosslinks to turn on at a specific date and turn off automatically when the sale ends.
- **Hyva and Luma stores** that want the same internal linking behavior regardless of which frontend theme they run.
- **Developers** who need a clean, rule-based internal linking tool that fits inside an existing SEO workflow without breaking the rest of the page.

---

## Key Features

### Keyword-to-Anchor Injection
- **Case-insensitive, whole-word matching** so `bag` does not match `baggage` or `handbag`.
- **Three reference types:** direct URL, product by SKU (resolved via `url_rewrite`), or category by category ID (resolved via `url_rewrite`).
- **Applies to product descriptions, short descriptions, category descriptions, CMS pages, and CMS blocks** through Magento's output helper and CMS filter plugins.
- **Rendered anchors carry `class="panth-crosslink"`** so you can style them from your theme CSS without touching other links.

### Rule Management in the Admin Grid
- **Full CRUD admin grid** at Admin → Panth Infotech → Crosslinks with filter, sort, and pagination.
- **Mass actions:** enable, disable, or delete multiple rules at once.
- **Store-view scope:** set `store_id = 0` to apply a rule everywhere, or pick a specific store view.
- **Priority field:** higher-priority rules are processed first when the per-page link budget runs out.

### Limits and Safety
- **Per-keyword `Max Replacements`** caps how many times a single rule fires on one page.
- **Per-page `Max Links per Page`** is a global ceiling set in configuration.
- **Excluded tags** (h1 to h6, a, button, script, style by default) are never rewritten, configurable per store.
- **Dangerous URL schemes** (`javascript:`, `data:`, `vbscript:`, `file:`) are rejected at render time even if they reach the database.

### Time-Based Activation
- **`Active From` and `Active To` date fields** on every rule, stored as `DATETIME` so schedules work past 2038.
- **Store-level toggle** to enable or ignore time gating, so you can run always-on rules and scheduled rules on the same store.

### Hyva + Luma Ready
- **Works on both themes** because replacement runs on the PHP side through Magento output plugins and CMS filter decorators.
- **No frontend JavaScript required.** The anchor tags are in the HTML before the browser sees the page.
- **Ships a small CSS file** (`crosslinks.css`) with a teal underline preset that you can override in your theme.

### Built to Last
- **Clean constructor dependency injection** throughout, no ObjectManager calls.
- **Full Page Cache friendly:** replacement runs inside Magento's content rendering pipeline, not in a cache-busting AJAX call.
- **Translation ready:** every admin label uses Magento's `__()` function.
- **Extracted from Panth_AdvancedSEO** for standalone installation; existing rules in `panth_seo_crosslink` from the advanced SEO module continue to work without a data migration.

---

## Screenshots

### Live walkthrough

End-to-end admin flow: configure the module, add a keyword rule, save, and see the crosslink appear on the storefront.

![Panth Crosslinks demo](docs/images/demo.gif)

### Admin

**Global configuration** - toggle the module, cap links per page, set excluded tags, and enable time-based activation.

![Admin configuration](docs/images/admin-config.png)

**Rules grid** - list every crosslink rule with keyword, reference type, target URL, placement toggles, store scope, schedule, and priority.

![Admin grid](docs/images/admin-grid.png)

**Edit form - Category reference (all stores)** - link the keyword "bag" to Category by ID 4. Max Replacements = 2, Priority = 100.

![Admin edit form - category reference](docs/images/admin-edit-category.png)

**Edit form - Scheduled Custom URL** - Flash Sale rule active only between 01 Jan 2027 and 31 Dec 2027.

![Admin edit form - scheduled rule](docs/images/admin-edit-scheduled.png)

### Storefront - Hyva

**Product description (Affirm Water Bottle)** - `backpack` links to Endeavor Daytrip Backpack SKU, `bag` links to Bags category.

![Hyva product description](docs/images/hyva-product-water-bottle.png)

**Product description (Zing Jump Rope)** - `fitness` links to Fitness Equipment category.

![Hyva product - fitness](docs/images/hyva-product-jump-rope.png)

**Category description (Bags)** - `backpack`, `training`, `gear`, `bag`, `watch` rendered in the category intro.

![Hyva category - Bags](docs/images/hyva-category-bags.png)

**CMS page (`/crosslink-test`)** - links for every seeded keyword in a single paragraph.

![Hyva CMS page](docs/images/hyva-cms-test-page.png)

### Storefront - Luma

**Product description (Affirm Water Bottle)** - same rules render identically on Luma's default template.

![Luma product description](docs/images/luma-product-water-bottle.png)

**Product description (Zing Jump Rope)** - `fitness` links to Fitness Equipment category.

![Luma product - fitness](docs/images/luma-product-jump-rope.png)

**Category description (Bags)** - `backpack`, `training`, `gear`, `bag`, `watch` rendered on the category intro.

![Luma category - Bags](docs/images/luma-category-bags.png)

**CMS page (`/crosslink-test`)** - rules rendered via the CMS FilterProvider plugin on both block and page filters.

![Luma CMS page](docs/images/luma-cms-test-page.png)

---

## Compatibility

| Requirement | Versions Supported |
|---|---|
| Magento Open Source | 2.4.4, 2.4.5, 2.4.6, 2.4.7, 2.4.8 |
| Adobe Commerce | 2.4.4, 2.4.5, 2.4.6, 2.4.7, 2.4.8 |
| Adobe Commerce Cloud | 2.4.4 to 2.4.8 |
| PHP | 8.1.x, 8.2.x, 8.3.x, 8.4.x |
| Hyva Theme | 1.0+ (fully compatible) |
| Luma Theme | Native support |
| Required Dependency | `mage2kishan/module-core` (free) |

---

## Installation

### Composer Installation (Recommended)

```bash
composer require mage2kishan/module-crosslinks
bin/magento module:enable Panth_Core Panth_Crosslinks
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy -f
bin/magento cache:flush
```

### Manual Installation via ZIP

1. Download the latest release from [Packagist](https://packagist.org/packages/mage2kishan/module-crosslinks) or from the [product page](https://kishansavaliya.com/magento-2-crosslinks.html).
2. Extract it to `app/code/Panth/Crosslinks/` in your Magento install.
3. Make sure `Panth_Core` is installed too (required dependency).
4. Run the commands above starting from `bin/magento module:enable`.

### Verify Installation

```bash
bin/magento module:status Panth_Crosslinks
# Expected: Module is enabled
```

After install, open:
```
Admin → Panth Infotech → Crosslinks
```

---

## Configuration

Go to **Stores → Configuration → Panth Infotech → Crosslinks**, or use the **Crosslinks Configuration** link in the admin sidebar.

| Setting | Group | Default | Description |
|---|---|---|---|
| Enable Auto Cross-Links | Auto Cross-Links | Yes | Master toggle. When No, no keyword rules are injected anywhere, regardless of individual rule state. |
| Max Links per Page | Auto Cross-Links | 5 | Global ceiling on the total number of anchor tags injected into any single rendered page. Prevents over-optimization. |
| Excluded Tags (comma-separated) | Auto Cross-Links | h1,h2,h3,h4,h5,h6,a,button,script,style | HTML tags whose contents are never rewritten. Keywords inside these tags are left as plain text. |
| Enable Time-Based Activation | Auto Cross-Links | No | When Yes, each rule's Active From and Active To date fields gate whether the rule fires. When No, all active rules are always eligible. |

Each setting resolves at store-view scope, so you can have different link budgets and excluded tag lists per store.

---

## Managing Crosslink Rules

Open **Admin → Panth Infotech → Crosslinks** to reach the rules grid.

### Rule Fields

| Field | Description |
|---|---|
| Keyword | Case-insensitive phrase the engine searches for. Whole-word boundaries only. |
| Reference Type | `Custom URL` uses the URL field directly. `Product by SKU` resolves the product's storefront path. `Category by ID` resolves the category's storefront path. |
| URL | Used only when Reference Type is Custom URL. Accepts relative paths (`/category/shoes.html`) or absolute URLs. |
| Reference Value | The SKU (for Product by SKU) or the category ID (for Category by ID). |
| URL Title | Optional `title` attribute on the rendered anchor. |
| Store View | `0` applies to all stores. A non-zero value restricts the rule to that store view. |
| Active | Per-row enable/disable toggle. |
| Active From / Active To | Start and end dates, evaluated only when the store-level time-activation setting is on. |
| Apply to Product / Category / CMS | Three independent toggles. A rule fires only in the surfaces that are checked. |
| Max Replacements | Per-rule cap. After N matches on the current page, this rule stops. |
| Nofollow | Adds `rel="nofollow"` to the rendered anchor. |
| Priority | Higher values are processed first when the per-page link budget is tight. |

### Mass Actions

Select rows and choose **Enable**, **Disable**, or **Delete** from the grid mass-action menu to update many rules at once.

---

## How It Works

1. **Admin grid** stores rules in the `panth_seo_crosslink` table with keyword, reference type, limits, store scope, and schedule.
2. On each page render, the `CatalogOutputPlugin` fires after Magento renders product and category attribute values and passes the HTML to the `ReplacementService`.
3. The `CmsFilterPlugin` wraps the CMS template filter so the replacement engine runs after Magento has processed widgets and directives.
4. The `ReplacementService` splits the incoming markup into text nodes and tag nodes. Keywords are matched only inside text nodes, never inside tag attributes or content that falls inside excluded tags.
5. Rules are applied in priority order. Each match consumes one slot from the rule's `Max Replacements` counter and one slot from the global `Max Links per Page` counter.
6. After all rules run, placeholder tokens are replaced with real anchor tags. This two-pass approach stops later rules from re-entering links built by earlier rules.
7. The rendered anchor carries `class="panth-crosslink"` and optionally `rel="nofollow"` and a `title` attribute, as configured.

---

## FAQ

### Does this work on Hyva themes?
Yes. The replacement runs on the PHP side through Magento output plugins, so there is no theme-specific JavaScript involved. The same code produces the same result on Hyva and Luma.

### Will keywords match inside headings or existing links?
No. Headings (`h1` to `h6`), anchor tags, buttons, scripts, and styles are in the excluded tags list by default. You can add or remove tags in configuration.

### Can I link to a product or category without knowing the URL?
Yes. Set Reference Type to `Product by SKU` and enter the SKU, or set it to `Category by ID` and enter the category ID. The module looks up the current storefront URL via Magento's `url_rewrite` table on every render.

### Does it work with scheduled promotions?
Yes. Enable Time-Based Activation in configuration, then set Active From and Active To dates on each rule. Dates are stored as `DATETIME`, so schedules work past 2038.

### Will it slow down my pages?
The replacement engine splits HTML into segments and applies regex substitution in memory. For typical page content the overhead is not noticeable. If you notice a difference, lower Max Links per Page or reduce the number of active rules.

### Can I stop the module from linking the same keyword more than once per page?
Yes. Set Max Replacements on the rule to `1`. That rule will inject at most one anchor per rendered page.

### Does it break Full Page Cache?
No. Replacement runs inside Magento's rendering pipeline, so the output is the same on every request. FPC caches the fully rendered HTML including the injected anchors.

### Does it work with multi-store setups?
Yes. Settings resolve at store-view scope. You can have different link budgets, excluded tag lists, and rule sets per store. Rules with `store_id = 0` apply globally; non-zero rules are scoped to a specific store view.

### Does Panth Crosslinks need Panth Core?
Yes. `mage2kishan/module-core` is a free, required dependency that Composer installs for you automatically.

---

## Support

| Channel | Contact |
|---|---|
| Product Page | [kishansavaliya.com/magento-2-crosslinks.html](https://kishansavaliya.com/magento-2-crosslinks.html) |
| Email | kishansavaliyakb@gmail.com |
| Website | [kishansavaliya.com](https://kishansavaliya.com) |
| WhatsApp | +91 84012 70422 |
| GitHub Issues | [github.com/mage2sk/module-crosslinks/issues](https://github.com/mage2sk/module-crosslinks/issues) |
| Upwork (Top Rated Plus) | [Hire Kishan Savaliya](https://www.upwork.com/freelancers/~016dd1767321100e21) |
| Upwork Agency | [Panth Infotech](https://www.upwork.com/agencies/1881421506131960778/) |

Response time: 1-2 business days.

### 💼 Need Custom Magento Development?

Looking for **custom Magento module development**, **Hyva theme work**, **store migrations**, or **performance tuning**? Get a free quote in 24 hours:

<p align="center">
  <a href="https://kishansavaliya.com/get-quote">
    <img src="https://img.shields.io/badge/%F0%9F%92%AC%20Get%20a%20Free%20Quote-kishansavaliya.com%2Fget--quote-DC2626?style=for-the-badge" alt="Get a Free Quote" />
  </a>
</p>

<p align="center">
  <a href="https://www.upwork.com/freelancers/~016dd1767321100e21">
    <img src="https://img.shields.io/badge/Hire%20Kishan-Top%20Rated%20Plus-14a800?style=for-the-badge&logo=upwork&logoColor=white" alt="Hire on Upwork" />
  </a>
  &nbsp;&nbsp;
  <a href="https://www.upwork.com/agencies/1881421506131960778/">
    <img src="https://img.shields.io/badge/Visit-Panth%20Infotech%20Agency-14a800?style=for-the-badge&logo=upwork&logoColor=white" alt="Visit Agency" />
  </a>
  &nbsp;&nbsp;
  <a href="https://kishansavaliya.com/magento-2-crosslinks.html">
    <img src="https://img.shields.io/badge/View%20Product%20Page-magento--2--crosslinks-0D9488?style=for-the-badge" alt="View Product Page" />
  </a>
</p>

---

## About Panth Infotech

Built and maintained by **Kishan Savaliya** ([kishansavaliya.com](https://kishansavaliya.com)), a **Top Rated Plus** Magento developer on Upwork with 10+ years of eCommerce experience.

**Panth Infotech** is a Magento 2 development agency that builds high quality, security focused extensions and themes for both Hyva and Luma storefronts. The extension suite covers SEO, performance, checkout, product presentation, customer engagement, and store management, with each module built to MEQP standards and tested across Magento 2.4.4 to 2.4.8.

Browse the full extension catalog on our [Magento extensions page](https://kishansavaliya.com/magento-extensions.html) or on [Packagist](https://packagist.org/packages/mage2kishan/).

---

## Quick Links

| Resource | Link |
|---|---|
| 🛒 **Product Page** | [magento-2-crosslinks.html](https://kishansavaliya.com/magento-2-crosslinks.html) |
| 📦 **Packagist** | [mage2kishan/module-crosslinks](https://packagist.org/packages/mage2kishan/module-crosslinks) |
| 🐙 **GitHub** | [mage2sk/module-crosslinks](https://github.com/mage2sk/module-crosslinks) |
| 🌐 **Website** | [kishansavaliya.com](https://kishansavaliya.com) |
| 💬 **Free Quote** | [kishansavaliya.com/get-quote](https://kishansavaliya.com/get-quote) |
| 👨‍💻 **Upwork (Top Rated Plus)** | [Hire Kishan Savaliya](https://www.upwork.com/freelancers/~016dd1767321100e21) |
| 🏢 **Upwork Agency** | [Panth Infotech](https://www.upwork.com/agencies/1881421506131960778/) |
| 📧 **Email** | kishansavaliyakb@gmail.com |
| 📱 **WhatsApp** | +91 84012 70422 |

---

<p align="center">
  <strong>Ready to build consistent internal links across your entire catalog?</strong><br/>
  <a href="https://kishansavaliya.com/magento-2-crosslinks.html">
    <img src="https://img.shields.io/badge/%F0%9F%9A%80%20See%20Crosslinks%20%E2%86%92-Product%20Page%20%26%20Demo-DC2626?style=for-the-badge" alt="See Crosslinks" />
  </a>
</p>

---

**SEO Keywords:** magento 2 internal linking, magento 2 crosslinks, magento 2 crosslinks extension, magento 2 crosslinks module, magento auto internal links, magento keyword links, magento 2 anchor injection, magento seo internal links, hyva internal linking, luma internal linking, magento 2 contextual links, magento 2 automatic crosslinks, magento 2 keyword to url, magento 2 link injection, magento 2 seo links, magento 2 cms crosslinks, magento 2 product description links, magento 2 category description links, magento 2 scheduled links, magento 2 nofollow links, magento 2 internal seo extension, magento 2.4.8 internal linking, php 8.4 magento crosslinks, mage2kishan crosslinks, panth crosslinks, panth infotech, hire magento developer, top rated plus upwork, kishan savaliya magento, custom magento development
