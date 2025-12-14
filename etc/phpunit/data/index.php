<?php

require_once(__DIR__."/../../../vendor/autoload.php");

use Extractorizee\Builder;

use Tests\Data\CommonTypes\Types;
use Tests\Data\CommonTypes\Nodes;
use Tests\Data\CommonTypes\Items;
use Tests\Data\CommonTypes\Keys;

use function Tests\Data\json_content;
use function Tests\Data\test;

// $types = (new Types())->generate();

// echo "<pre>";
// print_r($types);
// echo "</pre>";

/************************************************************/

// $values=(new Nodes(new Types()))->generate();
// // $values["json"];
// // $values["json_union_types"];
// // $values["json_union_alias"];
// // $values["array"];
// // $values["array_union_types"];
// // $values["array_union_alias"];
// // $values["array_list"];

// // ctrl + клик на строку, чтобы раскрыть все вложенные объекты
// dd($values["array"]);

// echo "<pre>";
// print_r($values["array_list"]);
// echo "</pre>";

/************************************************************/

// $values=(new Items(new Types()))->generate();
// // $values=(new Items(new Types()))->make("array_list", "array");
// // $values["json"];
// // $values["json_union_types"];
// // $values["json_union_alias"];
// // $values["array"];
// // $values["array_union_types"];
// // $values["array_union_alias"];

// // ctrl + клик на строку, чтобы раскрыть все вложенные объекты
// dd($values["array_list"]);

// echo "<pre>";
// print_r($values["array"]);
// echo "</pre>";



/************************************************************/

// $values=(new Keys())->generate();
// // $values["json"];
// // $values["array"];

// // ctrl + клик на строку, чтобы раскрыть все вложенные объекты
// dd($values["json"]);

// echo "<pre>";
// print_r($values["json"]);
// echo "</pre>";

/************************************************************/

// $files=[];
// $filenames=["schema", "data_correct"];

// foreach($filenames as $name)
// 	{
// 		$files[$name] = json_content(__DIR__."/Structs", $name);
// 	}

// $result = (new Builder())
// 	->setSchema($files["schema"])
// 	->setMode("json")
// 	->setData($files["data_correct"])
// 	// ->setTemplate('{"fill_correct": ["type: fill_correct_node<fill_correct_item>"]}')
// 	// ->setData('{"fill_correct": "qwe"}')
// 	->make();

// echo "<pre>";
// print_r($result->result());
// print_r($result->errors());
// echo "</pre>";

/************************************************************/

// $files=[];
// $filenames=["schema", "data", "result"];

// foreach($filenames as $name)
// 	{
// 		$files[$name] = json_content(__DIR__."/StructsRuleContext", $name);
// 	}

// $result = (new Builder())
// 	->setMode("json")
// 	->setSchema($files["schema"])
// 	->setData($files["data"])
// 	->make();

// dump($result->result());
// dump($result->errors());

/************************************************************/

// $files=[];
// $filenames=["schema", "result"];

// foreach($filenames as $name)
// 	{
// 		$files[$name] = json_content(__DIR__."/RuleDefault", $name);
// 	}

// $result = (new Builder())
// 	->setMode("json")
// 	->setSchema($files["schema"])
// 	->setData('{"exists1":{"a":1}, "exists2":{"a":1}}')
// 	->make();

// dump($result->result());
// dump($result->errors());
// dump($result->errors("struct"));

/************************************************************/

// $files=[];
// $filenames=["schema", "data", "result"];

// foreach($filenames as $name)
// 	{
// 		$files[$name] = json_content(__DIR__."/RulePattern", $name);
// 	}

// $result = (new Builder())
// 	->setMode("json")
// 	->setSchema($files["schema"])
// 	->setData($files["data"])
// 	->make();

// dump($result->result());
// dump($result->errors());
// dump($result->errors("struct"));

/************************************************************/

// $files=[];
// $filenames=["data_correct", "schema", "result_correct", "result_error_link", "result_error_list"];

// foreach($filenames as $name)
// 	{
// 		$files[$name] = json_content(__DIR__."/Structs", $name);
// 	}

// $test = test
// 	(
// 		builder: new Builder(),

// 		mode: "json",
// 		schema: $files["schema"],
// 		template: '{"chain1": ["type:link_error"], "chain2": ["type:link_error"]}',
// 		data: $files["data_correct"],

// 		errors_option: ["main", true],
// 		errors_count: false,

// 		expected_result: \json_decode($files["result_error_link"], false),
// 		expected_errors: [1,1]
// 	);
// dump($test);

// $test = test
// 	(
// 		builder: new Builder(),

// 		mode: "json",
// 		schema: $files["schema"],
// 		template: '{"holding1": ["type:list<company_error>"], "holding2": ["type:list<company_error>"]}',
// 		data: $files["data_correct"],

// 		errors_option: ["main", true],
// 		errors_count: false,

// 		expected_result: \json_decode($files["result_error_list"], false),
// 		expected_errors: [3,3]
// 	);
// dump($test);

/************************************************************/

$files=[];
$filenames=["data", "schema_json", "schema_array", "result"];

foreach($filenames as $name)
	{
		$files[$name] = json_content(__DIR__."/RuleLength", $name);
	}

$result = (new Builder())
	->setMode("json")
	->setSchema($files["schema_json"])
	->setData($files["data"])
	->make();

dump($result->result());
dump($result->errors());
dump($result->errors("struct"));