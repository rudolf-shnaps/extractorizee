<?php

declare(strict_types=1);

namespace Extractorizee\Node;

use Extractorizee\Node\NodeTemplateItem;
use Extractorizee\Node\NodeDataItem;
use Extractorizee\Node\NodeMapItem;
use Extractorizee\Exceptions\NodeIsNotExistsException;

final class NodeMake
{
    public function __construct()
    {

    }

    public function template(&$template_parent, int|string|null $template_key, &$template_node, bool $is_item): NodeTemplateItem
    {
        $ext = ["is_item" => $is_item];
        $template_item = new NodeTemplateItem($template_parent, $template_key, $template_node, $ext);

        return $template_item;
    }

    public function data(&$data_parent, int|string|null $data_key, &$data_node, $path): NodeDataItem
    {
        $parent = null;
        $key = null;
        $node = null;

        $exists = false;

        if ($data_node !== null) {
            $parent = &$data_parent;
            $key = $data_key;
            $node = &$data_node;
            $exists = true;
        }
        if ($data_node === null && $data_parent !== null && $data_key !== null) {
            $parent = &$data_parent;
            $key = $data_key;

            $keyof = \gettype($parent);
            if ($keyof === "array" && \array_key_exists($key, $parent)) {
                $node = &$parent[$key];
                $exists = true;
            }
            if ($keyof === "object" && \property_exists($parent, $key)) {
                $node = &$parent->$key;
                $exists = true;
            }
        }

        if ($node === null && $parent === null) {
            throw new NodeIsNotExistsException("data", $path);
        }

        $ext = $this->dataExt($node, $exists);
        $data_item = new NodeDataItem($parent, $key, $node, $ext);

        return $data_item;
    }

    private function dataExt(mixed &$node, bool $exists): array
    {
        $return =
            [
                "exists" => false,
                "empty" => true,
                "length" => 0,
                "type" => null
            ];

        if ($exists) {
            $return["exists"] = true;

            $return["type"] = \gettype($node);

            if ($node === null && $return["type"] === "NULL") {
                $return["empty"] = true;
            }
            if ($node !== null && \in_array($return["type"], ["integer", "double"])) {
                $return["empty"] = empty($node);
            }
            if ($node !== null && \in_array($return["type"], ["array", "object"])) {
                $return["length"] = \count((array)$node);
                $return["empty"] = $return["length"] ? false : true;
            }
            if ($node !== null && $return["type"] === "boolean") {
                $return["empty"] = empty($node);
            }
            if ($node !== null && $return["type"] === "string") {
                $return["length"] = \mb_strlen($node);
                $return["empty"] = ($node === "") ? true : false;
            }
        }

        return $return;
    }

    public function map(&$map_parent, int|string|null $map_key, &$map_node)
    {
        $map_item = new NodeMapItem($map_parent, $map_key, $map_node);
        return $map_item;
    }
}
