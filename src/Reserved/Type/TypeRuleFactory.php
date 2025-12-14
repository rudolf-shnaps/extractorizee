<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Type;

use Extractorizee\Config;
use Extractorizee\Abstracts\RuleFactoryAbstract;

final class TypeRuleFactory extends RuleFactoryAbstract
{
    private array $structs = [];
    private array $types = [];

    protected function init(): void
    {
        if ($this->schema_config && \gettype($this->schema_config) === "object") {
            $structs = \array_keys((array)$this->schema_config);

            foreach ($structs as $s) {
                if (\in_array($s, Config::type_common())) {
                    $this->exception("this name of type '{$s}' is already used", "", 100);
                }

                $this->structs[] = $s;
            }
        }

        $this->types = \array_merge(Config::type_common(), $this->structs);
    }

    protected function parse(string $data, string $path): array
    {
        $config = [];

        ["node" => $node, "key" => $key, "item" => $item] = $this->maskParse($data, $path);

        if ($node === null) {
            $this->exception("parse error type: node<key, item>, node must not be empty", $path, 101);
        }

        $config = $this->setEmptyConfig("node", $config);
        $config = $this->setEmptyConfig("key", $config);
        $config = $this->setEmptyConfig("item", $config);
        $config = $this->setEmptyConfigLink($config);

        if ($node) {
            [$config["node"], $config["_node"], $config["node_structs"], $config["node_union"], $config["node_errors"]] = $this->calculate($node);
        }
        if ($key) {
            [$config["key"], $config["_key"], $config["key_structs"], $config["key_union"], $config["key_errors"]] = $this->calculate($key);
        }
        if ($item) {
            [$config["item"], $config["_item"], $config["item_structs"], $config["item_union"], $config["item_errors"]] = $this->calculate($item);
        }

        $config = $this->prepareConfig($config, $path);
        $config = $this->makeConfig(...$config);

        return $config;
    }

    private function calculate(string $list): array
    {
        $is_any = false;
        $union = false;
        $structs = [];
        $errors = [];

        // заполняем как есть
        $type = $_type = \explode("|", $list);

        foreach ($type as $i => $v) {
            // проверяем на any
            if ($v === "any") {
                $is_any = true;
                break;
            }

            // проверяем есть ли в алиасах
            if ($type[$i] && isset(Config::type_alias[$type[$i]])) {
                $_type[$i] = $type[$i];
                $type[$i] = Config::type_alias[$type[$i]];
            }
            // если нет и в алиасах, то проверяем на существование
            $type[$i] = ($type[$i] && $this->isTypeExists($type[$i])) ? $type[$i] : null;

            // проверяем есть ли и заполняем структуры
            if ($this->isStruct($type[$i])) {
                $structs[] = $type[$i];
            }

            // если тип не найден, то добавляем в ошибки
            if ($type[$i] === null) {
                $errors[] = $v;
            }

            if ($i > 0) {
                $union = true;
            }
        }

        if ($is_any) {
            $type = $_type = ["any"];
            $union = false;
            $structs = [];
            $errors = [];
        }

        return [\implode("|", $type), \implode("|", $_type), $structs, $union, \implode(", ", $errors)];
    }

    private function setEmptyConfigLink(array $config): array
    {
        $config["link"] = null;
        return $config;
    }

    private function setEmptyConfig($k, array $config): array
    {
        $config[$k] = $config["_{$k}"] = null;
        $config["{$k}_structs"] = [];
        $config["{$k}_union"] = false;
        $config["{$k}_errors"] = "";

        return $config;
    }

    private function prepareConfig(array $config, string $path): array
    {
        // если node это любой тип, то значит удаляем
        // типы для item и key
        if ($config["node"] === "any") {
            $config = $this->setEmptyConfig("key", $config);
            $config = $this->setEmptyConfig("item", $config);
        }

        // если структуры есть и в колечестве 1, то заполняем ссылку
        if ($config["node_union"] === false && \count($config["node_structs"]) === 1) {
            $config["link"] = "node";
            // т.к. node это гарантировано структура, то значит
            // описания key и item не нужны,
            // плюс таким образом убираем ситуацию, когда
            // и node и item с одной структурой, и в появится конфликт,
            // что попадет в link
            $config = $this->setEmptyConfig("key", $config);
            $config = $this->setEmptyConfig("item", $config);
        }
        if ($config["item_union"] === false && \count($config["item_structs"]) === 1) {
            $config["link"] = "item";
        }

        if ($config["node_errors"]) {
            $this->exception("parse error type: node<key, item>, unsupported types in node ({$config["node_errors"]})", $path, 103);
        }
        if ($config["item_errors"]) {
            $this->exception("parse error type: node<key, item>, unsupported types in item ({$config["item_errors"]})", $path, 105);
        }

        if ($config["key_errors"]) {
            $this->exception("parse error type: node<key, item>, unsupported types in key ({$config["key_errors"]})", $path, 104);
        }
        if ($config["key"]) {
            foreach (\explode("|", $config["key"]) as $key) {
                if (! \in_array($key, Config::type_keys_type_allow)) {
                    $this->exception("parse error type: node<key, item>, key must be (any, integer/int, string/str, numeric/num)", $path, 102);
                }
            }
        }

        unset($config["node_errors"]);
        unset($config["key_errors"]);
        unset($config["item_errors"]);

        return $config;
    }

    private function makeConfig(
        string|null $node,
        string|null $_node,
        array $node_structs,
        bool $node_union,
        string|null $key,
        string|null $_key,
        array $key_structs,
        bool $key_union,
        string|null $item,
        string|null $_item,
        array $item_structs,
        bool $item_union,
        string|null $link
    ): array {
        // _node, _key, _item - сюда попадает тип, который написан в шаблоне
        // node, key, item - сюда попадает тип, который ожидается при вычеслении gettype()
        return
            [
                "node" => $node,
                "_node" => $_node,
                "node_structs" => $node_structs,
                "node_union" => $node_union,

                "key" => $key,
                "_key" => $_key,
                "key_structs" => $key_structs,
                "key_union" => $key_union,

                "item" => $item,
                "_item" => $_item,
                "item_structs" => $item_structs,
                "item_union" => $item_union,

                "link" => $link,
            ];
    }

    private function isTypeExists(string $type): bool
    {
        if (! \in_array($type, $this->types)) {
            return false;
        }

        return true;
    }

    private function isStruct(string|null $type): bool
    {
        return \in_array($type, $this->structs);
    }
}
