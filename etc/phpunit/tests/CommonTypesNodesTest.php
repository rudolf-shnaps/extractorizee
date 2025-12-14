<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Tests\Data\CommonTypes\Types;
use Tests\Data\CommonTypes\Nodes;
use Extractorizee\Builder;

use function Tests\Data\test;

final class CommonTypesNodesTest extends TestCase
{
	private Nodes $data;

	protected function setUp() : void
		{
			parent::setUp();

			$this->data=new Nodes(new Types);
		}
	/** @covers All */
	public function testJson()
		{
			[$assert_expected, $assert_actual] = $this->data->make("json", "json");

			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testJsonUnionTypes()
		{
			[$assert_expected, $assert_actual] = $this->data->make("json_union_types", "json");

			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testJsonUnionAlias()
		{
			[$assert_expected, $assert_actual] = $this->data->make("json_union_alias", "json");

			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testArray()
		{
			[$assert_expected, $assert_actual] = $this->data->make("array", "array");

			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testArrayUnionTypes()
		{
			[$assert_expected, $assert_actual] = $this->data->make("array_union_types", "array");

			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testArrayUnionAlias()
		{
			[$assert_expected, $assert_actual] = $this->data->make("array_union_alias", "array");
			
			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testArrayList()
		{
			[$assert_expected, $assert_actual] = $this->data->make("array_list", "array");
			
			$this->assertEquals($assert_expected, $assert_actual);
		}
	/** @covers All */
	public function testArrayUnionArrayList()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template": {"test": ["type: array|list<str>"]}}',
					template: null,
					data: ["test"=>[0=>"a", 1=>"b", 2=>null, 3=>"c"]],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: ["test"=>["a", "b", "c"]],
					expected_errors: [3]
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testArrayUnionListArray()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: '{"template": {"test": ["type: list|array<int, str>"]}}',
					template: null,
					data: ["test"=>[2=>"a", 3=>"b", 4=>null, 5=>"c"]],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: ["test"=>[2=>"a", 3=>"b", 5=>"c"]],
					expected_errors: [3]
				);
			
			$this->assertEquals($expected, $actual);
		}
}