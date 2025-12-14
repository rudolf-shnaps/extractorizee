<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;
use Extractorizee\Exceptions\RuleValidatorException;

final class RuleValidatorExceptionsTest extends TestCase
{
	private Builder $builder;
	
	protected function setUp() : void
		{
			parent::setUp();

			$this->builder=(new Builder())->setSchema('{"template":{}}');
		}
	/** @covers RuleType */
	public function testTypeNodeJsonArray()
		{
			$this->expectException(RuleValidatorException::class);

			$this->builder->setMode("json")->setTemplate('{"test": ["type:array"]}')->setData('{"test": []}')->make()->result();
		}
	/** @covers RuleType */
	public function testTypeNodeArrayObject()
		{
			$this->expectException(RuleValidatorException::class);

			$this->builder->setMode("array")->setTemplate('{"test": ["type:object"]}')->setData(["test"=>new \stdClass])->make()->result();
		}
}