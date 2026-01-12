<?php

namespace Framework\UiScaffold\Runtime;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

abstract class UiComponent implements Htmlable
{
    abstract public function render(): string;

    public function toHtml()
    {
        return new HtmlString($this->render());
    }

    public function __toString(): string
    {
        return $this->render();
    }

    protected function view(string $view, array $data = []): string
    {
        return view($view, $data)->render();
    }

    protected function raw(string $html): HtmlString
    {
        return new HtmlString($html);
    }
}
