<?php

declare(strict_types=1);

namespace Examples\Api;

use Examples\Api\ArrayConvert;
use Extractorizee\Builder;

final class ResultData
{
    private string $mode;
    private string $symbol;
    private bool $struct_errors;
    private string $schema;
    private string $data;
    private array $rule_config;

    private ArrayConvert $convert;
    private Builder $builder;

    public function __construct(string $mode, string $symbol, bool $struct_errors, string $schema, string $data)
    {
        $this->mode = $mode;
        $this->symbol = $symbol;
        $this->struct_errors = $struct_errors;
        $this->schema = $schema;
        $this->data = $data;
        $this->rule_config = require(__DIR__."/../rules/rules_config.php");

        $this->convert = new ArrayConvert();
        $this->builder = new Builder();

        $this->make();
    }

    private function make(): void
    {
        $this->builder
            ->setMode($this->mode)
            ->setSymbol($this->symbol)
            ->setSchema($this->schema, $this->rule_config)
            ->setData($this->getData())
            ->make();
    }

    private function getData(): string|array
    {
        if ($this->mode === "array") {
            return $this->convert->toArray($this->data);
        }

        return $this->data;
    }

    public function getResult(): string
    {
        $result = $this->builder->result();

        if ($this->mode === "array") {
            return $this->convert->toString($result);
        } else {
            return \json_encode($result, \JSON_UNESCAPED_UNICODE | \JSON_PRETTY_PRINT);
        }
    }

    public function getErrors(): string
    {
        $return = "";
        $warnings = [];
        $errors = [];
        $struct_errors = [];

        foreach ($this->builder->warnings() as $warning) {
            $warnings[] = "[schema] [path={$warning["path"]}] {$warning["warning"]}";
        }
        if ($warnings) {
            $return .= "WARNINGS:\n".\implode("\n", $warnings)."\n\n";
        }

        foreach ($this->builder->errors() as $error) {
            $errors[] = "[{$error["rule"]}] [path={$error["path"]}] {$error["error"]}";
        }
        if ($errors) {
            $return .= "ERRORS:\n".\implode("\n", $errors)."\n\n";
        }

        if ($this->struct_errors) {
            foreach ($this->builder->errors("struct") as $error) {
                $struct_errors[] = "[{$error["rule"]}] [struct={$error["struct"]}] [path={$error["path"]}] {$error["error"]}";
            }
            if ($struct_errors) {
                $return .= "STRUCT ERRORS:\n".\implode("\n", $struct_errors);
            }
        }

        return $return;
    }
}
