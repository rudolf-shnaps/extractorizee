<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Quick;

use Extractorizee\Abstracts\RuleValidatorAbstract;
use Extractorizee\Reserved\Quick\QuickRuleCtx;

final class QuickRuleValidator extends RuleValidatorAbstract
{
    protected function nodeValidate(): bool
    {
        $addError = function (string $text, int $code = 0): void {
            $this->addError($text, $code);
        };

        $ctx = new QuickRuleCtx($this->data->node, $addError);

        return $this->config["node"]($ctx);
    }

    protected function itemValidate(): bool
    {
        $addError = function (string $text, int $code = 0): void {
            $this->addError($text, $code);
        };

        $ctx = new QuickRuleCtx($this->data->node, $addError);

        return $this->config["item"]($ctx);
    }
}
