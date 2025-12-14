<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Length;

use Extractorizee\Abstracts\RuleFactoryAbstract;

final class LengthRuleFactory extends RuleFactoryAbstract
{
    protected function init(): void
    {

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
            $this->exception("parse error length: node<key, item>, node must not be empty", $path, 600);
        }

        [$config["node"], $config["node_range"], $config["node_errors"]] = $this->calculate($node);
        [$config["key"], $config["key_range"], $config["key_errors"]] = $this->calculate($key);
        [$config["item"], $config["item_range"], $config["item_errors"]] = $this->calculate($item);

        $config = $this->prepareConfig($config, $path);
        $config = $this->makeConfig(...$config);

        return $config;
    }

    private function calculate(string $list): array
    {
        $is_off = false;
        $values = "";
        $range = false;
        $errors = [];

        // определяем значение это диапазон или нет
        // диапазон определяется наличием .. между двумя числами
        if (\mb_strpos($list, "..") === false) {
            $list = \trim($list);
            if ($list === "#") {
                $is_off = true;
            } else {
                if (\preg_match("/[0-9]{1,}/", $list)) {
                    // если у числа есть начальные нули
                    $values = (int) $list;
                    $values = (string) $values;
                } else {
                    $errors[] = $list;
                }
            }
        } else {
            $list = \explode("..", $list);
            $min = "#";
            $max = "#";
            foreach ($list as $i => $v) {
                if ($i > 1) {
                    break;
                }
                $v = \trim($v);
                if ($v === "#") {
                    continue;
                }
                if (\preg_match("/[0-9]{1,}/", $v)) {
                    $v = (int) $v;
                    if ($i === 0) {
                        $min = $v;
                    }
                    if ($i === 1) {
                        $max = $v;
                    }
                } else {
                    if ($v === "") {
                        $v = "empty range border";
                    }
                    $errors[] = $v;
                    break;
                }
            }
            $values = "{$min}|{$max}";
            $range = true;
            if ($min !== "#" && $max !== "#" && $min > $max) {
                $errors[] = "min={$min} is greater than max={$max}";
            }
            if ($values === "#|#" && \count($errors) === 0) {
                $is_off = true;
            }
        }

        if ($is_off) {
            $values = "#";
            $range = false;
            $errors = [];
        }

        return [$values, $range, \implode(", ", $errors)];
    }

    private function prepareConfig(array $config, string $path): array
    {
        if ($config["node_errors"]) {
            $this->exception("parse error length: node<key, item>, unsupported values in node ({$config["node_errors"]})", $path, 601);
        }
        if ($config["key_errors"]) {
            $this->exception("parse error length: node<key, item>, unsupported values in key ({$config["key_errors"]})", $path, 602);
        }
        if ($config["item_errors"]) {
            $this->exception("parse error length: node<key, item>, unsupported values in item ({$config["item_errors"]})", $path, 603);
        }

        unset($config["node_errors"]);
        unset($config["key_errors"]);
        unset($config["item_errors"]);

        return $config;
    }

    private function makeConfig(string $node, bool $node_range, string $key, bool $key_range, string $item, bool $item_range): array
    {
        return
            [
                "node" => $node,
                "node_range" => $node_range,

                "key" => $key,
                "key_range" => $key_range,

                "item" => $item,
                "item_range" => $item_range,
            ];
    }
}
