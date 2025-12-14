<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;
use Extractorizee\Exceptions\RuleFactoryException;

final class RuleFactoryExceptionsTest extends TestCase
{
	private Builder $builder;
	
	protected function setUp() : void
		{
			parent::setUp();

			$this->builder=(new Builder())->setSchema('{"template":{}}');
		}
	
	/** @covers RuleType */
	public function testTypeNodeEmpty()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:<any, any>"]}')->setData('{}')->make();
		}
	/** @covers RuleType */
	public function testTypeKeyTypeAllow()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:object<list, any>"]}')->setData('{}')->make();
		}
	/** @covers RuleType */
	public function testTypeNodeRegularErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:qwe"]}')->setData('{}')->make();
		}
	/** @covers RuleType */
	public function testTypeNodeUnionErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:null|str|qwe|asd"]}')->setData('{}')->make();
		}
	/** @covers RuleType */
	public function testTypeKeyErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:object<qwe, any>"]}')->setData('{}')->make();
		}
	/** @covers RuleType */
	public function testTypeKeyUnionErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:object<int|num|list, any>"]}')->setData('{}')->make();
		}
	/** @covers RuleType */
	public function testTypeItemRegularErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:list<qwe>"]}')->setData('{}')->make();
		}
	/** @covers RuleType */
	public function testTypeItemUnionErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["type:list<str|qwe|asd>"]}')->setData('{}')->make();
		}

	/** @covers RuleEmpty */
	public function testEmptyNodeEmpty()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["non-empty:<str>"]}')->setData('{}')->make();
		}
	/** @covers RuleEmpty */
	public function testEmptyNodeRegularErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["non-empty:qwe"]}')->setData('{}')->make();
		}
	/** @covers RuleEmpty */
	public function testEmptyNodeUnionErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["non-empty:str|qwe|asd"]}')->setData('{}')->make();
		}
	/** @covers RuleEmpty */
	public function testEmptyItemRegularErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["non-empty:#<qwe>"]}')->setData('{}')->make();
		}
	/** @covers RuleEmpty */
	public function testEmptyItemUnionErrors()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["non-empty:#<str|qwe|asd>"]}')->setData('{}')->make();
		}

	/** @covers RuleRequired */
	public function testRequiredNodeEmpty()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["required:"]}')->setData('{}')->make();
		}
	/** @covers RuleRequired */
	public function testRequiredNodeError()
		{
			$this->expectException(RuleFactoryException::class);

			$this->builder->setTemplate('{"test": ["required:qwe"]}')->setData('{}')->make();
		}
}