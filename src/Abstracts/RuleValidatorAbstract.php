<?php

declare(strict_types=1);

namespace Extractorizee\Abstracts;

use Extractorizee\Interfaces\RuleValidatorInterface;
use Extractorizee\Validate\ValidateDataItem;
use Extractorizee\Validate\ValidateContext;
use Extractorizee\Validate\ValidateContextItem;
use Extractorizee\Exceptions\RuleValidatorException;
use Extractorizee\Exceptions\InternalErrorException;

abstract class RuleValidatorAbstract implements RuleValidatorInterface
{
    private string $name;
    private ValidateContext $global_ctx;
    private ValidateContextItem $ctx;

    protected array $config;
    protected ValidateDataItem $data;
    protected array $actions;


    public function __construct(string $name, array $config, ValidateContext &$global_ctx, string $path)
    {
        if (! $name) {
            $this->name = "";
            $this->exception("empty rule name", 1);
        }
        $this->name = $name;
        $this->config = $config;

        $this->global_ctx = &$global_ctx;
        $this->ctx = $this->global_ctx->getItem($path);

        $this->data = &$this->ctx->data;
        $this->actions = $this->ctx->actions[$name] ?? [];
    }

    public function validate(): ValidateContextItem
    {
        if ($this->data->is_item === true && $this->ctx->option === "node") {
            throw new InternalErrorException("validate", "this node is item, but ctx.option='node', 'item' was expected");
        }

        if ($this->ctx->option === "node") {
            $this->ctx->setResult($this->name, $this->nodeValidate());
        } elseif ($this->ctx->option === "item") {
            $this->ctx->setResult($this->name, $this->itemValidate());
        } else {
            throw new InternalErrorException("validate", "validate option is incorrect, 'node' or 'item' was expected");
        }

        return $this->ctx;
    }

    protected function addError(string $error, int $code = 0): void
    {
        if ($error) {
            $this->ctx->setError($this->name, ["rule" => $this->name, "path" => $this->data->path, "error" => $error, "code" => $code]);
        }
    }

    protected function setStop(bool $value): void
    {
        $this->ctx->setStop($value);
    }

    protected function getParentResolved(string $rule): array
    {
        $parent = $this->global_ctx->getParentItem($this->data->path, $this->data->key);

        return $parent->resolved[$rule] ?? [];
    }

    protected function setResolved(string $key, mixed $value): void
    {
        $this->ctx->setResolved($this->name, $key, $value);
    }

    protected function exception(string $text, int $code = 0): void
    {
        throw new RuleValidatorException($this->name, $text, $this->data->path, $code);
    }

    abstract protected function nodeValidate(): bool;
    abstract protected function itemValidate(): bool;
}
