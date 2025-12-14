<?php

declare(strict_types=1);

namespace Examples\Rules\Equal;

use Extractorizee\Abstracts\RuleFactoryAbstract;

final class EqualRuleFactory extends RuleFactoryAbstract
{
    private array $values = [];

    protected function init(): void
    {
        if (isset($this->register_config["values"])) {
            foreach ($this->register_config["values"] as $k => $v) {
                $this->values[$k] = $v;
            }
        }
        if ($this->schema_config && \gettype($this->schema_config) === "object") {
            $keys = \array_keys((array)$this->schema_config);

            foreach ($keys as $k) {
                $this->values[$k] = $this->schema_config->{$k};
            }
        }
    }

    protected function parse(string $data, string $path): array
    {
        $config =
            [
                "node" => null,
                "key" => null,
                "item" => null
            ];

        ["node" => $node, "key" => $key, "item" => $item] = $this->maskParse($data, $path);

        if ($node === null || $node === "#") {
            $config["node"] = "#";
        } else {
            $config["node"] = $this->values[$node];
        }

        if ($key === null || $key === "#") {
            $config["key"] = "#";
        } else {
            $config["key"] = $this->values[$key];
        }

        if ($item === null || $item === "#") {
            $config["item"] = "#";
        } else {
            $config["item"] = $this->values[$item];
        }

        return $config;
    }
}
