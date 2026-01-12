<?php

namespace Framework\UiScaffold\Runtime;

class InputComponent extends FieldComponent
{
    protected string $type = 'text';

    public function type(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function render(): string
    {
        return $this->view('ui-scaffold::input', [
            'name'  => $this->name,
            'type'  => $this->type,
            'value' => $this->value,
            'class' => $this->class,
        ]);
    }
}
