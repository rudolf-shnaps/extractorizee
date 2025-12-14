<?php

declare(strict_types=1);

namespace Examples\Api;

final class StartData
{
    private array $list;

    public function __construct()
    {
        $this->list = ["validate", "extract", "errors", "recipes", "rules", "sandbox"];
    }

    public function jsonData(): array
    {
        $return = [];
        foreach ($this->list as $n) {
            $return[$n] =
                [
                    "schema" => $this->getContent(__DIR__."/../resources/api/json", "schema_{$n}"),
                    "data" => $this->getContent(__DIR__."/../resources/api/json", "data_{$n}"),
                    "result" => "",
                    "errors" => ""
                ];
        }

        return $return;
    }

    public function arrayData(): array
    {
        $return = [];
        foreach ($this->list as $n) {
            $return[$n] =
                [
                    "schema" => $this->getContent(__DIR__."/../resources/api/array", "schema_{$n}"),
                    "data" => require(__DIR__."/../resources/api/array/data_{$n}.php"),
                    "result" => "",
                    "errors" => ""
                ];
        }

        return $return;
    }

    public function getContent(string $path, string $name)
    {
        $content = \file_get_contents("{$path}/{$name}.json");
        $content = $content ? \trim($content) : "";
        if (! $content) {
            throw new \Exception("File {$name}.json is empty");
        }

        return $content;
    }
}
