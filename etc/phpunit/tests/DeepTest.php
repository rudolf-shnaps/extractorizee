<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;
use Extractorizee\Exceptions\IterableOrDeepTypeMismatchException;

use function Tests\Data\json_content;
use function Tests\Data\test;

final class DeepTest extends TestCase
{
	private array $files;

	protected function setUp() : void
		{
			parent::setUp();

			$this->files=[];

			$filenames=["data_correct", "schema", "result_correct"];

			foreach($filenames as $name)
				{
					$this->files[$name] = json_content(__DIR__."/../data/Deep", $name);
				}
		}
	/** @covers All */
	public function testJsonSimpleDeep()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: null,
					data: $this->files["data_correct"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode($this->files["result_correct"], false),
					expected_errors: []
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testArraySimpleDeep()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: $this->files["schema"],
					template: null,
					data: $this->files["data_correct"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode($this->files["result_correct"], true),
					expected_errors: []
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testJsonSimpleDeepEmpty()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template":{}}',
					template: '{"deep1": {"deep2": {"_": ["non-empty:object"]}}}',
					data: '{"deep1": {"deep2": {}}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"deep1": {}}', false),
					expected_errors: [1]
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testArraySimpleDeepEmpty()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template":{}}',
					template: '{"deep1": {"deep2": {"_": ["non-empty:array"]}}}',
					data: '{"deep1": {"deep2": {}}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"deep1": {}}', true),
					expected_errors: [1]
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testDeepUnionException()
		{
			$this->expectException(IterableOrDeepTypeMismatchException::class);

			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template":{}}',
					template: '{"deep1": {"_": ["type:null|object"], "a": ["type:int"]}}',
					data: '{}'
				);
		}
	/** @covers All */
	public function testDeepItemsException()
		{
			$this->expectException(IterableOrDeepTypeMismatchException::class);

			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template":{}}',
					template: '{"deep1": {"_": ["type:object<string>"], "a": ["type:int"]}}',
					data: '{}'
				);
		}
	/** @covers All */
	public function testSchemaNodeTypeAllowException()
		{
			$this->expectException(IterableOrDeepTypeMismatchException::class);

			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template":{}}',
					template: '{"deep1": "qwe"}',
					data: '{}'
				);
		}
}