<?php

namespace Framework\UiScaffold\Runtime;

class DatatableRegistry
{
    protected static array $tables = [];

    public static function register(string $name, array $config)
    {
        self::$tables[$name] = $config;
    }

    public static function get(string $name): array
    {
        if (!isset(self::$tables[$name])) {
            throw new \Exception("Datatable [$name] not registered");
        }

        return self::$tables[$name];
    }
}
