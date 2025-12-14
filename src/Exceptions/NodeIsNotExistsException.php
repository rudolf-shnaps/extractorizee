<?php

declare(strict_types=1);

namespace Extractorizee\Exceptions;

use Exception;

final class NodeIsNotExistsException extends Exception
{
    public function __construct(string $mark, string $path)
    {
        parent::__construct("[{$mark}] [{$path}] does not exist");
    }
}
