<?php

declare(strict_types=1);

namespace Extractorizee\Node;

use Extractorizee\Config;
use Extractorizee\Node\NodeTemplateItem;
use Extractorizee\Node\NodeDataItem;
use Extractorizee\Node\NodeMake;
use Extractorizee\Validate\ValidateContextItem;
use Extractorizee\Exceptions\InternalErrorException;
use Extractorizee\Exceptions\NodeIsNotExistsException;
use Extractorizee\Exceptions\IterableOrDeepTypeMismatchException;

final class NodeNext
{
    private object $schema;
    private string $symbol;
    private string $mode;

    public NodeMake $make;

    public function __construct(object $schema, string $symbol, string $mode)
    {
        $this->schema = $schema;
        $this->symbol = $symbol;
        $this->mode = $mode;

        $this->make = new NodeMake();
    }

    /** @return array{add: string, items: array{}|array<mixed, array{template: NodeTemplateItem, data: NodeDataItem}>} */
    public function result(NodeTemplateItem $template, NodeDataItem $data, string $path, ValidateContextItem $validate)
    {
        $add = "";
        $items = [];

        ["type" => $type, "deep" => $deep, "iterable" => $iterable] = $this->nextType($template, $validate);

        switch ($type) {
            case "any":
                $add = "any";
                $items = $this->nextAny($template, $data, $path);
                break;

            case "NULL":
                $add = "null";
                $items = $this->nextNull($template, $data, $path);
                break;

            case "boolean":
            case "integer":
            case "double":
            case "string":
            case "numeric":
                $add = "scalar";
                $items = $this->nextScalar($template, $data, $path);
                break;

            case "array":
                $add = "array";
                $items = $this->nextArray($template, $data, $deep, $iterable, $path);
                break;

            case "object":
                $add = "object";
                $items = $this->nextObject($template, $data, $deep, $iterable, $path);
                break;
        }

        return ["add" => $add, "items" => $items];
    }

    public function getCommon($name)
    {
        if (! isset($this->schema->common->$name)) {
            throw new NodeIsNotExistsException("extract", "\$schema.common.{$name}");
        }

        return $this->schema->common->$name;
    }

    public function getStruct($name)
    {
        if (! isset($this->schema->structs->$name)) {
            throw new NodeIsNotExistsException("extract", "\$schema.structs.{$name}");
        }

        return $this->schema->structs->$name;
    }

    /** @return array{type: string, deep: bool, iterable: bool} */
    private function nextType(NodeTemplateItem $template, ValidateContextItem $validate): array
    {
        // $validate->resolved["type"]["type"] !== null означает,
        // что был заявлен union тип и он разрешился

        $meta = $template->getMeta($this->symbol);
        $deep = $meta->deep;
        $iterable = $meta->iterable;

        // если iterable не разрешился, то исключение
        if ($iterable === null && $validate->resolved["type"]["type"] === null) {
            throw new InternalErrorException("next", "unresolved iterable value");
        }
        // если разрешился, то проверям через конфиг
        if ($iterable === null && $validate->resolved["type"]["type"] !== null) {
            $iterable = \in_array($validate->resolved["type"]["type"], Config::type_iterable);
        }

        // когда is_item=false и разрешился union тип
        // значит это node со своим набором правил как для себя,
        // так и для дочерних (если iterable)
        // значит шаблон не подменяем, а просто указываем для NodeNext
        // какой тип обрабатывать, в целов выглядит так, как если бы у node
        // не было union типа

        // когда is_item=true и разрешился union тип
        // код в if'е ниже не обязателен, но остается для сохранении приемственности,
        // тут происходит то же, что и в nextIterable,
        // когда для item найден нужный тип, и передается шаблон из $common.{type}
        // на данный момент создание template ничего не решает,
        // но при дальнейших изменениях отсутствие этого неочевидного шага может
        // привести к потери времени в поисках ошибки

        if ($template->is_item === true && $validate->resolved["type"]["type"] !== null) {
            $_template_node = $this->getCommon($validate->resolved["type"]["type"]);
            $template = $this->make->template($template->parent, $template->key, $_template_node, $template->is_item);
        }
        $rules = $template->getRules($this->symbol);
        $type = $validate->resolved["type"]["type"] ?? $rules->type->node;

        return ["type" => $type, "deep" => $deep, "iterable" => $iterable];
    }

