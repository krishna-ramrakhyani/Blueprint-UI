<?php

namespace Framework\UiScaffold\Runtime;

abstract class FieldComponent extends UiComponent
{
    protected string $name;
    protected mixed $value = null;
    protected string $class = '';

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function value($value): static
    {
        $this->value = $value;
        return $this;
    }

    public function class(string $class): static
    {
        $this->class = $class;
        return $this;
    }
}
