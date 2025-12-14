<?php

declare(strict_types=1);

namespace Extractorizee\Node;

use Extractorizee\Config;
use Extractorizee\Rule\RuleCollection;
use Extractorizee\Rule\RuleParser;
use Extractorizee\Rule\RuleListItem;
use Extractorizee\Node\NodeItem;
use Extractorizee\Exceptions\InternalErrorException;

final class NodeRules
{
    private NodeItem $template;
    private RuleCollection $collection;
    private string $path;
    private string $symbol;
    private string $mode;

    private array $raw_rules;
    private RuleListItem $rules;

    public function __construct(NodeItem $template, RuleCollection $collection, string $path, string $symbol, string $mode)
    {
        $this->template = $template;
        $this->collection = $collection;
        $this->path = $path;
        $this->symbol = $symbol;
        $this->mode = $mode;

        $this->raw_rules = [];
        $this->rules = new RuleListItem();

        $this->setRaw();
        $this->addReserved();
        $this->makeRules();
        $this->checks();
    }

    private function setRaw()
    {
        $node = &$this->template->node;
        if (\gettype($node) === "array" && \count($node) > 0) {
            $this->raw_rules = $node;
        }
        if (\gettype($node) === "object" && isset($node->{$this->symbol})) {
            $this->raw_rules = $node->{$this->symbol};
        }
    }

    private function getNames()
    {
        return (new RuleParser($this->raw_rules))->names();
    }

    private function addReserved()
    {
        $rule_names = $this->getNames();
        foreach (Config::rule_reserved_default as $name => $data) {
            // @phpstan-ignore-next-line ниже проверка правильного заполнения конфига
            if (! isset($data["value"])) {
                throw new InternalErrorException("config", "default values do not exist in config");
            }
            if ($data["mode"] && \gettype($data["value"]) === "array") {
                foreach ($data["value"] as $mode => $value) {
                    if ($this->mode === $mode && ! \in_array($name, $rule_names)) {
                        $this->raw_rules[] = $value;
                    }
                }
            } else {
                if (! \in_array($name, $rule_names)) {
                    $this->raw_rules[] = $data["value"];
                }
            }
        }
    }

    private function orderRules(array $rules): array
    {
        $return = [];

        $current = \array_keys($rules);
        foreach (Config::rule_reserved_order as $r) {
            if (\in_array($r, $current)) {
                $return[] = $r;
            }
        }
        $return = \array_merge($return, \array_diff($current, $return));

        return $return;
    }

    private function makeRules()
    {
        $rules = (new RuleParser($this->raw_rules))->map();
        $ordered = $this->orderRules($rules);

        foreach ($ordered as $name) {
            $data = $rules[$name];
            $this->rules->setRule($name, $this->collection->factory($name)->make($data, $this->path));
        }
    }

    private function checks()
    {
        $rule_names = $this->getNames();
        if ($this->mode === "set_common" && ! \in_array("type", $rule_names)) {
            throw new InternalErrorException("{$this->path}", "mode={$this->mode}, wrong default types");
        }
        if (\count($this->rules->getAll()) === 0) {
            throw new InternalErrorException("{$this->path}", "empty rule list");
        }
    }

    public function getRules()
    {
        return $this->rules;
    }
}
