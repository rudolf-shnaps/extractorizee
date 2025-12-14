<?php

declare(strict_types=1);

namespace Extractorizee\Reserved\Quick;

final class QuickRuleCtx
{
    public mixed $node;
    private \Closure $add_error;

    public function __construct(mixed &$node, \Closure $add_error)
    {
        $this->node = &$node;
        $this->add_error = $add_error;
    }

    public function addError(string $text, int $code = 0)
    {
        ($this->add_error)($text, $code);
    }
}
