<?php

declare(strict_types=1);

namespace Extractorizee\Node;

use Extractorizee\Exceptions\InvalidPropertyException;

final class NodeMetaItem
{
    private array $keys;

    public function __construct()
    {
        $this->keys = [];
    }

    public function __get(string $key)
    {
        if (! \array_key_exists($key, $this->keys)) {
            throw new InvalidPropertyException("node meta", $key);
        }
        return $this->keys[$key];
    }

    public function __set(string $key, $value): void
    {
        $this->keys[$key] = $value;
    }
}
