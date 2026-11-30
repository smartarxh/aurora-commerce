# Aurora Commerce

![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)
![Version](https://img.shields.io/badge/Version-1.7.2-1d4ed8)
![License](https://img.shields.io/badge/License-GPLv2%2B-16a34a)
![Zero Dependencies](https://img.shields.io/badge/Required%20Plugins-None-0f172a)

**Aurora Commerce** is a lightweight, open-source, production-ready WordPress theme built with **pure PHP, Vanilla JavaScript, and modern CSS** — no React, no Bootstrap, and **zero required plugins**.

It is designed for agencies, freelancers, and store owners who want to build fast WordPress & **Elementor Free** websites (and optional **WooCommerce** stores) without installing 10+ heavy paid plugins.

---

## Why Aurora Commerce?

Most modern WordPress sites slow down because you have to stack paid plugins for basic features: a Header/Footer plugin, a Side Cart plugin, a Contact Form plugin, a Duplicator plugin, a Custom Fonts plugin, a 404 plugin, and Elementor Pro.

**Aurora Commerce builds these essentials directly into a clean, modular theme** — and only loads assets where needed.

---

## Key Features

### 1. Built-in Header & Footer Builder (Zero Plugin Needed)
- Manage unlimited custom **Headers**, **Footers**, and **Reusable Sections** under **Aurora Theme → Header & Footer**.
- **Display Conditions:** Entire Website, Front Page, Blog & Archives, Single Posts, Pages, WooCommerce Shop/Products, or Specific Page/Post IDs.
- **Per-Page Overrides:** Override or disable Header/Footer, toggle Transparent Header, or hide the default page title on any page.
- **Clean Blank Canvas Editor:** Dedicated `single-aurora_hf_template.php` so editing a Header or Footer in Elementor shows *only* your header/footer without post titles or sidebars.
- **1-Click Elementor-Editable Presets:**
  - *Elementor Header (20% Logo | 60% Center Menu with Slide-in Side Modal Drawer | 20% Right CTA)*
  - *Elementor Footer (4-Column Modern Responsive)*
- **Reusable Section Shortcodes:** Embed any saved template anywhere with `[aurora_template id="123"]`.

### 2. Elementor Free Power Pack
- **Automatic Full-Width Canvas** for Elementor pages + dedicated *Aurora Full Width (No Title)* template.
- **Global Design Token Sync:** Syncs Theme Settings colors & fonts with Elementor CSS variables (`--e-global-color-*`).
- **5 Built-in Elementor Free Widgets** (loaded only when Elementor is active):
  - `Aurora Site Logo`
  - `Aurora Nav Menu` (with responsive **Slide-in Side Modal Mobile Drawer**)
  - `Aurora Cart Trigger` (live badge + opens Side Cart)
  - `Aurora Product Grid` (optional WooCommerce grid)
  - `Aurora Contact Form` (select any form from **Aurora Theme → Forms**)
- **Agency CSS Utility Classes** (`assets/css/main.css`): `.ac-accent`, `.ac-hero-overlay`, `.ac-cut-corner`, `.ac-cut-btn`, `.ac-angle-right`, `.ac-accent-left-bar`, `.ac-caption-badge`.

### 3. Starter Templates Library & Auto-Cleaner
- Drop any Elementor `.json` template into `templates/starter-kits/` (or upload directly in **Aurora Theme → Starter Templates**).
- **1-Click Import** to a new page or an existing page.
- **Automatic JSON Cleaner:** Replaces `[contact-form-7]` with `[aurora_contact_form]`, maps common Ultimate Addons / HFE / Elementor Pro widgets to Elementor Free / Aurora widgets, and strips ModSecurity-triggering inline styles.
- Includes **5 ready-to-import Starter Kits** out of the box.

### 4. Built-in Contact Form Manager (CF7-Style)
- Create and duplicate unlimited forms under **Aurora Theme → Forms**.
- Visual **Form Fields Builder** (`Text`, `Email`, `Phone`, `Number`, `Dropdown Select`, `Textarea`, Required toggle).
- **Mail & Messages Settings:** Multiple recipients (`To`), `From Name/Email`, automatic `Reply-To`, dynamic placeholders (`{all_fields}`, `{site_title}`, `{name}`, `{email}`), optional **Auto-Reply to Sender**, Ajax submission, nonce security, and honeypot anti-spam.
- Embed via `[aurora_form id="123"]`, `[aurora_contact_form]`, or the Elementor widget.

### 5. Optional WooCommerce Integration & Ajax Side Cart
- **100% Optional:** Zero WooCommerce CSS/JS loaded when WooCommerce is disabled or not installed.
- **Shop & Product Controls:** Grid columns (2–6), image ratios (`1:1`, `4:5`, `16:9`, natural), card styles, button styles, sidebar position, and related products toggle.
- **Ajax Side Cart Drawer:** Left or Right slide-in drawer, customizable colors/overlay/width/speed, quantity `+/-`, remove item, variable product support, stock checks, focus trap, Escape key, and universal `.ac-open-side-cart` / `#open-cart` trigger.
- **Sticky Floating Cart Indicator:** Configurable desktop & mobile position, auto-hides completely when cart is empty.
- **Conversion Boosters:** *"Buy Now"* Direct Checkout button, Distraction-Free Checkout, Native Sale Countdown Timer, and Product Trust Badges.

### 6. Modular Lightweight Tools (All Toggleable)
- **Custom 404 Page Selector** (assign any Elementor or Block Editor page as your 404 page).
- **1-Click Page / Post / Product / Layout / Form Duplicator** (preserves Elementor JSON meta).
- **Custom Font Upload (`.woff2`)** for fast, local self-hosted typography.
- **Custom WordPress Login Page Branding** (`/wp-login.php` styled with your logo & primary color).
- **Lightweight Cookie Consent Banner** (0 KB loaded when disabled).
- **JSON Settings Import / Export & Reset**.

---

## Installation

### Option 1: Upload ZIP in WordPress Admin (Recommended)
1. Download `aurora-commerce.zip` from the latest release.
2. In WordPress Admin, go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Upload `aurora-commerce.zip`, click **Install Now**, and **Activate**.

### Option 2: Git Clone (For Developers & Contributors)
```bash
cd wp-content/themes/
git clone https://github.com/YOUR-USERNAME/aurora-commerce.git
```
Then activate **Aurora Commerce** under **Appearance → Themes**.

---

## Project Structure

```text
aurora-commerce/
├── style.css                          # Theme header & metadata
├── theme.json                         # WordPress v3 layout & editor settings
├── functions.php                      # Modular loader
├── version.txt                        # Full version history & changelog
├── single-aurora_hf_template.php      # Clean blank canvas for Header/Footer editing
├── templates/
│   ├── template-full-width.php        # Full-width (No Title) page template
│   └── starter-kits/                  # Drop Elementor .json starter kits here
├── template-parts/                    # Native default header, footer, post cards
├── inc/
│   ├── helpers.php                    # Default settings schema & helper utilities
│   ├── setup.php                      # Theme supports, menus, sidebars, WOFF2 support
│   ├── assets.php                     # Conditional CSS/JS enqueueing
│   ├── theme-settings.php             # 10-tab Central Theme Settings panel
│   ├── dynamic-css.php                # CSS custom properties & Elementor token sync
│   ├── header-footer-builder.php      # CPT, display conditions, presets, shortcodes
│   ├── contact-form.php               # CF7-style Forms Manager & Ajax mail handler
│   ├── starter-templates.php          # 1-Click Starter Kits importer & JSON cleaner
│   ├── woocommerce.php                # Optional WooCommerce & conversion boosters
│   ├── side-cart.php                  # Ajax Side Cart & Sticky Floating Cart
│   ├── modules.php                    # Duplicator, Login Branding, Cookie Banner
│   └── elementor/                     # Elementor Free widgets (conditionally loaded)
└── assets/
    ├── css/                           # Lightweight modular stylesheets + RTL
    └── js/                            # Vanilla JS (navigation, side-cart, admin)
```

---

## Contributing — Ideas & Pull Requests Welcome!

**Aurora Commerce is open source and community-driven.** Whether you're a WordPress developer, Elementor designer, or store owner, your contributions are warmly welcome!

### Ways You Can Contribute
- **Submit Feature Ideas:** Open a GitHub Issue with the `enhancement` label to suggest new lightweight modules, WooCommerce features, or Elementor Free widgets.
- **Contribute Starter Templates:** Export clean Elementor Free `.json` designs and submit a PR adding them to `templates/starter-kits/`.
- **Report Bugs & Compatibility Issues:** Open an Issue with steps to reproduce, WordPress/PHP version, and active plugins.
- **Submit Pull Requests:** Fix bugs, improve accessibility/RTL, optimize CSS/JS, or add translations.

### Contribution Guidelines
1. **Fork** the repository and create a feature branch:
   ```bash
   git checkout -b feature/your-feature-name
   ```
2. **Keep it lightweight:** Use PHP, Vanilla JavaScript, and CSS — avoid heavy frontend frameworks or unnecessary third-party libraries.
3. **Follow WordPress standards:** Sanitize all input, escape all output, verify nonces, check capabilities, and ensure optional plugins (WooCommerce, Elementor) never cause fatal errors when inactive.
4. **Test PHP syntax** before opening a PR:
   ```bash
   find . -name "*.php" -exec php -l {} \;
   ```
5. Open a **Pull Request** describing what you built and why it helps users.

---

## Changelog

See [version.txt](version.txt) for the complete version history from `v1.0.0` to `v1.7.2`.

---

## License

Aurora Commerce is licensed under the **GNU General Public License v2.0 or later** (`GPL-2.0-or-later`). You are free to use, modify, and distribute it for personal and client websites.
