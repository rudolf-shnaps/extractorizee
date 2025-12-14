<?php

declare(strict_types=1);

namespace Extractorizee\Node;

use Extractorizee\Abstracts\NodeItemAbstract;

final class NodeDataItem extends NodeItemAbstract
{
    public function __construct(&$parent, int|string|null $key, &$node, array $ext)
    {
        parent::__construct($parent, $key, $node);
        $this->ext = $this->makeExt(...$ext);
    }

    private function makeExt(string|null $type, bool $exists, bool $empty, int $length): array
    {
        return
            [
                "type" => $type,
                "exists" => $exists,
                "empty" => $empty,
                "length" => $length,
            ];
    }
}
