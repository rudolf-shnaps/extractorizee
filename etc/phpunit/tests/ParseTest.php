<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;
use Extractorizee\Exceptions\RuleFactoryException;

use function Tests\Data\test;

final class ParseTest extends TestCase
{
	protected function setUp() : void
		{
			parent::setUp();
		}
	/** @covers Parse */
	public function testJsonParse()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template":{}}',
					template: '{"test": ["  type  :  object |   string  | int   <  num  ,  str   || int  >", "", "", "non-empty:#<|||str>"]}',
					data: '{"test": {"123": "qwe", "234": 123}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"test": {"123": "qwe", "234": 123}}', false),
					expected_errors: []
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers Parse */
	public function testArrayParse()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template":{}}',
					template: '{"test": ["  type  :  array |   string  | int   <  num  ,  str   || int  >", "", "", "non-empty:#<|||str>"]}',
					data: '{"test": {"123": "qwe", "234": 123}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"test": {"123": "qwe", "234": 123}}', true),
					expected_errors: []
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers Parse */
	public function testMaskParseNodeException()
		{
			$this->expectException(RuleFactoryException::class);

			(new Builder())->setSchema('{"template":{}}')->setTemplate('{"test": ["type:obj<"]}')->setData('{}')->make();
		}
	/** @covers Parse */
	public function testMaskParseKeyException()
		{
			$this->expectException(RuleFactoryException::class);

			(new Builder())->setSchema('{"template":{}}')->setTemplate('{"test": ["type:obj<num<>, str|int>"]}')->setData('{}')->make();
		}
	/** @covers Parse */
	public function testMaskParseItemException()
		{
			$this->expectException(RuleFactoryException::class);

			(new Builder())->setSchema('{"template":{}}')->setTemplate('{"test": ["type:obj<str|int<.>"]}')->setData('{}')->make();
		}
}