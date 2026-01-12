<?php

namespace Framework\UiScaffold\Runtime;

class CheckboxComponent extends UiComponent
{
    protected string $name;
    protected string $label;
    protected bool $checked = false;

    public function __construct(string $name, string $label)
    {
        $this->name  = $name;
        $this->label = $label;
    }

    public function checked(bool $checked = true): static
    {
        $this->checked = $checked;
        return $this;
    }

    public function render(): string
    {
        return $this->view('ui-scaffold::checkbox', [
            'name'    => $this->name,
            'label'   => $this->label,
            'checked' => $this->checked,
        ]);
    }
}
