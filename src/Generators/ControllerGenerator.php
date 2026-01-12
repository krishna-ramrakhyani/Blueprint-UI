<?php

namespace Framework\UiScaffold\Generators;

use Framework\UiScaffold\Support\FileWriter;

class ControllerGenerator
{
    public function __construct(private array $resource) {}

    public function generate(): void
    {
        $stub = file_get_contents(__DIR__ . '/../../stubs/controller.stub');

        $controller = $this->resource['model'] . 'Controller';

        $content = str_replace(
            ['{{ model }}', '{{ controller }}'],
            [$this->resource['model'], $controller],
            $stub
        );

        FileWriter::write(
            app_path("Http/Controllers/{$controller}.php"),
            $content
        );
    }
}
