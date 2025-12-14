<?php

declare(strict_types=1);

namespace Extractorizee;

final class Config
{
    public const mode_list = ["json", "array"];

    public const schema_node_type_allow = ["array", "object"];

    public const type_common_item_union = ["array_item_union", "object_item_union"];
    public const type_common_any = ["any"];
    public const type_common_null = ["NULL"];
    public const type_common_scalar = ["boolean", "integer", "double", "string", "numeric"];
    public const type_common_array = ["array"];
    public const type_common_object = ["object"];
    public const type_alias =
        [
            "null" => "NULL",
            "bool" => "boolean",
            "int" => "integer",
            "float" => "double",
            "str" => "string",
            "num" => "numeric",
            "list" => "array",
            "arr" => "array",
            "obj" => "object"
        ];
    public const type_iterable = ["object", "obj", "array", "arr", "list"];
    public const type_keys_type_allow = ["any", "integer", "string", "numeric"];

    public const required_values = ["true", "false"];
    public static function empty_values()
    {
        return \array_merge(
            ["#"],
            self::type_common_any,
            self::type_common_null,
            self::type_common_scalar,
            self::type_common_array,
            self::type_common_object,
            \array_keys(self::type_alias)
        );
    }

    public const rule_reserved_list = ["type", "required", "non-empty", "default", "pattern", "quick", "length"];
    public const rule_reserved_order = ["default", "required", "type", "non-empty", "length", "pattern"];
    public const rule_reserved_default =
        [
            "type" => ["mode" => true, "value" =>
                [
                    "json" => "type:object",
                    "array" => "type:array",
                ]],
            "required" => ["mode" => false, "value" => "required:true"],
        ];
    public const rule_types = ["full", "quick"];
    public const rule_required_fileds =
        [
            "full" => ["factory", "validator"],
            "quick" => ["node", "item"],
        ];

    public const rule_quick_config =
        [
            "factory" => \Extractorizee\Reserved\Quick\QuickRuleFactory::class,
            "validator" => \Extractorizee\Reserved\Quick\QuickRuleValidator::class,
        ];

    public const schema_warning_iterable_types = ["array", "object"];
    public const schema_warning_iterable_exclude_rules = ["required", "default", "type"];

    public static function type_common(): array
    {
        return \array_merge(
            self::type_common_item_union,
            self::type_common_any,
            self::type_common_null,
            self::type_common_scalar,
            self::type_common_array,
            self::type_common_object
        );
    }

    public static function rule_reserved_configs()
    {
        return
            [
                "type" =>
                    [
                        "type" => "full",
                        "factory" => \Extractorizee\Reserved\Type\TypeRuleFactory::class,
                        "validator" => \Extractorizee\Reserved\Type\TypeRuleValidator::class,
                        "alias" => "structs",
                    ],
                "required" =>
                    [
                        "type" => "full",
                        "factory" => \Extractorizee\Reserved\Required\RequiredRuleFactory::class,
                        "validator" => \Extractorizee\Reserved\Required\RequiredRuleValidator::class,
                    ],
                "non-empty" =>
                    [
                        "type" => "full",
                        "factory" => \Extractorizee\Reserved\NonEmpty\NonEmptyRuleFactory::class,
                        "validator" => \Extractorizee\Reserved\NonEmpty\NonEmptyRuleValidator::class,
                    ],
                "length" =>
                    [
                        "type" => "full",
                        "factory" => \Extractorizee\Reserved\Length\LengthRuleFactory::class,
                        "validator" => \Extractorizee\Reserved\Length\LengthRuleValidator::class,
                    ],
                "default" =>
                    [
                        "type" => "full",
                        "factory" => \Extractorizee\Reserved\Default\DefaultRuleFactory::class,
                        "validator" => \Extractorizee\Reserved\Default\DefaultRuleValidator::class,
                        "alias" => "defaults",
                    ],
                "pattern" =>
                    [
                        "type" => "full",
                        "factory" => \Extractorizee\Reserved\Pattern\PatternRuleFactory::class,
                        "validator" => \Extractorizee\Reserved\Pattern\PatternRuleValidator::class,
                        "alias" => "patterns",
                    ],
            ];
    }
}
