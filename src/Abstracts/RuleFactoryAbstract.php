<?php

declare(strict_types=1);

namespace Extractorizee\Abstracts;

use Extractorizee\Interfaces\RuleFactoryInterface;
use Extractorizee\Rule\RuleItem;
use Extractorizee\Exceptions\RuleFactoryException;

abstract class RuleFactoryAbstract implements RuleFactoryInterface
{
    protected string $register_name;
    /** @var array<string, mixed> $register_config */
    protected array $register_config;
    protected mixed $schema_config;
    protected string $path;
    private string $validator;

    /** @param array<string, mixed> $register_config */
    public function __construct(string $register_name, array $register_config = [], mixed $schema_config = null)
    {
        if (! $register_name) {
            $this->register_name = "";
            $this->exception("empty rule name", "", 1);
        }
        $this->register_name = $register_name;
        $this->register_config = $register_config;
        $this->schema_config = $schema_config;
        $this->validator = $register_config["validator"];
        $this->init();
    }

    public function make(string $data, string $path): RuleItem
    {
        // if($data === "")
        // 	{
        // 		$this->exception("empty rule", $path, 2);
        // 	}
        $config = $this->parse($data, $path);

        return new RuleItem($this->register_name, $this->validator, $config);
    }

    protected function exception(string $text, string $path, int $code = 0): void
    {
        throw new RuleFactoryException($this->register_name, $text, $path, $code);
    }

    /**
     * @param string $data
     * @return array{node: null|string, key: null|string, item: null|string}
     */
    protected function maskParse(string $data, string $path): array
    {
        $return =
            [
                "node" => null,
                "key" => null,
                "item" => null
            ];

        $data = \trim($data);
        if ($data) {
            if (! \preg_match("/(^[^<^>^\,]{1,}$)|(^[^<^>^\,]{1,}<[^<^>^\,]{1,}>$)|(^[^<^>^\,]{1,}<[^<^>^\,]{1,}\,[^<^>^\,]{1,}>$)/", $data)) {
                $this->exception("mask parse error: {$data} is not correct mask", $path, 2);
            }

            $data = \explode("<", $data);
            $data = \array_map(fn ($v) => \trim($v, "<> \n\r\t\v\0"), $data);

            if ($data[0]) {
                $return["node"] = $data[0];
            }

            if (isset($data[1]) && $data[1]) {
                $item = $data[1];
                $item = \explode(",", $item);
                $item = \array_map(fn ($v) => \trim($v), $item);

                if ($item[0]) {
                    $return["item"] = $item[0];
                }
                if (isset($item[1]) && $item[1]) {
                    $return["key"] = $item[0];
                    $return["item"] = $item[1];
                }
            }
        }

        foreach ($return as $k => $v) {
            if ($v !== null) {
                $v = \explode("|", $v);
                foreach ($v as $i => $t) {
                    $v[$i] = \trim($t);
                    if ($v[$i] === "") {
                        unset($v[$i]);
                    }
                }
                $return[$k] = \implode("|", $v);
            }
        }

        return $return;
    }

    abstract protected function init(): void;

    /**
     * @param string $data
     * @return array<string, mixed>
     */
    abstract protected function parse(string $data, string $path): array;
}
