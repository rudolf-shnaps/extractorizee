<?php

declare(strict_types=1);

namespace Extractorizee\Exceptions;

use Exception;

final class InvalidPropertyException extends Exception
{
    public function __construct(string $mark, string $property, int $code = 0)
    {
        parent::__construct("[{$mark}] attempt to access a non-existent property '{$property}'", $code);
    }
}
