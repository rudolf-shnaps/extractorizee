<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Length;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class LengthRuleValidator extends RuleValidatorAbstract
{
    private const error_code = ["node" => 1, "key" => 2, "item" => 3];

    protected function nodeValidate(): bool
    {
        return $this->compare("node");
    }

    protected function itemValidate(): bool
    {
        $compare_main = false;

        // проверяем тип ключа, если проверка не пройдена,
        // то проверка item не происходит - экономим ресурсы
        $compare_key = $this->compare("key");

        if ($compare_key) {
            $compare_main = $this->compare("item");
        }

        return $compare_main;
    }

    private function compare(string $k): bool
    {
        // # проверки отключены
        if ($this->config[$k] === "#") {
            return true;
        }

        $return = true;

        if ($k === "key") {
            $type = \gettype($this->data->key);
        } else {
            $type = $this->data->type;
        }

        // если не строка, не массив или не объект, то пропускаем проверку
        // проверяем длину, что может иметь длину
        if (! \in_array($type, ["string", "array", "object"])) {
            return true;
        }

        $length = $this->data->length;
        if ($k === "key") {
            $length = \mb_strlen($this->data->key);
        }

        if ($this->config["{$k}_range"]) {
            [$min, $max] = \explode("|", $this->config[$k]);
            if ($min !== "#") {
                $min = (int) $min;
                if ($length < $min) {
                    $return = false;
                    $this->addError("{$k} length={$length} is less than min={$min}", self::error_code[$k]);
                }
            }
            if ($return && $max !== "#") {
                $max = (int) $max;
                if ($length > $max) {
                    $return = false;
                    $this->addError("{$k} length={$length} is greater than max={$max}", self::error_code[$k]);
                }
            }
        } else {
            if ($length === (int) $this->config[$k]) {
                $return = true;
            } else {
                $return = false;
                $this->addError("{$k} length={$length} is not equal {$this->config[$k]}", self::error_code[$k]);
            }
        }

        return $return;
    }
}
