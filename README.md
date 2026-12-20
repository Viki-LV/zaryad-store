# Zaryad — custom WooCommerce theme

Custom WordPress + WooCommerce theme for **Zaryad**, an online store of smartphones, headphones, power banks and accessories.

🔗 **Live site:** [zaryad.store](https://zaryad.store)

> The live store runs a later, rebranded version of this theme (Ukrainian content, ₴, Nova Poshta).
> This repository contains the original theme build.

## About the project

The layout is based on the **MiniStore** e-commerce template design by [TemplatesJungle](https://templatesjungle.com/).
The WordPress theme itself was built from scratch: PHP templates, WooCommerce template overrides, SCSS architecture and JavaScript.

## Features

- Custom theme structure: `inc/` (setup, enqueue, menus, WooCommerce setup) + `template-parts/` per page section
- Home page from reusable sections: hero slider, product sliders, services, sale banner, testimonials, latest posts, subscribe, social feed
- Shop page with sidebar and custom product cards (`woocommerce/content-product.php`)
- Single product page: custom gallery/main block, **variation buttons instead of dropdowns** (`assets/js/variations.js` syncs buttons with WooCommerce's variation form and disables unavailable options), custom quantity control, related products slider (6 items)
- Custom cart and empty-cart templates, styled checkout
- Blog listing, single post with sidebar, About and Contact pages
- Responsive layout, sliders on [Swiper](https://swiperjs.com/)

## Tech stack

PHP · WordPress · WooCommerce · SCSS (7-1-style partials) · JavaScript (vanilla + jQuery for WooCommerce events) · Swiper · Figma

## Structure

```
├── functions.php            # loads inc/*
├── inc/                     # theme setup, assets, menus, WooCommerce support
├── template-parts/          # page sections (home, shop, blog, cart, contact, about)
├── woocommerce/             # WooCommerce template overrides
├── assets/
│   ├── scss/                # abstracts, base, components, layout, sections, shop, pages
│   ├── css/style.css        # compiled CSS
│   ├── js/                  # main.js (sliders, quantity), variations.js
│   └── img/
└── style.css                # theme header
```

## Local development

1. Copy the folder to `wp-content/themes/` of a WordPress install with WooCommerce and activate the theme.
2. Install dependencies and compile SCSS:

```bash
npm install
npm run scss   # watches assets/scss/style.scss → assets/css/style.css
```

## Author

**Viktoriia Lavreniuk** — WordPress / WooCommerce Developer, Warsaw
[GitHub](https://github.com/Viki-LV) · [LinkedIn](https://www.linkedin.com/in/viktoriia-lavreniuk)
