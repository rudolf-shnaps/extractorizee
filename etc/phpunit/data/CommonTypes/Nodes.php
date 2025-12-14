<?php

declare(strict_types=1);

namespace Tests\Data\CommonTypes;

use Extractorizee\Builder;
use Tests\Data\CommonTypes\Types;

final class Nodes
{
	private Types $types;
	private Builder $builder;

	public function __construct(Types $types)
		{
			$this->types=$types;
			$this->builder=(new Builder())->setSchema('{"template":{}}');
		}

	function generateMapItem(string $opt, string $type, mixed $value, int $errors_count, array|null $union, string $mode)
		{
			$name="{$type}-{$opt}";
			$map='{"'.$name.'": '.$value.'}';
			if($opt === "error" || $opt === "empty") $map='{}';
			if($mode === "json") $map=json_decode($map, false);
			if($mode === "array") $map=json_decode($map, true);

			$error_type=$type;
			if($union !== null)
				{
					// добавляем any тип только в одном случае,
					// когда входящий тип тоже any
					// включать его везде вредно, т.к. если есть any в списке,
					// то валидатор проверяет только any
					if($type === "any") $union[]="any";
					
					// убираем из списка union текущий тип для поиска ошибки
					$error_type=array_diff($union, [$type]);

					// если тип list, то убираем array и arr
					if($type === "list") $error_type=array_diff($error_type, ["array", "arr"]);
					// если тип numeric то убираем int, float и str
					if(in_array($type, ["numeric", "num"])) $error_type=array_diff($error_type, ["integer", "int", "double", "float", "string", "str"]);
					// если типы пересекаются с numeric - убираем их
					if(in_array($type, ["integer", "int"])) $error_type=array_diff($error_type, ["numeric", "num"]);
					if(in_array($type, ["double", "float"])) $error_type=array_diff($error_type, ["numeric", "num"]);
					if(in_array($type, ["string", "str"])) $error_type=array_diff($error_type, ["numeric", "num"]);

					// склеиваем подчищенный тип для error
					$error_type=implode("|", $error_type);
					// склеиваем тип из списка union
					$type=implode("|", $union);
				}

			switch($opt)
				{
					case "regular":
						return
							[
								"template"=>'{"'.$name.'": ["type:'.$type.'"]}',
								"data"=>'{"'.$name.'": '.$value.'}',
								"expected"=>[$map, $errors_count]
							];
					break;

					case "empty":
						return
							[
								"template"=>'{"'.$name.'": ["type:'.$type.'", "non-empty:'.$type.'"]}',
								"data"=>'{"'.$name.'": '.$value.'}',
								"expected"=>[$map, $errors_count]
							];
					break;

					case "error":
						return
							[
								"template"=>'{"'.$name.'": ["type:'.$error_type.'"]}',
								"data"=>'{"'.$name.'": '.$value.'}',
								"expected"=>[$map, $errors_count]
							];
					break;
				}
		}

	private function generateMap(array $values, array|null $union, string $mode) : array
		{
			$return=[];

			// если union заполнен, значит из всех values нам нужны те, которые есть в union
			// и добавляем any, т.к. его нет в union
			if($union !== null)
				{
					$_values=[];
					foreach($union as $u)
						{
							$_values[$u]=$values[$u];
						}
					$_values["any"]=$values["any"];
					$values=$_values;
				}

			foreach($values as $type=>$data)
				{
					foreach($data["regular"] as $value)
						{
							$return[]=$this->generateMapItem("regular", $type, $value, 0, $union, $mode);
						}
					foreach($data["empty"] as $value)
						{
							$return[]=$this->generateMapItem("empty", $type, $value, 1, $union, $mode);
							if( ! in_array($type, ["any", "numeric", "num"])) break; // для всех кроме any из массива брать только первое значение
						}
					foreach($data["error"] as $value)
						{
							// если не union, то нам нужны все проверки на ошибки
							if($union === null) $return[]=$this->generateMapItem("error", $type, $value, 1, $union, $mode);
							// если union - нам нужна только одна проверка,
							// берем первое значение этого типа из $data["regular"]
							// а в generateMapItem убираем из списка union текщий тип
							if($union !== null)
								{
									$return[]=$this->generateMapItem("error", $type, $data["regular"][0], 1, $union, $mode);
									break;
								}
						}
				}
			
			return $return;
		}
	
	private function generateArrayList() : array
		{
			$return=[];
			$return[]=
				[
					"template"=>'{"list-regular": ["type:string|list|array"]}',
					"data"=>["list-regular"=>[2=>123, 3=>234, 4=>345]],
					"expected"=>[ ["list-regular"=>[2=>123, 3=>234, 4=>345]] , 0 ]
				];
			$return[]=
				[
					"template"=>'{"list-regular": ["type:list"]}',
					"data"=>["list-regular"=>[]],
					"expected"=>[ ["list-regular"=>[]] , 0 ]
				];
			$return[]=
				[
					"template"=>'{"list-error": ["type:list"]}',
					"data"=>["list-error"=>[2=>123, 3=>234, 4=>345]],
					"expected"=>[ [] , 1 ]
				];
			$return[]=
				[
					"template"=>'{"list-error": ["type:string|list"]}',
					"data"=>["list-error"=>[2=>123, 3=>234, 4=>345]],
					"expected"=>[ [] , 1 ]
				];
			
			return $return;
		}

	public function generate() : array
		{
			$values=$this->types->generate();

			return
				[
					"json"=>$this->generateMap($values["json"]["values"], null, "json"),
					"json_union_types"=>$this->generateMap($values["json"]["values"], $values["json"]["types"], "json"),
					"json_union_alias"=>$this->generateMap($values["json"]["values"], $values["json"]["alias"], "json"),
					
					"array"=>$this->generateMap($values["array"]["values"], null, "array"),
					"array_union_types"=>$this->generateMap($values["array"]["values"], $values["array"]["types"], "array"),
					"array_union_alias"=>$this->generateMap($values["array"]["values"], $values["array"]["alias"], "array"),

					"array_list"=>$this->generateArrayList()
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