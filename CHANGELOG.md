# Changelog
All notable changes to this project will be documented in this file.

The format is based on Keep a Changelog
and this project adheres to Semantic Versioning.

## [Unreleased]

## [1.1.0] - 2025-09-23
### Added
- Category **Open Graph** fieldset (og_title, og_description, og_image) on the category edit form.
- System config defaults under **Stores → Configuration → GhostFrog → Open Graph** (enable, site_name, default title/description/image, Twitter Card type).
- ACL permission `GhostFrog_OpenGraph::config`.

### Changed
- Switched category OG image field to **Magento_Ui** uploader (`Magento_Ui/js/form/element/image-uploader`) using core endpoint `catalog/category_image/upload`.
- Meta tag renderer now resolves image from **og_image** with fallbacks (category → global default).
- Helper methods for defaults/media URL tidied for consistent access.

### Fixed
- Eliminated RequireJS 404/MIME type errors from missing `new-category-image.js`.
- Stopped `/undefined` POSTs by setting `uploaderConfig/url` correctly.
- Avoided duplicate `Magento_Config::config` ACL node and missing `title` attribute errors by nesting under `Magento_Backend::stores → Magento_Config::config`.
- `og:image` and `twitter:image` now render correctly on category pages.

## [1.0.0] - 2025-09-23
### Added
- Initial module scaffolding (`registration.php`, `etc/module.xml`, `composer.json`).
- Base Open Graph meta injection using global defaults.
- Docs: `README.md`, `LICENSE.txt`, `SECURITY.md`, `SUPPORT.md`.
