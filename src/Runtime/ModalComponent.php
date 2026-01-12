<?php

namespace Framework\UiScaffold\Runtime;

class ModalComponent extends UiComponent
{
    protected string $title;
    protected array $children = [];

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public function with(UiComponent ...$components): static
    {
        $this->children = $components;
        return $this;
    }

    public function render(): string
    {
        $content = '';

        foreach ($this->children as $child) {
            $content .= $child->render();
        }

        return $this->view('ui-scaffold::modal', [
            'title'   => $this->title,
            'content' => $content,
        ]);
    }
}
