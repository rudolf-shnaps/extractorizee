<?php

declare(strict_types=1);

namespace Examples\Api;

final class ArrayConvert
{
    public function toString(array $array): string
    {
        $string = \var_export($array, true);

        $string = \preg_replace(
            [
                "/^array \(/",
                "/(\\n[\\s]*)(array\s\()/m",
                "/(\\n[\\s]*)(\)\,)/m",
                "/\)$/",
                "/(\[\\n[\\s]*\],)/m"
            ],
            [
                "[",
                "[",
                "\$1],",
                "]",
                "[],"
            ],
            $string
        );

        $string = \preg_replace_callback("/^(\\s*)/m", function ($m) {
            return \str_repeat(" ", \strlen($m[1]) * 2);
        }, $string);

        return $string;
    }

    public function toArray(string $string): array
    {
        $array = [];
        eval("\$array={$string};");

        return $array;
    }
}
