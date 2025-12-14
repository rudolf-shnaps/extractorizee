<?php

declare(strict_types=1);

namespace Extractorizee\Exceptions;

use Exception;

final class RuleRegisterException extends Exception
{
    public function __construct($mark, $text)
    {
        parent::__construct("[{$mark}] {$text}");
    }
}
