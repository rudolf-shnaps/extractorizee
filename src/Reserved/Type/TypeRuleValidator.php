<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Type;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class TypeRuleValidator extends RuleValidatorAbstract
{
    private const error_code = ["node" => 1, "key" => 2, "item" => 3];

    protected function nodeValidate(): bool
    {
        return $this->compare("node");
    }

    protected function itemValidate(): bool
    {
        $compare_key = true;
        $compare_main = false;

        // проверяем тип ключа, если проверка не пройдена,
        // то проверка item не происходит - экономим ресурсы
        // смотрим природу ключа, если родитель это гарантировано list
        // то игнорируем проверку ключа
        $parent = $this->getParentResolved("type");
        // от наличия ключа is_list и его типа зависит проверка ключа,
        // обязательно проверяем
        if (! isset($parent["is_list"]) || \gettype($parent["is_list"]) !== "boolean") {
            $this->exception("'is_list' does not exist or incorrect type", 100);
        }
        if ($parent["is_list"] === false) {
            $compare_key = $this->compareKey();
        }

        if ($compare_key) {
            $compare_main = $this->compare("item");
        }

        return $compare_main;
    }

    private function compare(string $k): bool
    {
        $return = false;

        if ($this->config["{$k}_union"] === true) {
            $return = $this->compareUnion($k);
        }
        if ($this->config["{$k}_union"] === false) {
            $return = $this->compareRegular($k);
        }

        if (! $return) {
            $this->addError("{$k} type mismatch", self::error_code[$k]);
        }

        return $return;
    }

    private function compareUnion(string $k): bool
    {
        $return = false;

        $node = &$this->data->node;
        $type = $this->data->type;

        $is_list = false;
        $resolved_type = null;
        $resolved_struct = null;

        // сначала проверяем структуры,
        // т.к. структура может совпасть с обычным типом - например object
        if ($this->config["{$k}_structs"]) {
            if (! isset($this->actions["resolve_struct"])) {
                $this->exception("'resolve_struct' action was expected", 101);
            }
            $resolved_struct = $this->actions["resolve_struct"]($this->config["{$k}_structs"]);
            if ($resolved_struct !== null) {
                $return = true;
            }
        }
        // если в структурах нет, проверяем на обычные типы
        if ($return === false) {
            $types = \explode("|", $this->config[$k]); // типы из gettype
            $_types = \explode("|", $this->config["_{$k}"]); // алиасы типов, которые записаны в правиле

            // "is_list"=>null чтобы понять заполнятлся ли по ходу работы foreach
            $_return = ["return" => false, "is_array" => false, "is_list" => null, "resolved" => null, "test" => false];
            foreach ($types as $i => $t) {
                if ($t === $type) {
                    $_return["return"] = true;
                    // найден имеено array
                    if ($types[$i] === "array" && $_types[$i] !== "list") {
                        $_return["is_array"] = true;
                    }
                    // найден имеено list
                    if ($types[$i] === "array" && $_types[$i] === "list") {
                        $_return["is_list"] = $this->isList($node);
                    }
                }
                if ($t === "numeric" && \is_numeric($node)) {
                    $_return["return"] = true;
                }

                if ($_return["return"]) {
                    $_return["resolved"] = $type;
                    $this->compareException($types[$i], $_types[$i]);
                }
            }
            if ($_return["return"]) {
                $return = $_return["return"];
                // в union точно был list и он единственный из типов array
                // значит и return это значение $_return["is_list"]
                if ($_return["resolved"] === "array" && $_return["is_list"] !== null && $_return["is_array"] === false) {
                    $return = $_return["is_list"];
                }
                if ($return) {
                    $resolved_type = $_return["resolved"];
                    $is_list = $_return["is_list"] ? true : false;
                }
            }
        }

        if ($resolved_struct !== null && $resolved_type !== null) {
            $this->exception("struct and template were resolved - there must be only one of them", 103);
        }
        if ($resolved_struct === null && $resolved_type === null) {
            $return = false;
        }

        if ($resolved_struct !== null) {
            $this->setResolved("struct", $resolved_struct);
        }
        if ($resolved_type !== null) {
            $this->setResolved("type", $resolved_type);
            $this->setResolved("is_list", $is_list);
        }

        return $return;
    }

    private function compareRegular(string $k): bool
    {
        if ($this->config[$k] === "any") {
            return true;
        }

        $return = false;

        $node = &$this->data->node;
        $type = $this->data->type;

        $is_list = false;
        $resolved_struct = null;

        if ($type === $this->config[$k]) {
            $return = true;
        }
        if ($this->config[$k] === "array" && $this->config["_{$k}"] === "list") {
            $return = $is_list = $this->isList($node);
        }
        // если заявленный тип numeric и сам узел тоже numeric
        if ($this->config[$k] === "numeric" && \is_numeric($node)) {
            $return = true;
        }
        // если ссылка равняется текущему проверяемому узлу (node или item),
        // то это структура, резолвим
        if ($type !== $this->config[$k] && $this->config["link"] === $k && $this->config["{$k}_structs"]) {
            if (! isset($this->actions["resolve_struct"])) {
                $this->exception("'resolve_struct' action was expected", 104);
            }
            $resolved_struct = $this->actions["resolve_struct"]($this->config["{$k}_structs"]);
            if ($resolved_struct !== null) {
                $return = true;
            }
        }

        if ($return) {
            $this->compareException($this->config[$k], $this->config["_{$k}"]);
        }

        $this->setResolved("is_list", $is_list);
        if ($resolved_struct !== null) {
            $this->setResolved("struct", $resolved_struct);
        }

        return $return;
    }

    private function compareKey(): bool
    {
        $key = $this->data->key;

        if ($key === null) {
            $this->exception("non-empty key was expected", 105);
        }

        // если key из конфига узла NodeTemplateItem это null или any, то проверка не нужна
        if ($this->config["key"] === null || $this->config["key"] === "any") {
            return true;
        }

        $return = false;

        $type = \gettype($key);

        $types = \explode("|", $this->config["key"]);
        foreach ($types as $i => $t) {
            if ($type === $t) {
                $return = true;
            }
            if ($t === "numeric" && \is_numeric($key)) {
                $return = true;
            }
        }

        if (! $return) {
            $this->addError("key type mismatch", self::error_code["key"]);
        }

        return $return;
    }

    private function compareException(string $type, string $_type): void
    {
        $mode = $this->data->mode;

        if ($mode === "json" && \in_array($_type, ["array", "arr"])) {
            $this->exception("rule config error: type=list was expected, mode={$mode} is not compatible with type=array", 106);
        }
        if ($mode === "array" && $type === "object") {
            $this->exception("rule config error: type=array/arr was expected, mode={$mode} is not compatible with type=object", 107);
        }
    }

    private function isList(&$node): bool
    {
        if (\is_array($node)) {
            if (\count($node) === 0) {
                return true;
            } else {
                return (\array_keys($node) === \range(0, \count($node) - 1));
            }
        }
        return false;
    }
}
