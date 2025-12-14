<?php

declare(strict_types=1);

namespace Extractorizee\Exceptions;

use Exception;

final class IterableOrDeepTypeMismatchException extends Exception
{
    public function __construct(string $mark, string $path, string $text)
    {
        parent::__construct("[{$mark}] [{$path}] node type mismatch: {$text}");
    }
}
