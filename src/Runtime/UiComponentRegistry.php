<?php

namespace Framework\UiScaffold\Runtime;

class UiComponentRegistry
{
    protected static array $components = [];

    public static function register(string $type, string $class)
    {
        self::$components[$type] = $class;
    }

    public static function make(string $type, string $name)
    {
        if (!isset(self::$components[$type])) {
            throw new \RuntimeException("UI component [$type] not registered.");
        }

        return new self::$components[$type]($name);
    }
}
