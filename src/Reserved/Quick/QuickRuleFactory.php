<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Quick;

use Extractorizee\Abstracts\RuleFactoryAbstract;

final class QuickRuleFactory extends RuleFactoryAbstract
{
    protected function init(): void
    {

    }

    protected function parse(string $data, string $path): array
    {
        $config = [];
        $config["node"] = $this->register_config["node"];
        $config["item"] = $this->register_config["item"];

        return $config;
    }
}
