<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Pattern;

use Extractorizee\Abstracts\RuleFactoryAbstract;

final class PatternRuleFactory extends RuleFactoryAbstract
{
    private array $patterns = [];

    protected function init(): void
    {
        if ($this->schema_config && \gettype($this->schema_config) === "object") {
            $keys = \array_keys((array)$this->schema_config);

            foreach ($keys as $k) {
                $pattern = $this->schema_config->{$k};
                if (\gettype($pattern) !== "string") {
                    $this->exception("one of patterns is not a string", "", 500);
                }
                $this->patterns[$k] = $pattern;
            }
        }
    }

    protected function parse(string $data, string $path): array
    {
        $config =
            [
                "node" => null,
                "key" => null,
                "item" => null
            ];

        ["node" => $node, "key" => $key, "item" => $item] = $this->maskParse($data, $path);
        if ($key === null) {
            $key = "#";
        }
        if ($item === null) {
            $item = "#";
        }

        if ($node === null) {
            $this->exception("parse error pattern: node<key, item>, node must not be empty", $path, 501);
        }

        [$config["node"], $config["node_errors"]] = $this->calculate($node);
        [$config["key"], $config["key_errors"]] = $this->calculate($key);
        [$config["item"], $config["item_errors"]] = $this->calculate($item);

        $config = $this->prepareConfig($config, $path);
        $config = $this->makeConfig(...$config);

        return $config;
    }

    private function calculate(string $list): array
    {
        $is_off = false;
        $patterns = [];
        $errors = [];

        $values = \explode("|", $list);

        foreach ($values as $i => $key) {
            if ($key === "#") {
                $is_off = true;
                break;
            }
            $patterns[] = $this->patterns[$key];
            if (! $this->isPatternExists($key)) {
                $errors[] = $key;
            }
        }

        if ($is_off) {
            $patterns = ["#"];
            $errors = [];
        }

        return [$patterns, \implode(", ", $errors)];
    }

    private function prepareConfig(array $config, string $path): array
    {
        if ($config["node_errors"]) {
            $this->exception("parse error pattern: node<item>, unsupported values in node ({$config["node_errors"]})", $path, 502);
        }
        if ($config["key_errors"]) {
            $this->exception("parse error pattern: node<item>, unsupported values in key ({$config["key_errors"]})", $path, 503);
        }
        if ($config["item_errors"]) {
            $this->exception("parse error pattern: node<item>, unsupported values in item ({$config["item_errors"]})", $path, 504);
        }

        unset($config["node_errors"]);
        unset($config["key_errors"]);
        unset($config["item_errors"]);

        return $config;
    }

    private function makeConfig(array $node, array $key, array $item): array
    {
        return
            [
                "node" => $node,
                "key" => $key,
                "item" => $item,
            ];
    }

    private function isPatternExists(string $key): bool
    {
        return isset($this->patterns[$key]);
    }
}
