<?php

declare(strict_types=1);

namespace Extractorizee\Rule;

use Extractorizee\Interfaces\RuleValidatorInterface;
use Extractorizee\Validate\ValidateContext;
use Extractorizee\Exceptions\InvalidPropertyException;

final class RuleItem
{
    private string $name;
    private string $validator;
    private array $config;

    public function __construct(string $name, string $validator, array $config)
    {
        $this->name = $name;
        $this->validator = $validator;
        $this->config = $config;
    }

    public function makeValidator(ValidateContext &$ctx, string $path): RuleValidatorInterface
    {
        $validator = $this->validator;
        return new $validator($this->name, $this->config, $ctx, $path);
    }

    public function __get(string $key): mixed
    {
        if (! \array_key_exists($key, $this->config)) {
            throw new InvalidPropertyException("rule", $key);
        }
        return $this->config[$key];
    }
}
