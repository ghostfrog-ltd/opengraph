# Support – GhostFrog Open Graph (Magento 2)

Thanks for using a GhostFrog extension! 🐸  
This document explains how to get help and what info to include so we can resolve issues fast.

## Getting Help

- **Docs**
  - Start with the [README](./README.md) and [CHANGELOG](./CHANGELOG.md).
  - Security issues? See [SECURITY](./SECURITY.md).

- **Email Support**
  - info@ghostfrog.co.uk
  - Subject: `Support: GhostFrog_OpenGraph vX.Y.Z`

- **What to Include**
  - Extension version (`composer show ghostfrog/module-opengraph`)
  - Magento version (`bin/magento --version`)
  - PHP version (`php -v`)
  - Exact steps to reproduce + expected vs actual result
  - Relevant logs/screenshots (redact secrets)

## Troubleshooting Checklist (quick wins)

1. **Caches / Static Content**
   ```bash
   bin/magento cache:flush
   rm -rf pub/static/* var/view_preprocessed/*
   bin/magento setup:static-content:deploy -f
