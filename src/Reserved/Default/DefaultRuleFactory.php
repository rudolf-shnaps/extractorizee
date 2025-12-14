<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Default;

use Extractorizee\Abstracts\RuleFactoryAbstract;

final class DefaultRuleFactory extends RuleFactoryAbstract
{
    private array $values = [];

    protected function init(): void
    {
        if ($this->schema_config && \gettype($this->schema_config) === "object") {
            $values = \array_keys((array)$this->schema_config);

            foreach ($values as $v) {
                $this->values[] = $v;
            }
        }
    }

    protected function parse(string $data, string $path): array
    {
        $config = [];

        $config["value"] = ($data === "") ? null : $data;

        if ($config["value"] === null) {
            $this->exception("value must not be empty", $path, 400);
        }
        if (! $this->isValueExists($config["value"])) {
            $this->exception("unsupported value '{$config["value"]}'", $path, 401);
        }

        return $config;
    }

    private function isValueExists(string $value): bool
    {
        if (! \in_array($value, $this->values)) {
            return false;
        }

        return true;
    }
}
