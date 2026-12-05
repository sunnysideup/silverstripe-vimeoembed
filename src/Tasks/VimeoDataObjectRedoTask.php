<?php

declare(strict_types=1);

namespace Sunnysideup\Vimeoembed\Tasks;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DB;
use Sunnysideup\Vimeoembed\Model\VimeoDataObject;

class VimeoDataObjectRedoTask extends BuildTask
{
    protected string $title = 'Redo meta-data for Vimeo Objects';

    protected static string $description = 'Removes all the cached meta-data for all vimeo objects and re-applies them. Should end with the word Completed.';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $objects = VimeoDataObject::get();
        foreach ($objects as $obj) {
            DB::alteration_message('Saving data for object with code ' . $obj->VimeoCode, 'created');
            $obj->HTML(true);
        }
        DB::alteration_message('================ COMPLETED ====================');
        return Command::SUCCESS;
    }
}
