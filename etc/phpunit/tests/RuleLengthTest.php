<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;

use function Tests\Data\json_content;
use function Tests\Data\test;

final class RuleLengthTest extends TestCase
{
	private array $files;

	protected function setUp() : void
		{
			parent::setUp();

			$this->files=[];

			$filenames=["data", "schema_json", "schema_array", "result"];

			foreach($filenames as $name)
				{
					$this->files[$name] = json_content(__DIR__."/../data/RuleLength", $name);
				}
		}
	/** @covers All */
	public function testJsonLength()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema_json"],
					template: null,
					data: $this->files["data"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode($this->files["result"], false),
					expected_errors:
						[
							1,1,1,1,
							1,1,1,1,
							3,3,3, 3,3,3, 3,3,3, 3,3,3,
							1,1,1,1,
							1,1,1,1,
							3,3,3, 3,3,3, 3,3,3, 3,3,3,
							2,2,2, 2,2,2, 2,2,2, 2,2,2,
							2,2,2, 2,2,2, 2,2,2, 2,2,2,
							1,1,1,1,
						]
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers All */
	public function testArrayLength()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: $this->files["schema_array"],
					template: null,
					data: \json_decode($this->files["data"], true),

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode($this->files["result"], true),
					expected_errors:
						[
							1,1,1,1,
							1,1,1,1,
							3,3,3, 3,3,3, 3,3,3, 3,3,3,
							1,1,1,1,
							1,1,1,1,
							3,3,3, 3,3,3, 3,3,3, 3,3,3,
							2,2,2, 2,2,2, 2,2,2, 2,2,2,
							2,2,2, 2,2,2, 2,2,2, 2,2,2,
							1,1,1,1,
						]
				);
			
			$this->assertEquals($expected, $actual);
		}
}