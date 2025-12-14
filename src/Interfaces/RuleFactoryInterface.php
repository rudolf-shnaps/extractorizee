<?php

declare(strict_types=1);

namespace Extractorizee\Interfaces;

use Extractorizee\Rule\RuleItem;

interface RuleFactoryInterface
{
    public function make(string $data, string $path): RuleItem;
}
