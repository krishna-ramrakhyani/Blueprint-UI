<?php

namespace Framework\UiScaffold\Runtime;

class DatatableComponent extends UiComponent
{
    protected string $name;
    protected array $config;

    public function __construct(string $name)
    {
        $this->name = $name;
        $this->config = DatatableRegistry::get($name);
    }

    public function render(): string
    {
        return $this->view('ui-scaffold::datatable', [
            'tableId' => $this->config['table_id'],
            'title'   => $this->config['title'],
            'columns' => $this->config['columns'],
        ]);
    }

    public function styles()
    {
        return $this->raw(
            '<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">'
        );
    }

    public function scripts()
    {
        $html = <<<HTML
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="/js/datatables/{$this->name}.js"></script>
HTML;

        return $this->raw($html);
    }
}
