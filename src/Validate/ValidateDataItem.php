<?php

declare(strict_types=1);

namespace Extractorizee\Validate;

final class ValidateDataItem
{
    public mixed $node;
    public string|int|null $key;
    public bool $is_item;
    public string|null $type;
    public bool $exists;
    public bool $empty;
    public int $length;
    public string $path;
    public string $mode;

    public function __construct(mixed &$node, int|string|null $key, bool $is_item, string|null $type, bool $exists, bool $empty, int $length, string $path, string $mode)
    {
        $this->node = &$node;
        $this->key = $key;
        $this->is_item = $is_item;
        $this->type = $type;
        $this->exists = $exists;
        $this->empty = $empty;
        $this->length = $length;
        $this->path = $path;
        $this->mode = $mode;
    }
}
