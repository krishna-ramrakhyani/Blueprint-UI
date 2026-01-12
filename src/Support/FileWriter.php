<?php

namespace Framework\UiScaffold\Support;

class FileWriter
{
    public static function write(string $path, string $content): void
    {
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, $content);
    }
}
