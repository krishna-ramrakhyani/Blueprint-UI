<?php

namespace Framework\UiScaffold\Runtime;

class ButtonComponent extends UiComponent
{
    protected string $name;
    protected string $type = 'button';
    protected string $class = 'btn-primary';

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function submit(): static
    {
        $this->type = 'submit';
        return $this;
    }

    public function class(string $class): static
    {
        $this->class = $class;
        return $this;
    }

    public function render(): string
    {
        return $this->view('ui-scaffold::button', [
            'type'    => $this->type,
            'class'   => $this->class,
            'name'   => $this->name,
        ]);
    }
}

