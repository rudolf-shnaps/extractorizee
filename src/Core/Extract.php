<?php

declare(strict_types=1);

namespace Extractorizee\Core;

use Extractorizee\Node\NodeTemplateItem;
use Extractorizee\Node\NodeDataItem;
use Extractorizee\Node\NodeMapItem;
use Extractorizee\Node\NodeNext;
use Extractorizee\Validate\ValidateChain;
use Extractorizee\Validate\ValidateDataItem;
use Extractorizee\Validate\ValidateContext;
use Extractorizee\Validate\ValidateContextItem;
use Extractorizee\Exceptions\RecursionException;
use Extractorizee\Exceptions\InternalErrorException;
use Extractorizee\Exceptions\InvalidPropertyException;

final class Extract
{
    private object $schema;
    private array|object $data;

    private string $symbol;
    private string $mode;

    private NodeNext $next;
    private array $visits;

    private array $main_errors;
    private array $struct_errors;

    public function __construct(object $schema, array|object $data, string $symbol, string $mode)
    {
        $this->schema = $schema;
        $this->data = $data;
        $this->symbol = $symbol;
        $this->mode = $mode;
        $this->visits = [];
        $this->main_errors = [];
        $this->struct_errors = [];
        $this->next = new NodeNext($schema, $symbol, $mode);
    }

    private function makeValidateContextItem(NodeTemplateItem $template, NodeDataItem $data, string $path): ValidateContextItem
    {
        $validate_data = new ValidateDataItem(
            $data->node,
            $data->key,
            $template->is_item,
            $data->type,
            $data->exists,
            $data->empty,
            $data->length,
            $path,
            $this->mode
        );

        $resolve_struct = function (array $structs) use ($data, $path): null|NodeMapItem {
            return $this->nodeResolveStruct($structs, $data, $path);
        };

        $resolve_default = function (string $value): mixed {
            return $this->nodeResolveDefault($value);
        };

        $from = "node";
        $option = "node";
        if ($template->is_item === true) {
            $from = "parent";
            $option = "item";
        }

        $rules = $template->getRules($this->symbol, $from);

        $ctx_item = new ValidateContextItem($rules, $validate_data, $option);

        $ctx_item->setAction("type", "resolve_struct", $resolve_struct);
        $ctx_item->setResolved("type", "type", null);
        $ctx_item->setResolved("type", "is_list", false);
        $ctx_item->setResolved("type", "struct", null);

        $ctx_item->setAction("default", "resolve_default", $resolve_default);
        $ctx_item->setResolved("default", "resolved", false);
        $ctx_item->setResolved("default", "value", null);

        return $ctx_item;
    }

    private function nodeValidate(NodeTemplateItem $template, NodeDataItem $data, ValidateContext $ctx, string $path): ValidateContextItem
    {
        $ctx->setItem($path, $this->makeValidateContextItem($template, $data, $path));
        $chain = new ValidateChain($ctx);
        $chain->validate($path);

        return $chain->result();
    }

    private function nodeResolveStruct(array $structs, NodeDataItem $data, string $path): null|NodeMapItem
    {
        // Проверка структур в отдельном контексте, таким образом
        // структура воспринимается единым целым, как тип.
        // Ошибки складываются в $this->struct_errors, и в дальнейшем
        // могут выводится для понимания почему структура не прошла проверку
        foreach ($structs as $struct) {
            $r_template_parent = null;
            $r_template_key = null;
            $r_template_node = $this->next->getStruct($struct);

            if ($r_template_node) {
                $r_errors = [];

                $r_map_parent = null;
                $r_map_key = null;
                $r_map_node = null;

                $is_item = false;
                $r_template_item = $this->next->make->template($r_template_parent, $r_template_key, $r_template_node, $is_item);
                $r_map_item = $this->next->make->map($r_map_parent, $r_map_key, $r_map_node);

                $ctx = new ValidateContext();
                $this->nodeRecursive($r_template_item, $data, $r_map_item, $ctx, $r_errors, $path);

                foreach ($r_errors as $error) {
                    $error["struct"] = $struct;
                    $this->struct_errors[] = $error;
                }

                if (\count($r_errors) === 0) {
                    return $r_map_item;
                }
            }
        }

        return null;
    }

    private function nodeResolveDefault(string $value): mixed
    {
        return $this->schema->defaults->{$value};
    }

    private function nodeRecursive(NodeTemplateItem $template, NodeDataItem $data, NodeMapItem $map, ValidateContext $ctx, array &$errors, string $path): int
    {
        $this->nodeRercursiveLoop($path);

        $map_parent = &$map->parent;
        $map_key = $map->key;
        $map_node = &$map->node;

        $validate = $this->nodeValidate($template, $data, $ctx, $path);
        $errors = \array_merge($errors, $validate->errors());
        $next = $validate->result();

        // Если разрешилось дефолтное значение, то копируем в map
        // и выходим из этой ветки рекурсии
        // Т.к. если node не существует, то всегда $next=false,
        // значит добавление дефолтного значения не должно
        // зависеть от $next
        if ($validate->resolved["default"]["resolved"] === true) {
            $map_node = $this->nodeCopy($validate->resolved["default"]["value"]);
            return 0;
        }
        // Если разрешилась структура, то копируем в map
        // и выходим из этой ветки рекурсии
        $struct = $validate->resolved["type"]["struct"];
        if ($next && $struct !== null) {
            $map_node = $this->nodeCopy($struct->node);
            return 0;
        }
        // если валидация текущего узла прошла, то продолжаем,
        // если нет, то удаляем текущий узел из map
        if ($next) {
            $this->nodeNext($template, $data, $map, $ctx, $errors, $path);
        } else {
            if ($map_parent !== null && $map_key !== null) {
                if (\gettype($map_parent) === "array") {
                    unset($map_parent[$map_key]);
                }
                if (\gettype($map_parent) === "object") {
                    unset($map_parent->$map_key);
                }
            }
        }

        return 0;
    }

