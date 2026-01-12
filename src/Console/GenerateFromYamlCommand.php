<?php

namespace Framework\UiScaffold\Console;

use Illuminate\Console\Command;
use Framework\UiScaffold\Parser\YamlParser;
use Framework\UiScaffold\Generators\ModelGenerator;
use Framework\UiScaffold\Generators\MigrationGenerator;
use Framework\UiScaffold\Generators\ControllerGenerator;
use Framework\UiScaffold\Generators\DatatableGenerator;


class GenerateFromYamlCommand extends Command
{
    protected $signature = 'ui:generate {path}';
    protected $description = 'Generate Laravel code from YAML';

    public function handle(): int
    {
        $parser = new YamlParser(base_path($this->argument('path')));
        $resources = $parser->parse();

        foreach ($resources as $resource) {
            if ($resource['generate']['model']) {
                (new ModelGenerator($resource))->generate();
            }

            if ($resource['generate']['migration']) {
                (new MigrationGenerator($resource))->generate();
            }

            if ($resource['generate']['controller']) {
                (new ControllerGenerator($resource))->generate();
            }
            if (!empty($resource['generate']['datatable'])) {
                (new DatatableGenerator($resource))->generate();
            }
        }

        $this->info('Code generation complete.');
        return self::SUCCESS;
    }
}
