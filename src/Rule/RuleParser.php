<?php

declare(strict_types=1);

namespace Extractorizee\Rule;

final class RuleParser
{
    private array $rules;
    private array $names;
    private array $map;

    public function __construct(array $rules)
    {
        $this->rules = $rules;
        $this->names = [];
        $this->map = [];

        $this->parse();
    }

    private function parse(): void
    {
        foreach ($this->rules as $rule) {
            if (\gettype($rule) === "string" && $rule) {
                $rule = \explode(":", $rule);
                $rule = \array_map(fn ($v) => \trim($v), $rule);
                $this->names[] = $rule[0];

                $data = "";
                if (isset($rule[1])) {
                    $data = \array_slice($rule, 1);
                    $data = \implode(":", $data);
                }

                $this->map[$rule[0]] = $data;
            }
        }
    }

    public function names(): array
    {
        return $this->names;
    }

    public function map(): array
    {
        return $this->map;
    }
}
