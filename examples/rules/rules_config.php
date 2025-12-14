<?php

return [
    "check_node" => [
        "type" => "quick",
        "node" => function ($ctx) {
            if ($ctx->node >= 3) {
                return true;
            } else {
                $ctx->addError("value is less than 3");
                return false;
            }
        },
        "item" => fn ($ctx) => true
    ],
    "check_item" => [
        "type" => "quick",
        "node" => fn ($ctx) => true,
        "item" => function ($ctx) {
            if ($ctx->node >= 3) {
                return true;
            } else {
                $ctx->addError("value is less than 3");
                return false;
            }
        }
    ],
    "simple" => [
        "type" => "full",
        "factory" => \Examples\Rules\Simple\SimpleRuleFactory::class,
        "validator" => \Examples\Rules\Simple\SimpleRuleValidator::class,
    ],
    "equal" => [
        "type" => "full",
        "factory" => \Examples\Rules\Equal\EqualRuleFactory::class,
        "validator" => \Examples\Rules\Equal\EqualRuleValidator::class,
        "alias" => "equal_values",
        "values" => ["important" => 42]
    ],
];
