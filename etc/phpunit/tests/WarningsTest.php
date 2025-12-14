<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Extractorizee\Builder;

use function Tests\Data\json_content;
use function Tests\Data\test;

final class WarningsTest extends TestCase
{
	private array $files;

	protected function setUp() : void
		{
			parent::setUp();

			$this->files=[];

			$filenames=["data", "schema", "result"];

			foreach($filenames as $name)
				{
					$this->files[$name] = json_content(__DIR__."/../data/Warnings", $name);
				}
		}
	/** @covers All */
	public function testIterableWarning()
		{
			["expected" => $expected, "actual" => $actual] = test
				(
					builder: new Builder(),

					mode: "json",
					schema: $this->files["schema"],
					data: $this->files["data"],

					errors_option: ["main", true],
					errors_count: false,
					warnings_option: true,

					expected_result: \json_decode($this->files["result"], false),
					expected_errors: [],
					expected_warnings: [1,1]
				);
			
			$this->assertEquals($expected, $actual);
		}
}