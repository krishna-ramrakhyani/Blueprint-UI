<?php

namespace Framework\UiScaffold\Generators;

use Framework\UiScaffold\Support\FileWriter;

class ModelGenerator
{
    public function __construct(private array $resource) {}

    public function generate(): void
    {
        $stub = file_get_contents(__DIR__ . '/../../stubs/model.stub');

        $fillable = array_map(
            fn($f) => "'{$f['name']}'",
            $this->resource['schema']
        );

        $content = str_replace(
            ['{{ model }}', '{{ fillable }}'],
            [
                $this->resource['model'],
                implode(",\n        ", $fillable)
            ],
            $stub
        );

        FileWriter::write(
            app_path("Models/{$this->resource['model']}.php"),
            $content
        );
    }
}
