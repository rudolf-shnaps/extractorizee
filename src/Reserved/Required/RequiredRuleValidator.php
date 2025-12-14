<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Required;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class RequiredRuleValidator extends RuleValidatorAbstract
{
    protected function nodeValidate(): bool
    {
        // если узел не существует и нет правила default для этого node
        // то останавливаем остальные правила не проверяем
        if ($this->data->exists === false) {
            $this->setStop(true);
        }

        if ($this->config["node"] === "true" && $this->data->exists === false) {
            $this->addError("does not exist", 1);
        }

        return $this->data->exists;
    }

    protected function itemValidate(): bool
    {
        // т.к. этот метод вызывается на item'ах object, array, list
        // то item заранее не определены в шаблоне и достаются
        // как есть, а значит всегда существуют
        return true;
    }
}
