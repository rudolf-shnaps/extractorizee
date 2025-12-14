<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;

use function Tests\Data\json_content;
use function Tests\Data\test;

final class RuleDefaultTest extends TestCase
{
	private array $files;

	protected function setUp() : void
		{
			parent::setUp();

			$this->files=[];

			$filenames=["schema", "result"];

			foreach($filenames as $name)
				{
					$this->files[$name] = json_content(__DIR__."/../data/RuleDefault", $name);
				}
		}
	/** @covers Parse */
	public function testJsonSimple()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: null,
					data: '{"exists1":{"a":1}, "exists2":{"a":1}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode($this->files["result"], false),
					expected_errors: [1,1,1]
				);
			
			$this->assertEquals($expected, $actual);
		}
	/** @covers Parse */
	public function testArraySimple()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "array",
					schema: $this->files["schema"],
					template: null,
					data: '{"exists1":{"a":1}, "exists2":{"a":1}}',

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode($this->files["result"], true),
					expected_errors: [1,1,1]
				);
			
			$this->assertEquals($expected, $actual);
		}
}