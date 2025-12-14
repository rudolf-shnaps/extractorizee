<?php

declare(strict_types=1);

namespace Extractorizee\Interfaces;

use Extractorizee\Validate\ValidateContextItem;

interface RuleValidatorInterface
{
    public function validate(): ValidateContextItem;
}
