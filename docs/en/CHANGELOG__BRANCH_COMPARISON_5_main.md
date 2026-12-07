# Breaking changes: 5 -> main

Compared: `5` (8faed81) -> `main` (0e2eeda), generated 2026-12-07.

## Summary

The `main` branch targets Silverstripe 6 (PHP 8.3+). Sites on Silverstripe 4/5 cannot use it, and the build task and `onBeforeWrite` visibility changed.

## Breaking changes

### PHP

- `Sunnysideup\Vimeoembed\Tasks\VimeoDataObjectRedoTask`: `run($request)` was replaced by `execute(InputInterface, PolyOutput): int`. `$title` is now a typed `string`, `$description` is now `protected static string`, and a new `$commandName` (`vimeo-data-object-redo`) and `getOptions()` were added. The task's old output (`DB::alteration_message`) is gone, and the "Completed" ending text in the description was removed. Anything that calls `run()` directly, or that subclasses the task with the old property signatures, will break. Run it through the Silverstripe 6 CLI (`sake tasks:vimeo-data-object-redo`, name unconfirmed) or the dev/tasks UI instead.
- `Sunnysideup\Vimeoembed\Model\VimeoDataObject::onBeforeWrite()` went from `public` to `protected`. Code that calls `$obj->onBeforeWrite()` from outside, and subclasses that declare it `public`, will fail. Call `write()` instead, and declare overrides as `protected`.

### Configuration

- `_config/database.legacy.yml` (commented-out example): the config class changed from `SilverStripe\ORM\DatabaseAdmin` to `SilverStripe\Dev\DbBuild`. If you copied the `classname_value_remapping` example, use the new class name. This follows the framework 6 rename.

### Composer

- Requires PHP `^8.3`. This is new.
- `silverstripe/recipe-cms` (`^4.0 || ^5.0`) was removed. The module now requires `silverstripe/framework ^6`, `silverstripe/cms ^6` and `silverstripe/admin ^3`. It cannot be installed on Silverstripe 4 or 5. Upgrade the project to Silverstripe 6 first.
- `extra` changed from `[]` to `{}`. This is cosmetic.
