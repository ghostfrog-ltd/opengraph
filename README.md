# GhostFrog Open Graph (Magento 2)

Adds Open Graph and Twitter Card meta tags to your Magento 2 storefront, with:
- Global defaults (Stores → Configuration → GhostFrog → Open Graph)
- Per-category overrides: **OG Title**, **OG Description**, **OG Image**
- Smart fallbacks (Category → Global default)

## Requirements
- Magento Open Source / Adobe Commerce **2.4.x**
- PHP **8.1+**
- GhostFrog Hub **^1.1**

## Installation

### Composer (recommended)
```bash
composer require ghostfrog/module-opengraph:^1.1
bin/magento setup:upgrade
bin/magento cache:flush
