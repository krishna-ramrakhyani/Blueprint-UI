<?php

namespace Framework\UiScaffold\Runtime;

class TextareaComponent extends FieldComponent
{
    public function render(): string
    {
        return $this->view('ui-scaffold::textarea', [
            'name'  => $this->name,
            'value' => $this->value,
            'class' => $this->class,
        ]);
    }
}
