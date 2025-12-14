<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\NonEmpty;

use Extractorizee\Config;
use Extractorizee\Abstracts\RuleFactoryAbstract;

final class NonEmptyRuleFactory extends RuleFactoryAbstract
{
    protected function init(): void
    {

    }

    protected function parse(string $data, string $path): array
    {
        $config = [];
        ["node" => $node, "key" => $key, "item" => $item] = $this->maskParse($data, $path);
        if ($item === null) {
            $item = "#";
        }

        if ($node === null) {
            $this->exception("parse error empty: node<item>, node must not be empty", $path, 300);
        }

        [$config["node"], $config["node_errors"]] = $this->calculate($node);
        [$config["item"], $config["item_errors"]] = $this->calculate($item);

        $config = $this->prepareConfig($config, $path);
        $config = $this->makeConfig(...$config);

        return $config;
    }

    private function calculate(string $list): array
    {
        $is_off = false;
        $errors = [];

        $values = \explode("|", $list);

        foreach ($values as $i => $v) {
            if ($v === "#") {
                $is_off = true;
                break;
            }
            if ($values[$i] && isset(Config::type_alias[$values[$i]])) {
                $values[$i] = Config::type_alias[$values[$i]];
            }
            if (! $this->isValueExists($v)) {
                $errors[] = $v;
            }
        }

        if ($is_off) {
            $values = ["#"];
            $errors = [];
        }

        return [\implode("|", $values), \implode(", ", $errors)];
    }

    private function prepareConfig(array $config, string $path): array
    {
        if ($config["node_errors"]) {
            $this->exception("parse error empty: node<item>, unsupported types in node ({$config["node_errors"]})", $path, 301);
        }
        if ($config["item_errors"]) {
            $this->exception("parse error empty: node<item>, unsupported types in item ({$config["item_errors"]})", $path, 302);
        }

        unset($config["node_errors"]);
        unset($config["item_errors"]);

        return $config;
    }

    private function makeConfig(string $node, string $item): array
    {
        return
            [
                "node" => $node,
                "item" => $item,
            ];
    }

    private function isValueExists(string $value): bool
    {
        if (! \in_array($value, Config::empty_values())) {
            return false;
        }

        return true;
    }
}
