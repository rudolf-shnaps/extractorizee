<?php

declare(strict_types=1);

namespace Extractorizee\Abstracts;

use Extractorizee\Exceptions\InvalidPropertyException;

abstract class NodeItemAbstract
{
    public mixed $parent;
    public int|string|null $key;
    public mixed $node;
    /** @var array<string, mixed> $ext */
    protected array $ext;

    public function __construct(mixed &$parent, int|string|null $key, mixed &$node)
    {
        $this->parent = &$parent;
        $this->key = $key;
        $this->node = &$node;
        $this->ext = [];
    }

    public function __get(string $key): mixed
    {
        if (! \array_key_exists($key, $this->ext)) {
            throw new InvalidPropertyException("node", $key);
        }
        return $this->ext[$key];
    }
}
