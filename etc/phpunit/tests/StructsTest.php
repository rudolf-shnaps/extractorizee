<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;
use Extractorizee\Exceptions\RecursionException;

use function Tests\Data\json_content;
use function Tests\Data\test;

final class StructsTest extends TestCase
{
	private array $files;
	private Builder $builder;

	protected function setUp() : void
		{
			parent::setUp();

			$this->files=[];

			$filenames=["data_correct", "schema", "result_correct"];

			foreach($filenames as $name)
				{
					$this->files[$name] = json_content(__DIR__."/../data/Structs", $name);
				}

			$this->builder=(new Builder())->setSchema($this->files["schema"]);
		}
	/** @covers All */
	public function testJsonCorrect()
		{
			$result=$this->builder->setMode("json")->setData($this->files["data_correct"])->make();

			$this->assertEquals([\json_decode($this->files["result_correct"], false), []], [$result->result(), $result->errors("main", true)]);
		}
	/** @covers All */
	public function testArrayCorrect()
		{
			$result=$this->builder->setMode("array")->setData($this->files["data_correct"])->make();

			$this->assertEquals([\json_decode($this->files["result_correct"], true), []], [$result->result(), $result->errors("main", true)]);
		}
	/** @covers All */
	public function testJsonError()
		{
			$expected=[];
			$actual=[];

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: '{"chain1": ["type:link_error"], "chain2": ["type:link_error"]}',
					data: $this->files["data_correct"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{}', false),
					expected_errors: [1,1]
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: '{"holding1": ["type:list<company_error>"], "holding2": ["type:list<company_error>"]}',
					data: $this->files["data_correct"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{ "holding1": [ ], "holding2": [ ] }', false),
					expected_errors: [3,3]
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testArrayError()
		{
			$expected=[];
			$actual=[];

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: $this->files["schema"],
					template: '{"chain1": ["type:link_error"], "chain2": ["type:link_error"]}',
					data: $this->files["data_correct"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{}', true),
					expected_errors: [1,1]
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: $this->files["schema"],
					template: '{"holding1": ["type:list<company_error>"], "holding2": ["type:list<company_error>"]}',
					data: $this->files["data_correct"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{ "holding1": [ ], "holding2": [ ] }', true),
					expected_errors: [3,3]
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testRecursion()
		{
			$this->expectException(RecursionException::class);

			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: '{"recursion": ["type:one"]}',
					data: '{"recursion": 123}'
				);
		}
	/** @covers All */
	public function testRecursionFew()
		{
			$this->expectException(RecursionException::class);

			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: '{"recursion": ["type:few_one"]}',
					data: '{"recursion": 123}'
				);
		}
	/** @covers All */
	public function testFillLinkCorrect()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: '{"fill_correct": ["type: fill_correct_node<fill_correct_item>"]}',
					data: '{"fill_correct": "qwe"}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"fill_correct": "qwe"}', false),
					expected_errors: []
				);
			
			$this->assertEquals($expected, $actual);
		}
}