<?php

declare(strict_types=1);

namespace Extractorizee\Validate;

use Extractorizee\Validate\ValidateContextItem;
use Extractorizee\Exceptions\InvalidPropertyException;

final class ValidateContext
{
    /** @var array<string, ValidateContextItem> $items*/
    private array $items;

    public function __construct()
    {
        $this->items = [];
    }

    public function getItem(string $path): ValidateContextItem
    {
        if (! \array_key_exists($path, $this->items)) {
            throw new InvalidPropertyException("validate context item", $path);
        }
        return $this->items[$path];
    }

    public function getParentItem(string $path, string|int|null $key): null|ValidateContextItem
    {
        if ($key !== null) {
            $key = (string)$key;
            $key_len = \mb_strlen(".".$key);
            $path = \mb_substr($path, 0, -$key_len);

            return $this->getItem($path);
        }

        return null;
    }

    public function setItem(string $path, ValidateContextItem $item): void
    {
        $this->items[$path] = $item;
    }
}
