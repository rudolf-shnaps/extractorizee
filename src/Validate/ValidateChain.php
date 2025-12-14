<?php

declare(strict_types=1);

namespace Extractorizee\Validate;

use Extractorizee\Validate\ValidateContext;
use Extractorizee\Validate\ValidateContextItem;

final class ValidateChain
{
    private ValidateContext $ctx;
    private ValidateContextItem $result;

    public function __construct(ValidateContext &$ctx)
    {
        $this->ctx = &$ctx;
    }

    public function validate(string $path): void
    {
        $rules = $this->ctx->getItem($path)->rules->getAll();
        foreach ($rules as $rule) {
            $validator = $rule->makeValidator($this->ctx, $path);
            $this->result = $validator->validate();

            if ($this->result->isStop() === true) {
                break;
            }
        }
    }

    public function result(): ValidateContextItem
    {
        return $this->result;
    }
}
