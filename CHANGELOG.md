# Changelog

## [Unreleased] — from 2ec4863 to ad39bac (2026-11-29)

### Changed
- The Vimeo video editing screen now uses friendlier labels: "UseAdvancedOptions" is shown as "BYO Embed Code" and "Title" as "Name of the video".
- The tab that holds the paste-your-own-embed-code field is now called "Paste Your Own Code" instead of "Advanced Options".
- The example embed code in the help text was simplified (the sample `id` attribute was removed).
- Composer metadata file reformatted (no functional change). A commit about aligning sunnysideup dependencies with SS5 is in the range but made no visible change to requirements.

### Fixed
- When fetching video data from Vimeo fails, the record is no longer automatically switched to "advanced options" (BYO embed code) mode. Previously a temporary failure could silently flip this setting.

### ⚠️ Review carefully
- The CMS tab was renamed (`AdvancedOptions` -> `PasteYourOwnCode`). Any custom code or extensions that reference the old tab name will stop finding it.
- Behaviour change: failed Vimeo lookups no longer set `UseAdvancedOptions`, so such records stay in automatic mode with a video code of 0 and may render no video until edited.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
