# Upgrading vimeoembed to Silverstripe CMS 6

## Requirements

⚠️ BREAKING CHANGE: The module now requires `silverstripe/recipe-cms` `^6.0`. Support for `^4.0 || ^5.0` has been dropped.

- Update your project to Silverstripe CMS 6 before installing this version.
- Stay on the previous release of this module if you remain on CMS 4 or 5.

## Build tasks

### `VimeoDataObjectRedoTask` rewritten for the new `BuildTask` API

⚠️ BREAKING CHANGE: The task now uses the CMS 6 `BuildTask` / `PolyOutput` API.

- `run($request)` is replaced by `execute(InputInterface $input, PolyOutput $output): int`.
- `$title` is now `protected string $title`.
- `$description` is now `protected static string $description`.
- A new `protected static string $commandName = 'vimeo-data-object-redo'` is added.
- A `getOptions(): array` method (returning no options) is added.
- Output goes through `$output->writeln()`. `DB::alteration_message()` is no longer used.

What to change in your project:

- Run the task from the CLI with `sake tasks:vimeo-data-object-redo`. It is no longer run as `dev/tasks/VimeoDataObjectRedoTask`. Update any cron jobs, deploy scripts or CI steps that call the old URL or class name.
- Remove any dependency on the text `COMPLETED` in the output. It is no longer printed. Rely on the exit code (`0` on success).
- If you subclass the task, update your subclass to the new method signatures.

## Extensions

`VimeoDOD` extends `SilverStripe\Core\Extension`. The unused `DataExtension` import was removed. No action is needed unless you reference that import yourself.

**🚨 CRITICAL REVIEW REQUIRED: `VimeoDOD` is not applied by any active YAML config. Only `.example` and legacy config files exist. Apply the extension to your own classes in your project config, otherwise it has no effect.**

## Templates and casting

**🚨 CRITICAL REVIEW REQUIRED: `VimeoDataObject::HTML()` returns a plain string and has no `$casting` entry. `$VimeoDataObject.HTML` in `templates/Includes/VimeoObject.ss` may now be escaped as text, so the video embed would show as raw markup. Check the rendered output on a page with a Vimeo video. If it is escaped, add `'HTML' => 'HTMLText'` to `VimeoDataObject::$casting`. This was not changed in the upgrade because it could alter behaviour.**
