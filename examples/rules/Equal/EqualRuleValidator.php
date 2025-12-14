<?php

declare(strict_types=1);

namespace Examples\Rules\Equal;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class EqualRuleValidator extends RuleValidatorAbstract
{
    protected function nodeValidate(): bool
    {
        return $this->compare("node");
    }

    protected function itemValidate(): bool
    {
        $compare_item = false;
        $compare_key = $this->compare("key");

        if ($compare_key) {
            $compare_item = $this->compare("item");
        }

        return $compare_item;
    }

    private function compare(string $k): bool
    {
        if ($this->config[$k] === "#") {
            return true;
        }

        $return = false;

        if ($k === "key") {
            $return = ($this->data->key === $this->config[$k]);
        } else {
            $return = ($this->data->node === $this->config[$k]);
        }

        if ($return === false) {
            $this->addError("{$k} is not a '{$this->config[$k]}'");
        }

        return $return;
    }
}
