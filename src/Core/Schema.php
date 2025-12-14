<?php

declare(strict_types=1);

namespace Extractorizee\Core;

use Extractorizee\Config;
use Extractorizee\Rule\RuleCollection;
use Extractorizee\Rule\RuleListItem;
use Extractorizee\Node\NodeRules;
use Extractorizee\Node\NodeItem;
use Extractorizee\Node\NodeMetaItem;
use Extractorizee\Exceptions\NodeIsNotExistsException;
use Extractorizee\Exceptions\IterableOrDeepTypeMismatchException;

final class Schema
{
    private object $schema;
    private RuleCollection $rules_collection;

    private string $symbol;
    private string $mode;

    private array $warnings;

    public function __construct(object $schema, array|object|null $template = null, array $rule_configs, string $symbol, string $mode)
    {
        $this->symbol = $symbol;
        $this->mode = $mode;

        $this->warnings = [];

        $this->schema = $schema;
        if ($template !== null) {
            $this->schema->template = $template;
        }

        if (! isset($this->schema->template) && ! \in_array(\gettype($this->schema->template), ["array", "object"])) {
            throw new NodeIsNotExistsException("schema", "\$template");
        }

        $this->rules_collection = new RuleCollection();
        $this->addRules(Config::rule_reserved_configs(), true);
        $this->addRules($rule_configs, false);
    }

    private function addRules(array $register, bool $reserved): void
    {
        foreach ($register as $name => $register_config) {
            $schema_config = null;
            $alias = (isset($register_config["alias"]) && \gettype($register_config["alias"]) === "string" && $register_config["alias"]) ? $register_config["alias"] : $name;
            if (\property_exists($this->schema, $name)) {
                $schema_config = $this->schema->$name;
            }
            if (\property_exists($this->schema, $alias) && $schema_config === null) {
                $schema_config = $this->schema->$alias;
            }

            $this->rules_collection->add($name, $register_config, $schema_config, $reserved);
        }
    }

    private function deepCondition(NodeItem $template, RuleListItem $rules): bool
    {
        $template_node = &$template->node;

        $condition["json"] = ($rules->type->node === "object" && \gettype($template_node) === "object");
        $condition["array"] = ($rules->type->node === "array" && \gettype($template_node) === "object");
        $condition["set_common"] = false;

        return $condition[$this->mode];
    }

    private function nodeNext(mixed &$parent, int|string|null $key, $null = false): NodeItem
    {
        $_parent = &$parent;
        if ($null === true) {
            $parent->$key = null;
        }
        $_node = &$_parent->$key;
        $next = new NodeItem($_parent, $key, $_node);
        return $next;
    }

