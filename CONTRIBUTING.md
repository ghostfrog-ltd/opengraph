# Contributing to GhostFrog Open Graph

👋 Thanks for your interest in contributing!

## Ways to Contribute
- **Report Bugs**: Open an issue or email us at info@ghostfrog.co.uk.  
  Include Magento + PHP versions, steps to reproduce, and logs.
- **Feature Requests**: Tell us the use case and expected behaviour.
- **Pull Requests** (if enabled): Fork, create a feature branch, and open a PR.

## Code Style & Requirements
- PHP: PSR-12, PSR-4 autoloading.
- Magento 2.4.x, PHP 8.1+.
- Keep methods small and documented. Avoid breaking BC on public APIs.

## Local Dev Checklist
```bash
# install / update module
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush

# (admin UI changes)
rm -rf pub/static/* var/view_preprocessed/*
bin/magento setup:static-content:deploy -f
