<?php

namespace Framework\UiScaffold\Runtime;

class DatatableRegistry
{
    protected static array $tables = [];

    public static function register(string $name, array $config): void
    {
        self::$tables[$name] = $config;
    }

    public static function get(string $name): array
    {
        if (!isset(self::$tables[$name])) {
            throw new \RuntimeException("Datatable [$name] is not registered.");
        }

        return self::$tables[$name];
    }
}
