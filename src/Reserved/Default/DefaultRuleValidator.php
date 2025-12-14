<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Default;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class DefaultRuleValidator extends RuleValidatorAbstract
{
    protected function nodeValidate(): bool
    {
        $this->setResolved("resolved", false);
        $this->setResolved("value", null);

        if ($this->data->exists === false) {
            if (! isset($this->actions["resolve_default"])) {
                $this->exception("'resolve_default' action was expected", 400);
            }

            $default = $this->actions["resolve_default"]($this->config["value"]);
            $this->setResolved("resolved", true);
            $this->setResolved("value", $default);
        }

        // default по сути не валидотор, поэтому не должен выдавать ошибки
        return true;
    }

    protected function itemValidate(): bool
    {
        // т.к. этот метод вызывается на item'ах object, array, list
        // то item заранее не определены в шаблоне и достаются
        // как есть, а значит всегда существуют
        return true;
    }
}
