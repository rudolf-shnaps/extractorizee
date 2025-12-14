<?php

declare(strict_types=1);

namespace Extractorizee\Rule;

use Extractorizee\Config;
use Extractorizee\Abstracts\RuleFactoryAbstract;
use Extractorizee\Abstracts\RuleValidatorAbstract;
use Extractorizee\Interfaces\RuleFactoryInterface;
use Extractorizee\Exceptions\InvalidPropertyException;
use Extractorizee\Exceptions\RuleRegisterException;

final class RuleCollection
{
    private array $list;

    public function __construct()
    {
        $this->list = [];
    }

    public function add(string $name, array $reigster_config, $schema_config, bool $reserved = false): void
    {
        if (! ($name && \preg_match("#^[A-z0-9\-]{1,}$#s", $name))) {
            throw new RuleRegisterException("name", "'{$name}' should consist only of Latin letters, numbers and '-', without spaces");
        }
        if (\in_array($name, Config::rule_reserved_list) && $reserved === false) {
            throw new RuleRegisterException("name", "'{$name}' is already used");
        }
        if (! isset($reigster_config["type"])) {
            throw new RuleRegisterException("config", "'type' does not exist in config");
        }
        if (! \in_array($reigster_config["type"], Config::rule_types)) {
            throw new RuleRegisterException("config", "'type' incorrect value");
        }

        if ($reigster_config["type"] === "full") {
            foreach (Config::rule_required_fileds["full"] as $field) {
                if (! isset($reigster_config[$field])) {
                    throw new RuleRegisterException("config", "'{$field}' does not exist in config");
                }
            }
            if (! \in_array(RuleFactoryAbstract::class, \class_parents($reigster_config["factory"]))) {
                throw new RuleRegisterException("factory", "{$reigster_config["factory"]} is not extends ".RuleFactoryAbstract::class);
            }
            if (! \in_array(RuleValidatorAbstract::class, \class_parents($reigster_config["validator"]))) {
                throw new RuleRegisterException("validator", "{$reigster_config["validator"]} is not extends ".RuleValidatorAbstract::class);
            }
        }
        if ($reigster_config["type"] === "quick") {
            foreach (Config::rule_required_fileds["quick"] as $field) {
                if (! isset($reigster_config[$field])) {
                    throw new RuleRegisterException("config", "'{$field}' does not exist in config");
                }
                if (! ($reigster_config[$field] instanceof \Closure)) {
                    throw new RuleRegisterException("config", "'{$field}' is not a Closure");
                }
            }
            $reigster_config["factory"] = Config::rule_quick_config["factory"];
            $reigster_config["validator"] = Config::rule_quick_config["validator"];
        }

        $factory = $reigster_config["factory"];
        $this->list[$name] = new $factory($name, $reigster_config, $schema_config);
    }

    public function factory(string $name): RuleFactoryInterface
    {
        if (! \array_key_exists($name, $this->list)) {
            throw new InvalidPropertyException("rule collection", $name);
        }

        return $this->list[$name];
    }
}
