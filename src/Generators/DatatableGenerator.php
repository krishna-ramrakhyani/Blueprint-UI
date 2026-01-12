<?php

namespace Framework\UiScaffold\Generators;

use Framework\UiScaffold\Support\FileWriter;
use Illuminate\Support\Str;

class DatatableGenerator
{
    public function __construct(private array $resource) {}

    public function generate(): void
    {
        $name   = $this->resource['name'];          // activity
        $model  = $this->resource['model'];         // UserActivity
        $plural = Str::plural($name);               // activities
        $cols   = $this->resource['datatable']['columns'];

        $phpCols = '';
        $jsCols  = '';
        $colList = [];

        foreach ($cols as $c) {
            $f = $c['name'];
            $colList[] = $f;
            $phpCols .= "->addColumn('{$f}', fn(\$row) => \$row->{$f})\n            ";
            $jsCols  .= "{ data: '{$f}', name: '{$f}' },\n            ";
        }

        // PHP
        $php = str_replace(
            ['{{ model }}','{{ class }}','{{ columns }}'],
            [$model, $model.'DataTable', $phpCols],
            file_get_contents(__DIR__.'/../../stubs/datatable/datatable.php.stub')
        );
        FileWriter::write(app_path("DataTables/{$model}DataTable.php"), $php);

        // JS
        $js = str_replace(
            ['{{ table_id }}','{{ route }}','{{ columns }}'],
            ["{$plural}-table", "/{$plural}/datatable", $jsCols],
            file_get_contents(__DIR__.'/../../stubs/datatable/datatable.js.stub')
        );
        FileWriter::write(public_path("js/datatables/{$plural}.js"), $js);

        // Page Blade
        $blade = str_replace(
            ['{{ resource }}'],
            [$plural],
            file_get_contents(__DIR__.'/../../stubs/datatable/datatable.blade.stub')
        );
        FileWriter::write(resource_path("views/{$plural}/index.blade.php"), $blade);

        // Registry
        $reg = "<?php\n\nuse Framework\\UiScaffold\\Runtime\\DatatableRegistry;\n\n";
        $reg .= "DatatableRegistry::register('{$plural}', [\n";
        $reg .= "  'model' => App\\Models\\{$model}::class,\n";
        $reg .= "  'route' => '{$plural}.datatable',\n";
        $reg .= "  'table_id' => '{$plural}-table',\n";
        $reg .= "  'title' => '".ucfirst($plural)."',\n";
        $reg .= "  'columns' => ".var_export($colList,true)."\n";
        $reg .= "]);\n";

        FileWriter::write(app_path('UiScaffold/registry.php'), $reg);
    }
}
