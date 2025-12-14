<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Required;

use Extractorizee\Config;
use Extractorizee\Abstracts\RuleFactoryAbstract;

final class RequiredRuleFactory extends RuleFactoryAbstract
{
    protected function init(): void
    {

    }

    protected function parse(string $data, string $path): array
    {
        $config = [];
        $data = \explode(":", $data);

        $config["node"] = ($data[0] === "") ? null : $data[0];

        if ($config["node"] === null) {
            $this->exception("value must not be empty", $path, 200);
        }
        if (! $this->isValueExists($data[0])) {
            $this->exception("unsupported value '{$data[0]}'", $path, 201);
        }

        return $config;
    }

    private function isValueExists(string $value): bool
    {
        if (! \in_array($value, Config::required_values)) {
            return false;
        }

        return true;
    }
}
