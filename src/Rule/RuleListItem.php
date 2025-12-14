<?php

declare(strict_types=1);

namespace Extractorizee\Rule;

use Extractorizee\Rule\RuleItem;
use Extractorizee\Exceptions\InvalidPropertyException;

final class RuleListItem
{
    /** @var array<string, \Extractorizee\Rule\RuleItem> $list */
    private array $list;

    public function __construct()
    {
        $this->list = [];
    }

    public function setRule(string $name, RuleItem $rule)
    {
        if ($name) {
            $this->list[$name] = $rule;
        }
    }

    /** @return array<string, \Extractorizee\Rule\RuleItem> */
    public function getAll(): array
    {
        return $this->list;
    }

    public function __get($name): RuleItem
    {
        if (! \array_key_exists($name, $this->list)) {
            throw new InvalidPropertyException("rule list", $name);
        }
        return $this->list[$name];
    }
}
