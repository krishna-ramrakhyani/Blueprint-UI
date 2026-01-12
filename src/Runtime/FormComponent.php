<?php

namespace Framework\UiScaffold\Runtime;

class FormComponent extends UiComponent
{
    protected string $action;
    protected string $method = 'POST';
    protected array $children = [];

    public function __construct(string $action)
    {
        $this->action = $action;
    }

    public function method(string $method): static
    {
        $this->method = $method;
        return $this;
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

        return $this->view('ui-scaffold::form', [
            'action'  => $this->action,
            'method'  => $this->method,
            'content' => $content,
        ]);
    }
}