    private function nodeNext(NodeTemplateItem $template, NodeDataItem $data, NodeMapItem $map, ValidateContext $ctx, array &$errors, string $path): void
    {
        $data_node = &$data->node;
        $map_node = &$map->node;
        $validate = $ctx->getItem($path);

        ["add" => $add, "items" => $items] = $this->next->result($template, $data, $path, $validate);

        if (\count($items) === 0) {
            $map_node = $this->nodeCopy($data_node);
        }
        if (\count($items) > 0) {
            if ($add === "array") {
                $map_node = [];
            }
            if ($add === "object") {
                $map_node = new \stdClass();
            }
            foreach ($items as $key => $item) {
                $args = [];
                $args["ctx"] = $ctx;
                $args["template"] = $item["template"];
                $args["data"] = $item["data"];

                if ($add === "array") {
                    // когда is_list=true
                    // из-за ошибок при валидации key во входных данных (Data)
                    // и в выходных (Map) может быть разным, потому что, например,
                    // один из item'ов в Data (key=3) не прошел валидацию, ему порядковый
                    // ключ в Map не присвоен, значит следующий item в Data будет с key=4, а присвоиться
                    // ему в Map key=3
                    $map_key = $key;
                    if ($validate->resolved["type"]["is_list"]) {
                        $map_key = \count($map_node);
                    }
                    $map_node[$map_key] = null;
                    $args["map"] = $this->next->make->map($map_node, $map_key, $map_node[$map_key]);
                    $args["errors"] = &$errors;
                    $args["path"] = "{$path}.{$key}";
                }
                if ($add === "object") {
                    $map_node->$key = null;
                    $args["map"] = $this->next->make->map($map_node, $key, $map_node->$key);
                    $args["errors"] = &$errors;
                    $args["path"] = "{$path}.{$key}";
                }

                if (isset($args["map"], $args["errors"], $args["path"])) {
                    $this->nodeRecursive(...$args);
                } else {
                    throw new InternalErrorException("extract next", "map, errors, path was expected");
                }
            }
        }
    }

    private function nodeCopy(&$data)
    {
        // даже если mode=array, то через default могут передаваться объекты,
        // т.к. они хранятся в schema, а это всегда json,
        // то возвращаем то, что соответствет mode
        if (\gettype($data) === "object") {
            $associative = $this->mode === "array" ? true : false;
            $return = \json_encode($data, \JSON_UNESCAPED_UNICODE);
            $return = \json_decode(json: $return, associative: $associative, flags: \JSON_UNESCAPED_UNICODE);
            return $return;
        }

        return $data;
    }

    private function nodeRercursiveLoop(string $path): void
    {
        // в отличии от ValidateContext, visits должен быть
        // общий для всех запусков nodeRecursive,
        // nodeRecursive стартуется в result() и в nodeResolveStruct(),
        // поэтому общий visits гарантирует отслеживания проходок по путям,
        // даже если рекурсия зациклиться сразу через две функции,
        // result() и nodeResolveStruct()
        if (! isset($this->visits[$path])) {
            $this->visits[$path] = 0;
        }
        $this->visits[$path]++;
        if ($this->visits[$path] > 10) {
            throw new RecursionException($path);
        }
    }

    public function result()
    {
        $template_parent = null;
        $template_key = "$";
        $template_node = &$this->schema->template;

        $data_parent = null;
        $data_key = "$";
        $data_node = &$this->data;

        $map_parent = null;
        $map_key = null;
        $map_node = null;

        $ctx = new ValidateContext();

        $errors = [];
        $path = "$";

        $is_item = false;
        $template_item = $this->next->make->template($template_parent, $template_key, $template_node, $is_item);
        $data_item = $this->next->make->data($data_parent, $data_key, $data_node, $path);
        $map_item = $this->next->make->map($map_parent, $map_key, $map_node);

        $this->nodeRecursive($template_item, $data_item, $map_item, $ctx, $errors, $path);
        $result = &$map_item->node;

        $this->main_errors = $errors;

        return $result;
    }

    public function errors(string $values = "main", bool $codes = false): array
    {
        $errors = [];

        if ($values === "main") {
            $list = "main_errors";
        } elseif ($values === "struct") {
            $list = "struct_errors";
        } else {
            throw new InvalidPropertyException("errors list", $values);
        }

        if ($codes) {
            foreach ($this->{$list} as $error) {
                $errors[] = $error["code"];
            }
        } else {
            $errors = $this->{$list};
        }

        return $errors;
    }
}
