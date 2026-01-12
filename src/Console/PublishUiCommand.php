<?php

namespace Framework\UiScaffold\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PublishUiCommand extends Command
{
    protected $signature = 'ui:publish';
    protected $description = 'Publish UI components';

    public function handle(): int
    {
        $framework = $this->choice(
            'Which CSS framework do you want to publish?',
            ['tailwind', 'bootstrap']
        );

        $source = __DIR__ . '/../../resources/ui/' . $framework;
        $destination = resource_path('vendor/ui-scaffold');

        if (! File::exists($source)) {
            $this->error("UI set [$framework] does not exist.");
            return self::FAILURE;
        }

        File::deleteDirectory(resource_path('vendor/ui-scaffold'));
        File::copyDirectory($source, $destination);

        $this->info("Published [$framework] UI components to:");
        $this->line("resources/vendor/ui-scaffold/$framework");

        return self::SUCCESS;
    }
}
