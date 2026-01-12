<?php

namespace Framework\UiScaffold\Runtime;

class SelectComponent extends FieldComponent
{
    protected array $options = [];

    public function options(array $options): static
    {
        $this->options = $options;
        return $this;
    }

    public function render(): string
    {
        return $this->view('ui-scaffold::select', [
            'name'    => $this->name,
            'options' => $this->options,
            'value'   => $this->value,
            'class'   => $this->class,
        ]);
    }
}
