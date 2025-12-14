<?php

declare(strict_types=1);

namespace Examples\Rules\Simple;

use Extractorizee\Abstracts\RuleFactoryAbstract;

final class SimpleRuleFactory extends RuleFactoryAbstract
{
    protected function init(): void
    {

    }

    protected function parse(string $data, string $path): array
    {
        $config = [];
        $config["value"] = $data;

        return $config;
    }
}
