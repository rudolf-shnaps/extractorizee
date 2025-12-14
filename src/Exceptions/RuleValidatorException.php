<?php

declare(strict_types=1);

namespace Extractorizee\Exceptions;

use Exception;

/*
code 0.. - abstract
code 100.. - type
code 200.. - required
code 300.. - empty
code 400.. - default
code 500.. - pattern
code 600.. - length
*/

final class RuleValidatorException extends Exception
{
    public function __construct(string $rule, string $text, string $path, int $code = 0)
    {
        parent::__construct("[{$rule}] [validator] [{$path}] {$text}", $code);
    }
}