    private function nodeRecursive(NodeItem $template, NodeItem $map, $path): void
    {
        $template_node = &$template->node;
        $map_node = &$map->node;

        if (! \in_array(\gettype($template_node), Config::schema_node_type_allow)) {
            throw new IterableOrDeepTypeMismatchException("schema", $path, "must be array or object");
        }

        $rules = (new NodeRules($template, $this->rules_collection, $path, $this->symbol, $this->mode))->getRules();

        $map_node = new \stdClass();

        $map_node->{$this->symbol} = new \stdClass();
        $map_node->{$this->symbol}->rules = $rules;

        $map_node->{$this->symbol}->meta = new NodeMetaItem();
        $map_node->{$this->symbol}->meta->deep = false;
        $map_node->{$this->symbol}->meta->iterable = false;

        // идти в глубь можно только если это чистый object или array,
        // объединенные типы и отсутствие item будут всприниматься как
        // скопировать весь узел, если пройдет валидацию
        $items = [];
        if (\gettype($template_node) === "object") {
            foreach ($template_node as $key => $item) {
                if ($key !== $this->symbol) {
                    $items[] = $key;
                }
            }

            if (\count($items) > 0) {
                if ($rules->type->node_union === true) {
                    throw new IterableOrDeepTypeMismatchException("schema", $path, "it is not possible to go deep - union type was founded");
                }
                if ($rules->type->item !== null) {
                    throw new IterableOrDeepTypeMismatchException("schema", $path, "it is not possible to go deep - items for this node was declared");
                }
            }
        }

        // тут точно решаем на счет deep
        if (\count($items) > 0 && $this->deepCondition($template, $rules)) {
            foreach ($items as $key) {
                $template_item = $this->nodeNext($template_node, $key);
                $map_item = $this->nodeNext($map_node, $key, true);
                $this->nodeRecursive($template_item, $map_item, "{$path}.{$key}");
            }
            $map_node->{$this->symbol}->meta->deep = true;
        }

        // тут решаем iterable
        if ($rules->type->item) {
            $map_node->{$this->symbol}->meta->iterable = true;
        }
        // если node является iterable и в node найден union тип, значит заранее не известно (например str|list<str>)
        // заполняем null
        if ($rules->type->item && $rules->type->node_union === true) {
            $map_node->{$this->symbol}->meta->iterable = null;
        }
        // если node не deep и не iterable, и тип node это array или object,
        // и есть еще правила, которые сдержат key и item, то добавляем warning,
        // т.к. node не будет итерироваться, а вдругих правилх подразумевается, что будет работа с внутренними элементами
        // проверяем именно свойство node, а не _node, в node сохраняется реальный тип
        if ($map_node->{$this->symbol}->meta->deep === false && $map_node->{$this->symbol}->meta->iterable === false && \in_array($rules->type->node, Config::schema_warning_iterable_types)) {
            $rule_names = \array_keys($rules->getAll());
            if (\count(\array_diff($rule_names, Config::schema_warning_iterable_exclude_rules)) > 0) {
                $this->warnings[] = ["path" => $path, "warning" => "node<key, item>, 'type' rule does not contain 'key' or 'item' - this node will not be iterated, check other rules for this node, they may contain 'key' or 'item'", "code" => 1];
            }
        }
    }

    private function addDefaults(\stdClass &$map): void
    {
        if (isset($this->schema->defaults)) {
            foreach ($this->schema->defaults as $name => $value) {
                $map->defaults->{$name} = $value;
            }
        }
    }

    private function addCommon(\stdClass &$map): void
    {
        $_mode = $this->mode;
        $this->mode = "set_common";
        if (\count(Config::type_common()) > 0) {
            foreach (Config::type_common() as $name) {
                $map->common->$name = null;

                $template_parent = null;
                $template_node = ["type:{$name}"];

                $map_parent = &$map->common;
                $map_node = &$map->common->$name;

                $template_item = new NodeItem($template_parent, $name, $template_node);
                $map_item = new NodeItem($map_parent, $name, $map_node);

                $this->nodeRecursive($template_item, $map_item, "\$common.{$name}");
            }
        }
        $this->mode = $_mode;
    }

    private function addStructs(\stdClass &$map): void
    {
        if (isset($this->schema->structs)) {
            foreach ($this->schema->structs as $name => $struct) {
                $map->structs->$name = null;

                $template_parent = &$this->schema->structs;
                $template_node = &$this->schema->structs->$name;

                $map_parent = &$map->structs;
                $map_node = &$map->structs->$name;

                $template_item = new NodeItem($template_parent, $name, $template_node);
                $map_item = new NodeItem($map_parent, $name, $map_node);

                $this->nodeRecursive($template_item, $map_item, "\$structs.{$name}");
            }
        }
    }

    public function result(): \stdClass
    {
        $map = new \stdClass();
        $map->defaults = new \stdClass();
        $map->common = new \stdClass();
        $map->structs = new \stdClass();
        $map->template = null;

        $template_parent = &$this->schema;
        $template_key = "template";
        $template_node = $this->schema->template;

        $map_parent = &$map;
        $map_key = "template";
        $map_node = &$map->template;

        $template_item = new NodeItem($template_parent, $template_key, $template_node);
        $map_item = new NodeItem($map_parent, $map_key, $map_node);

        $this->addDefaults($map);
        $this->addCommon($map);
        $this->addStructs($map);
        $this->nodeRecursive($template_item, $map_item, "\$template");

        return $map;
    }

    public function warnings(bool $codes = false): array
    {
        $warnings = [];

        if ($codes) {
            foreach ($this->warnings as $warning) {
                $warnings[] = $warning["code"];
            }
        } else {
            $warnings = $this->warnings;
        }

        return $warnings;
    }
}
