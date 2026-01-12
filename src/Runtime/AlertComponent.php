<?php

namespace Framework\UiScaffold\Runtime;

class AlertComponent extends UiComponent
{
    protected string $type = 'success';
    protected string $content;

    public function __construct(string $content)
    {
        $this->content = $content;
    }

    public function type(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function render(): string
    {
        return $this->view('ui-scaffold::alert', [
            'type'    => $this->type,
            'content' => $this->content,
        ]);
    }
}
