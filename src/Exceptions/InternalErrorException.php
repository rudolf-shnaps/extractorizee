<?php

declare(strict_types=1);

namespace Extractorizee\Exceptions;

use Exception;

final class InternalErrorException extends Exception
{
    public function __construct($mark, $text)
    {
        parent::__construct("[internal] [{$mark}] {$text}");
    }
}
