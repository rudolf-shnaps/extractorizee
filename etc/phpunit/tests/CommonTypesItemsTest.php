<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Tests\Data\CommonTypes\Types;
use Tests\Data\CommonTypes\Items;

final class CommonTypesItemsTest extends TestCase
{
	private Items $data;

	protected function setUp() : void
		{
			parent::setUp();

			$this->data=new Items(new Types);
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
}