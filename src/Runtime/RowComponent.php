<?php

namespace Framework\UiScaffold\Runtime;

class RowComponent extends UiComponent
{
    private array $children = [];
    private string $align = 'start';

    public function left($component)
    {
        $this->align = 'start';
        $this->children[] = $component;
        return $this;
    }

    public function right($component)
    {
        $this->align = 'end';
        $this->children[] = $component;
        return $this;
    }

    public function center($component)
    {
        $this->align = 'center';
        $this->children[] = $component;
        return $this;
    }

    public function render(): string
    {
        return $this->view('ui-scaffold::row', [
            'align' => $this->align,
            'children' => $this->children
        ]);
    }
}
