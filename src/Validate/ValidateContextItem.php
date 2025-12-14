<?php

declare(strict_types=1);

namespace Extractorizee\Validate;

use Extractorizee\Validate\ValidateDataItem;
use Extractorizee\Rule\RuleListItem;

final class ValidateContextItem
{
    public RuleListItem $rules;
    public ValidateDataItem $data;
    public string $option;
    public array $actions;
    public array $resolved;
    private array $results;
    private array $errors;

    private bool $stop;

    public function __construct(RuleListItem $rules, ValidateDataItem $data, string $option)
    {
        $this->rules = $rules;
        $this->data = $data;
        $this->option = $option;
        $this->actions = [];
        $this->resolved = [];
        $this->results = [];
        $this->errors = [];

        $this->stop = false;

        $this->fill();
    }

    public function fill(): void
    {
        foreach ($this->rules->getAll() as $name => $rule) {
            $this->actions[$name] = [];
            $this->resolved[$name] = [];
            $this->results[$name] = [];
            $this->errors[$name] = [];
        }
    }

    public function setAction(string $rule, string $key, \Closure $fn): void
    {
        $this->actions[$rule][$key] = $fn;
    }

    public function setResolved(string $rule, string $key, mixed $value): void
    {
        $this->resolved[$rule][$key] = $value;
    }

    public function setResult(string $rule, bool $value): void
    {
        $this->results[$rule] = $value;
    }

    public function setError(string $rule, array $value): void
    {
        $this->errors[$rule][] = $value;
    }

    public function setStop(bool $value): void
    {
        $this->stop = $value;
    }

    public function isStop(): bool
    {
        return $this->stop;
    }

    public function result(): bool
    {
        foreach ($this->results as $r) {
            if ($r === false) {
                return false;
            }
        }

        return true;
    }

    public function errors(): array
    {
        $return = [];
        foreach ($this->errors as $e) {
            $return = \array_merge($return, $e);
        }

        return $return;
    }
}
