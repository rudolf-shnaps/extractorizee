<?php

declare(strict_types=1);

namespace Extractorizee\Exceptions;

use Exception;

final class RecursionException extends Exception
{
    public function __construct(string $path)
    {
        parent::__construct("[schema] recursion in path={$path}");
    }
}
