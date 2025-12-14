<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\NonEmpty;

use Extractorizee\Abstracts\RuleValidatorAbstract;

final class NonEmptyRuleValidator extends RuleValidatorAbstract
{
    private const error_code = ["node" => 1, "item" => 2];

    protected function nodeValidate(): bool
    {
        return $this->compare("node");
    }

    protected function itemValidate(): bool
    {
        return $this->compare("item");
    }

    private function compare(string $k): bool
    {
        $type = $this->data->type;
        $empty = $this->data->empty;

        $values = \explode("|", $this->config[$k]);

        foreach ($values as $v) {
            if (($v === $type || $v === "any") && $empty) {
                $this->addError("is empty", self::error_code[$k]);
                return false;
            }
            if (($v === "numeric" || $v === "any") && $this->isNumericEmpty()) {
                $this->addError("is empty", self::error_code[$k]);
                return false;
            }
        }

        return true;
    }

    private function isNumericEmpty()
    {
        $node = &$this->data->node;
        $type = $this->data->type;

        if (\is_numeric($node) && \in_array($type, ["integer", "double", "string"])) {
            if (empty((int)$node) && empty((float)$node)) {
                return true;
            }
        }

        return false;
    }
}
