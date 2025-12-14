<?php

declare(strict_types=1);

namespace Examples\Rules\Simple;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class SimpleRuleValidator extends RuleValidatorAbstract
{
    protected function nodeValidate(): bool
    {
        if ($this->data->node !== $this->config["value"]) {
            $this->addError("is not equal '{$this->config["value"]}'");
            return false;
        }

        return true;
    }

    protected function itemValidate(): bool
    {
        return true;
    }
}
