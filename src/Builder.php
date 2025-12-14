<?php

declare(strict_types=1);

namespace Extractorizee;

use Extractorizee\Config;
use Extractorizee\Core\Schema;
use Extractorizee\Core\Extract;
use Extractorizee\Exceptions\BuilderErrorException;

class Builder
{
    private object|null $input_schema;
    private array|object|null $data;
    private array $rule_config;
    private object|null $template;

    private Schema|null $schema;
    private Extract|null $extract;

    private mixed $result;

    private $symbol;
    private $mode;

    public function __construct(string $symbol = "_", string $mode = "json")
    {
        $this->input_schema = null;
        $this->rule_config = [];
        $this->data = null;
        $this->template = null;

        $this->symbol = $symbol;
        $this->mode = $mode;

        $this->schema = null;
        $this->extract = null;
    }

    public function setSymbol(string $symbol): self
    {
        if (! $symbol) {
            throw new BuilderErrorException("symbol", "is empty");
        }
        $this->symbol = $symbol;

        return $this;
    }

    public function setMode(string $mode): self
    {
        if (! \in_array($mode, Config::mode_list)) {
            throw new BuilderErrorException("mode", "'{$mode}' is not supported");
        }
        $this->mode = $mode;

        return $this;
    }

    public function setSchema(string $schema, array $rule_config = []): self
    {
        $set_schema = null;
        if ($schema) {
            $set_schema = $this->getFromJson($schema);
        }

        if ($set_schema === null) {
            throw new BuilderErrorException("builder raw schema", "input schema is empty");
        }

        $this->input_schema = $set_schema;
        $this->rule_config = $rule_config;

        return $this;
    }

    public function setData(array|string $data): self
    {
        $set_data = null;
        if ($data && \gettype($data) === "string") {
            $associative = $this->mode === "array" ? true : false;
            $set_data = $this->getFromJson($data, $associative);
        }
        if (\gettype($data) === "array" && $this->mode === "array") {
            $set_data = $data;
        }

        if ($set_data === null) {
            throw new BuilderErrorException("builder data", "data is empty, or mode={$this->mode} and data type=".\gettype($data)." are not compatible");
        }

        $this->data = $set_data;

        return $this;
    }

    public function setTemplate(string|null $template): self
    {
        if ($template !== null) {
            $template = $this->getFromJson($template);
        }
        $this->template = $template;

        return $this;
    }

    public function make(): self
    {
        if ($this->input_schema === null || $this->data === null) {
            throw new BuilderErrorException("builder make", "input schema or input data are empty");
        }

        $this->schema = new Schema($this->input_schema, $this->template, $this->rule_config, $this->symbol, $this->mode);
        $this->extract = new Extract($this->schema->result(), $this->data, $this->symbol, $this->mode);
        // сразу фиксируем результат, чтобы повторное обращение к result()
        // не приводило к повторным расчетам
        $this->result = $this->extract->result();

        return $this;
    }

    public function result()
    {
        if ($this->extract === null) {
            throw new BuilderErrorException("result", "result does not exist, do make()");
        }

        return $this->result;
    }

    public function errors(string $values = "main", bool $codes = false): array
    {
        if ($this->extract === null) {
            throw new BuilderErrorException("errors", "errors do not exist, do make()");
        }

        return $this->extract->errors($values, $codes);
    }

    public function warnings(bool $codes = false): array
    {
        if ($this->schema === null) {
            throw new BuilderErrorException("warnings", "warnings do not exist, do make()");
        }

        return $this->schema->warnings($codes);
    }

    private function getFromJson(string $json, bool $associative = false): object|array
    {
        $return = \json_decode(json: $json, associative: $associative, flags: \JSON_UNESCAPED_UNICODE);
        if (\json_last_error() !== \JSON_ERROR_NONE) {
            throw new BuilderErrorException("json", "decode error: ".\json_last_error_msg());
        }

        return $return;
    }
}
