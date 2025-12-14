<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;

use function Tests\Data\json_content;
use function Tests\Data\test;

final class RulePatternTest extends TestCase
{
	private array $files;

	protected function setUp() : void
		{
			parent::setUp();

			$this->files=[];

			$filenames=["schema", "data", "result"];

			foreach($filenames as $name)
				{
					$this->files[$name] = json_content(__DIR__."/../data/RulePattern", $name);
				}
		}
	/** @covers RulePattern */
	public function testPattern()
		{
			error_reporting(E_ALL & ~E_WARNING);
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					template: null,
					data: $this->files["data"],

					errors_option: ["main", true],
					errors_count: false,

					expected_result: \json_decode($this->files["result"], false),
					expected_errors: [1,3,3,3,2,2,2,3,3,3,1,1]
				);
			error_reporting(E_ALL);
			
			$this->assertEquals($expected, $actual);
		}
}