<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Pattern;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class PatternRuleValidator extends RuleValidatorAbstract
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
            $this->exception("'is_list' does not exist or incorrect type", 500);
        }
        if (isset($parent["is_list"]) && $parent["is_list"] === false) {
            $compare_key = $this->compare("key");
        }

        if ($compare_key) {
            $compare_main = $this->compare("item");
        }

        return $compare_main;
    }

    private function compare(string $k): bool
    {
        // # проверки отключены
        if ($this->config[$k][0] === "#") {
            return true;
        }

        $return = false;

        if ($k === "key") {
            $type = \gettype($this->data->key);
            $test = $this->data->key;
        } else {
            $type = $this->data->type;
            $test = &$this->data->node;
        }

        // если тип нельзя привести к строке, то значит пропускаем проверку
        if (! \in_array($type, ["integer", "double", "string"])) {
            return true;
        }

        foreach ($this->config[$k] as $pattern) {
            $r = \preg_match("/{$pattern}/", (string)$test);

            if ($r === false) {
                $this->addError("{$k} pattern '{$pattern}' is incorrect", self::error_code[$k]);
                break;
            }
            if ($r === 1) {
                $return = true;
                break;
            }
        }

        if ($return === false) {
            $this->addError("{$k} pattern mismatch", self::error_code[$k]);
        }

        return $return;
    }
}
