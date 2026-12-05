# Changelog

## [Unreleased] — from 2ec4863 to 8faed81 (2026-12-05)

### Added
- Videos now expose an `HTML` field for use in templates.
- Friendlier CMS labels: "UseAdvancedOptions" shows as "BYO Embed Code" and "Title" as "Name of the video".

### Changed
- The tab for pasting your own embed code in the CMS is now called "PasteYourOwnCode" instead of "AdvancedOptions".
- The example embed code in the help text is simpler (no longer includes an `id` attribute).
- The page-class include/exclude settings are now read consistently through the config system, and missing settings are treated as empty lists.
- `composer.json` was reformatted (indentation only, no functional change).

### Fixed
- A failed Vimeo lookup no longer silently switches the video to "advanced options" (BYO embed) mode.
- Saving after a remote fetch no longer triggers a second fetch from Vimeo.
- Thumbnail/image output no longer errors or misbehaves when a video has no title.
- Fetched Vimeo data is no longer stripped of non-ASCII characters, so accented and non-Latin text in titles and descriptions is preserved.
- Removed an unused import.

### ⚠️ Review carefully
- Anything referencing the old `Root.AdvancedOptions` CMS tab name (e.g. custom CMS code) will need updating.
- Videos whose lookup previously failed were flagged as advanced/BYO; that no longer happens, so behaviour for those records may differ.
- Existing stored data that previously had non-ASCII stripped is not changed, but newly fetched data will keep those characters.

---

To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
