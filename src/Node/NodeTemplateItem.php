<?php

declare(strict_types=1);

namespace Extractorizee\Node;

use Extractorizee\Abstracts\NodeItemAbstract;
use Extractorizee\Rule\RuleListItem;
use Extractorizee\Node\NodeMetaItem;
use Extractorizee\Exceptions\InvalidPropertyException;

final class NodeTemplateItem extends NodeItemAbstract
{
    public function __construct(&$parent, int|string|null $key, &$node, array $ext)
    {
        parent::__construct($parent, $key, $node);
        $this->ext = $this->makeExt(...$ext);
    }

    private function makeExt(bool $is_item)
    {
        return
            [
                "is_item" => $is_item
            ];
    }

    public function getRules(string $symbol, $from = "node"): RuleListItem
    {
        if (! isset($this->$from->$symbol->rules)) {
            throw new InvalidPropertyException("schema node rule", "rule");
        }

        return $this->$from->$symbol->rules;
    }

    public function getMeta(string $symbol, $from = "node"): NodeMetaItem
    {
        if (! isset($this->$from->$symbol->meta)) {
            throw new InvalidPropertyException("schema node meta", "meta");
        }

        return $this->$from->$symbol->meta;
    }
}
