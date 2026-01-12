<?php

namespace Framework\UiScaffold\Generators;

use Framework\UiScaffold\Support\FileWriter;

class MigrationGenerator
{
    public function __construct(private array $resource) {}

    public function generate(): void
    {
        $stub = file_get_contents(__DIR__ . '/../../stubs/migration.stub');

        $columns = '';

        foreach ($this->resource['schema'] as $field) {
            $line = "\$table->{$field['type']}('{$field['name']}')";

            if (!empty($field['length'])) {
                $line .= "->{$field['type']}('{$field['name']}', {$field['length']})";
            }

            if (!empty($field['nullable'])) {
                $line .= "->nullable()";
            }

            $columns .= $line . ";\n            ";
        }

        $content = str_replace(
            ['{{ table }}', '{{ columns }}'],
            [$this->resource['table'], $columns],
            $stub
        );

        $filename = date('Y_m_d_His') . "_create_{$this->resource['table']}_table.php";

        FileWriter::write(
            database_path("migrations/{$filename}"),
            $content
        );
    }
}