    public function nextAny(NodeTemplateItem $template, NodeDataItem $data, string $path): array
    {
        return [];
    }

    public function nextNull(NodeTemplateItem $template, NodeDataItem $data, string $path): array
    {
        return [];
    }

    public function nextScalar(NodeTemplateItem $template, NodeDataItem $data, string $path): array
    {
        return [];
    }

    /** @return array{}|array<mixed, array{template: NodeTemplateItem, data: NodeDataItem}> */
    public function nextArray(NodeTemplateItem $template, NodeDataItem $data, bool $deep, bool $iterable, string $path): array
    {
        $next = [];

        if ($iterable) {
            if (! \is_array($data->node)) {
                throw new IterableOrDeepTypeMismatchException("data", $path, "must be a list or an array");
            }
            $next = $this->nextIterable($template, $data, $path, "array_item_union");
        }
        if ($deep && $this->mode === "array") {
            if (! \is_array($data->node)) {
                throw new IterableOrDeepTypeMismatchException("data", $path, "must be an array");
            }
            $next = $this->nextDeep($template, $data, $path);
        }

        return $next;
    }

    /** @return array{}|array<mixed, array{template: NodeTemplateItem, data: NodeDataItem}> */
    public function nextObject(NodeTemplateItem $template, NodeDataItem $data, bool $deep, bool $iterable, string $path): array
    {
        $next = [];

        if ($iterable) {
            if (! \is_object($data->node)) {
                throw new IterableOrDeepTypeMismatchException("data", $path, "must be an object");
            }
            $next = $this->nextIterable($template, $data, $path, "object_item_union");
        }
        if ($deep) {
            if (! \is_object($data->node)) {
                throw new IterableOrDeepTypeMismatchException("data", $path, "must be an object");
            }
            $next = $this->nextDeep($template, $data, $path);
        }

        return $next;
    }

    /** @return array<mixed, array{template: NodeTemplateItem, data: NodeDataItem}> */
    private function nextIterable(NodeTemplateItem $template, NodeDataItem $data, string $path, string $item_union): array
    {
        $next = [];

        if (! \in_array($item_union, Config::type_common_item_union)) {
            throw new InternalErrorException("item union", "'array_item_union' or 'object_item_union' was expected");
        }

        $template_node = &$template->node;
        $data_node = &$data->node;
        $_template_node = null;

        $rules = $template->getRules($this->symbol);
        $is_item = true;
        if ($rules->type->item_union === true) {
            $_template_node = $this->getCommon($item_union);
        } elseif ($rules->type->link === null) {
            $common = $rules->type->item;
            $_template_node = $this->getCommon($common);
        } elseif ($rules->type->link === "item") {
            $struct = $rules->type->item;
            $_template_node = $this->getStruct($struct);
        }

        if ($_template_node === null) {
            throw new NodeIsNotExistsException("extract", $path);
        }

        $_data_node = null;
        foreach ($data_node as $key => &$v) {
            $template_item = $this->make->template($template_node, $key, $_template_node, $is_item);
            $data_item = $this->make->data($data_node, $key, $_data_node, $path);
            $next[$key] = ["template" => $template_item, "data" => $data_item];
        }

        return $next;
    }

    /** @return array<mixed, array{template: NodeTemplateItem, data: NodeDataItem}> */
    private function nextDeep(NodeTemplateItem $template, NodeDataItem $data, string $path): array
    {
        $next = [];

        $template_node = &$template->node;
        $data_node = &$data->node;

        $_data_node = null;
        $is_item = false;
        foreach ($template_node as $key => &$node) {
            if ($key !== $this->symbol) {
                $template_item = $this->make->template($template_node, $key, $template_node->$key, $is_item);
                $data_item = $this->make->data($data_node, $key, $_data_node, $path);
                $next[$key] = ["template" => $template_item, "data" => $data_item];
            }
        }

        return $next;
    }
}
