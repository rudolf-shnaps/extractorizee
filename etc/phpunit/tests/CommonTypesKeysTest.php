<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Tests\Data\CommonTypes\Keys;
use Extractorizee\Builder;

use function Tests\Data\test;

final class CommonTypesKeysTest extends TestCase
{
	private Keys $data;
	private Builder $builder;

	protected function setUp() : void
		{
			parent::setUp();

			$this->data=new Keys();
			$this->builder=new Builder();
		}
	/** @covers All */
	public function testJson()
		{
			[$assert_expected, $assert_actual] = $this->data->make("json", "json");
			
			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testArray()
		{
			[$assert_expected, $assert_actual] = $this->data->make("array", "array");
			
			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testListKeyIgnoge()
		{
			$expected=[];
			$actual=[];

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template": {"test": ["type: list<str, int>"]}}',
					template: null,
					data: '{"test": [1,2,3,4,5]}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"test": [1,2,3,4,5]}', false),
					expected_errors: []
				);
			$expected[]=$_expected;
			$actual[]=$_actual;
			
			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template": {"test": ["type: list<str, int>"]}}',
					template: null,
					data: '{"test": [1,2,3,4,5]}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"test": [1,2,3,4,5]}', true),
					expected_errors: []
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testUnionListKeyIgnoge()
		{
			$expected=[];
			$actual=[];

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template": {"test": ["type: list|object<str, int>"]}}',
					template: null,
					data: '{"test": [1,2,3,4,5]}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"test": [1,2,3,4,5]}', false),
					expected_errors: []
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template": {"test": ["type: list|array<str, int>"]}}',
					template: null,
					data: '{"test": [1,2,3,4,5]}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"test": [1,2,3,4,5]}', true),
					expected_errors: []
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testUnionKeyNotIgnoge()
		{
			$expected=[];
			$actual=[];

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template": {"test": ["type: list|object<str, int>"]}}',
					template: null,
					data: '{"test": {"a": 1, "b": 2, "c": 3}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode('{"test": {"a": 1, "b": 2, "c": 3}}', false),
					expected_errors: []
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template": {"test": ["type: list|array<str, int>"]}}',
					template: null,
					data: '{"test": {"a": 1, "b": 2, "c": 3}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: ["test"=>["a" => 1, "b" => 2, "c" => 3]],
					expected_errors: []
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testUnionKeyNotIgnogeError()
		{
			$expected=[];
			$actual=[];

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: '{"template": {"test": ["type: list|object<int, int>"]}}',
					template: null,
					data: '{"test": {"a": 1, "b": 2, "c": 3}}',

					errors_option: ["main", false],
					errors_count: true,

					expected_result: \json_decode('{"test": {}}', false),
					expected_errors: 3
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			["expected" => $_expected, "actual" => $_actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template": {"test": ["type: list|array<int, int>"]}}',
					template: null,
					data: '{"test": {"a": 1, "b": 2, "c": 3}}',

					errors_option: ["main", false],
					errors_count: true,

					expected_result: ["test"=>[]],
					expected_errors: 3
				);
			$expected[]=$_expected;
			$actual[]=$_actual;

			$this->assertEquals($expected, $actual);
		}
}