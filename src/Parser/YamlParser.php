<?php

namespace Framework\UiScaffold\Parser;

use Symfony\Component\Yaml\Yaml;

class YamlParser
{
    public function __construct(private string $path) {}

    public function parse(): array
    {
        $data = Yaml::parseFile($this->path);
        return $data['resources'] ?? [];
    }
}
