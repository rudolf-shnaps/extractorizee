<?php

declare(strict_types=1);

namespace Tests\Data\CommonTypes;

use Extractorizee\Builder;

final class Keys
{
	private array $json_types;
	private array $json_alias;
	private array $json_data;
	private array $json_error;

	private array $array_types;
	private array $array_alias;
	private array $array_data;
	private array $array_error;
	
	private Builder $builder;

	public function __construct()
		{
			$this->json_types=["numeric", "string", "numeric|string"];
			$this->json_alias=["num", "str", "num|str"];
			$this->json_data=[];
			$this->json_data["numeric"]='{"1": 1, "011": 2, "10.1": 3}';
			$this->json_data["num"]='{"1": 1, "011": 2, "10.1": 3}';
			$this->json_data["string"]='{"a": 1, "b": 2, "c": 3}';
			$this->json_data["str"]='{"a": 1, "b": 2, "c": 3}';
			$this->json_data["numeric|string"]='{"1": 1, "011": 2, "10.1": 3, "q": 4}';
			$this->json_data["num|str"]='{"1": 1, "011": 2, "10.1": 3, "q": 4}';
			$this->json_data["any"]='{"a": 1, "10": 2, "0001.6": 3}';
			$this->json_error=["numeric"=>"string", "num"=>"string"];

			$this->array_types=["integer", "numeric", "string", "integer|numeric"];
			$this->array_alias=["int", "num", "str", "int|num"];
			$this->array_data=[];
			$this->array_data["numeric"]=["1"=>1, "011"=>2, "10.1"=>3];
			$this->array_data["num"]=["1"=>1, "011"=>2, "10.1"=>3];
			$this->array_data["string"]=["a"=>1, "b"=>2, "c"=>3];
			$this->array_data["str"]=["a"=>1, "b"=>2, "c"=>3];
			$this->array_data["list"]=["q", "w", "c"];
			$this->array_data["integer"]=[12=>"q", 13=>"w", 15=>"c"];
			$this->array_data["int"]=[12=>"q", 13=>"w", 15=>"c"];
			$this->array_data["integer|numeric"]=[12=>"q", 13=>"w", 15=>"c", "15.3"=>"d"];
			$this->array_data["int|num"]=[12=>"q", 13=>"w", 15=>"c", "15.3"=>"d"];
			$this->array_data["any"]=["a"=>1, 10=>2, "0001.6"=>3];
			$this->array_error=["numeric"=>"string", "num"=>"string", "integer"=>"string", "int"=>"string", "integer|numeric"=>"string", "int|num"=>"string"];

			$this->builder=(new Builder())->setSchema('{"template":{}}');
		}
	
	private function generateMapItem(string $mode, string $type, string|array $data, bool $error=false) : array
		{
			if($mode === "json")
				{
					$node="object";
					$name="{$node}-{$type}-any";
					if($error) $name .= "-error";

					$data='{"'.$name.'": '.$data.'}';
					$map=json_decode($data, false);
					if($error)
						{
							$map='{"'.$name.'": {}}';
							$map=json_decode($map, false);
						}
				}
			if($mode === "array")
				{
					$node="array";
					$name="{$node}-{$type}-any";
					if($error) $name .= "-error";

					$data=["{$name}"=>$data];
					$map=$data;
					if($error) $map=["{$name}"=>[]];
				}
			
			$count=0;
			if($error) $count=3;

			return
				[
					"template"=>'{"'.$name.'": ["type:'.$node.'<'.$type.', any>"]}',
					"data"=>$data,
					"expected"=>[$map, $count]
				];
		}
	
	private function generateMap(array $data, array $types, array $alias, array $errors, string $mode) : array
		{
			$return=[];
			
			foreach($types as $type)
				{
					$return[]=$this->generateMapItem($mode, $type, $data[$type], false);
				}
			foreach($alias as $type)
				{
					$return[]=$this->generateMapItem($mode, $type, $data[$type], false);
				}
			foreach($errors as $type=>$d_type)
				{
					if($type !== "any") $return[]=$this->generateMapItem($mode, $type, $data[$d_type], true);
				}
			$return[]=$this->generateMapItem($mode, "any", $data["any"], false);

			return $return;
		}

	public function generate() : array
		{
			return
				[
					"json"=>$this->generateMap($this->json_data, $this->json_types, $this->json_alias, $this->json_error, "json"),
					"array"=>$this->generateMap($this->array_data, $this->array_types, $this->array_alias, $this->array_error, "array")
				];
		}
	
	public function make(string $opt,  string $mode) : array
		{
			$assert_expected=[];
			$assert_actual=[];
			$data=$this->generate();
			
			$this->builder->setMode($mode);
			foreach($data[$opt] as $i=>$test)
				{
					$extract=$this->builder->setTemplate($test["template"])->setData($test["data"])->make();
					$map=$extract->result();
					$errors_count=count($extract->errors("main", true));

					$assert_expected[$i]=$test["expected"];
					$assert_actual[$i]=[$map, $errors_count];
				}
			
			if(count($assert_expected) === 0 && count($assert_actual) === 0)
				{
					throw new \Exception("empty data for asserting");
				}

			return [$assert_expected, $assert_actual];
		}
}