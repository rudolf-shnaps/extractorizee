<?php

declare(strict_types=1);

namespace Tests\Data\CommonTypes;

use Extractorizee\Config;
use Extractorizee\Builder;
use Tests\Data\CommonTypes\Types;

final class Items
{
	private Types $types;
	private Builder $builder;

	public function __construct(Types $types)
		{
			$this->types=$types;
			$this->builder=(new Builder())->setSchema('{"template":{}}');
		}
	
	private function generateNodeItemsJsonString(string $type, array $items) : string
		{
			$b=
				[
					"object"=>["{", "}"],
					"obj"=>["{", "}"],
					"array"=>["{", "}"],
					"arr"=>["{", "}"],
					"list"=>["[", "]"],
				];
			if($items)
				{
					foreach($items as $i=>$v)
						{
							$key="\"key{$i}\": ";
							if($type === "list") $key="";
							$items[$i]="{$key}{$v}";
						}
					
					return $b[$type][0] . implode(", ", $items) . $b[$type][1];
				}

			return "";
		}

	private function generateNodeItems(array $has_items, array $values) : array
		{
			$return=[];

			foreach($has_items as $i_type)
				{
					$return[$i_type]=[];
					foreach($values as $type=>$data)
						{
							$return[$i_type][$type]=
								[
									"regular"=>[$this->generateNodeItemsJsonString($i_type, $data["regular"])],
									"empty"=>
										[
											"one"=>[$this->generateNodeItemsJsonString($i_type, [$data["empty"][0]]), 1], // один пустой
											"few"=>[$this->generateNodeItemsJsonString($i_type, $data["empty"]), count($data["empty"])] // несколько пустых
										],
									"error"=>["", 0],
									"error_union"=>["", 0],
								];
							// например у any пустой $data["error"], поэтому нужно изолировать подобный случай,
							// заполняем по необходимости
							if(count($data["error"]) > 0)
								{
									$return[$i_type][$type]["error"]=[$this->generateNodeItemsJsonString($i_type, $data["error"]), count($data["error"])];
									$return[$i_type][$type]["error_union"]=[$this->generateNodeItemsJsonString($i_type, $data["regular"]), count($data["regular"])];
								}
						}
				}

			return $return;
		}
	
	private function generateMapItem(string $opt, string $type, string $i_type, mixed $value, int $errors_count, array|null $union, string $mode) : array
		{
			$name="{$type}-{$i_type}-{$opt}";
			$map='{"'.$name.'": '.$value.'}';
			if($opt === "error" || $opt === "empty")
				{
					$map='{"'.$name.'": {}}';
					if($type === "list") $map='{"'.$name.'": []}';
				}
			if($mode === "json") $map=json_decode($map, false);
			if($mode === "array") $map=json_decode($map, true);

			$error_i_type=$i_type;
			if($union !== null)
				{
					// добавляем any тип только в одном случае,
					// когда входящий тип тоже any
					// включать его везде вредно, т.к. если есть any в списке,
					// то валидатор проверяет только any
					if($i_type === "any") $union[]="any";
					
					// убираем из списка union текущий тип для поиска ошибки
					$error_i_type=array_diff($union, [$i_type]);

					// если тип list, то убираем array и arr
					if($i_type === "list") $error_i_type=array_diff($error_i_type, ["array", "arr"]);
					// если тип numeric то убираем int, float и str
					if(in_array($i_type, ["numeric", "num"])) $error_i_type=array_diff($error_i_type, ["integer", "int", "double", "float", "string", "str"]);
					// если типы пересекаются с numeric - убираем их
					if(in_array($i_type, ["integer", "int"])) $error_i_type=array_diff($error_i_type, ["numeric", "num"]);
					if(in_array($i_type, ["double", "float"])) $error_i_type=array_diff($error_i_type, ["numeric", "num"]);
					if(in_array($i_type, ["string", "str"])) $error_i_type=array_diff($error_i_type, ["numeric", "num"]);

					// склеиваем подчищенный тип для error
					$error_i_type=implode("|", $error_i_type);
					// склеиваем тип из списка union
					$i_type=implode("|", $union);
				}

			switch($opt)
				{
					case "regular":
						return
							[
								"template"=>'{"'.$name.'": ["type:'.$type.'<'.$i_type.'>"]}',
								"data"=>'{"'.$name.'": '.$value.'}',
								"expected"=>[$map, $errors_count]
							];
					break;

					case "empty":
						return
							[
								"template"=>'{"'.$name.'": ["type:'.$type.'<'.$i_type.'>", "non-empty:#<'.$i_type.'>"]}',
								"data"=>'{"'.$name.'": '.$value.'}',
								"expected"=>[$map, $errors_count]
							];
					break;

					case "error":
						return
							[
								"template"=>'{"'.$name.'": ["type:'.$type.'<'.$error_i_type.'>"]}',
								"data"=>'{"'.$name.'": '.$value.'}',
								"expected"=>[$map, $errors_count]
							];
					break;

					default:
						return [];
					break;
				}
		}

	private function generateMap(array $values, array|null $union, string $mode) : array
		{
			$return=[];
			
			foreach($values as $type=>$item_types)
				{
					// если union заполнен, значит из всех item_types нам нужны те, которые есть в union
					// и добавляем any, т.к. его нет в union
					if($union !== null)
						{
							$_item_types=[];
							foreach($union as $u)
								{
									$_item_types[$u]=$item_types[$u];
								}
							$_item_types["any"]=$item_types["any"];
							$item_types=$_item_types;
						}
					foreach($item_types as $i_type=>$data)
						{
							foreach($data["regular"] as $value)
								{
									$return[]=$this->generateMapItem("regular", $type, $i_type, $value, 0, $union, $mode);
								}
							foreach($data["empty"] as $value)
								{
									$return[]=$this->generateMapItem("empty", $type, $i_type, $value[0], $value[1], $union, $mode);
								}
							// если не union, то нам нужны все проверки на ошибки
							if($union === null)
								{
									if($data["error"][0] && $data["error"][1]) $return[]=$this->generateMapItem("error", $type, $i_type, $data["error"][0], $data["error"][1], $union, $mode);
								}
							// если union - нам нужна только одна проверка,
							// берем первое значение этого типа из $data["regular"], его кол-во элементов,
							// а в generateMapItem убираем из списка union текщий тип
							if($union !== null)
								{
									if($data["error_union"][0] && $data["error_union"][1]) $return[]=$this->generateMapItem("error", $type, $i_type, $data["error_union"][0], $data["error_union"][1], $union, $mode);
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
					"template"=>'{"array-list-regular": ["type:array<list|array>"]}',
					"data"=>[ "array-list-regular"=>[ [2=>123, 3=>234, 4=>345] , [2=>123, 3=>234, 4=>345] , [] ] ],
					"expected"=>[ ["array-list-regular"=>[ [2=>123, 3=>234, 4=>345], [2=>123, 3=>234, 4=>345], [] ] ] , 0 ]
				];
			// проверка что пустые массивы должны восприниматься как list
			$return[]=
				[
					"template"=>'{"array-list-regular": ["type:array<list>"]}',
					"data"=>[ "array-list-regular"=>[ [], [], [] ] ],
					"expected"=>[ ["array-list-regular"=>[ [], [], [] ] ] , 0 ]
				];
			// если тип array, то индексация у валидных item'ов должна оставаться прежней
			$return[]=
				[
					"template"=>'{"array-list-error": ["type:array<list>"]}',
					"data"=>[ "array-list-error"=>[ [2=>123, 3=>234, 4=>345] , [2=>123, 3=>234, 4=>345] , [] ] ],
					"expected"=>[ [ "array-list-error"=>[ 2=>[] ] ] , 2 ]
				];
			// если тип list, то индексация у валидных item'ов должна соответствовать типу list
			$return[]=
				[
					"template"=>'{"list-list-error": ["type:list<list>"]}',
					"data"=>[ "list-list-error"=>[ [2=>123, 3=>234, 4=>345] , [2=>123, 3=>234, 4=>345] , [] ] ],
					"expected"=>[ [ "list-list-error"=>[ 0=>[] ] ] , 2 ]
				];
			$return[]=
				[
					"template"=>'{"array-list-error": ["type:array<list>"]}',
					"data"=>[ "array-list-error"=>[ [2=>123, 3=>234, 4=>345] , [2=>123, 3=>234, 4=>345] , [2=>123, 3=>234, 4=>345] ] ],
					"expected"=>[ [ "array-list-error"=>[] ] , 3 ]
				];
			$return[]=
				[
					"template"=>'{"array-list-error": ["type:array<string|list>"]}',
					"data"=>[ "array-list-error"=>[ [2=>123, 3=>234, 4=>345] , [2=>123, 3=>234, 4=>345] , [2=>123, 3=>234, 4=>345] ] ],
					"expected"=>[ [ "array-list-error"=>[] ] , 3 ]
				];
			
			return $return;
		}

	public function generate() : array
		{
			$values=$this->types->generate();

			// делаем массив под mode=json, и удаляем array и arr
			$mode_json_has_items=Config::type_iterable;
			$mode_json_has_items=array_diff($mode_json_has_items, ["array", "arr"]);
			$mode_json_items=$this->generateNodeItems($mode_json_has_items, $values["json"]["values"]);

			// делаем массив под mode=array, и удаляем object и obj
			$mode_array_has_items=Config::type_iterable;
			$mode_array_has_items=array_diff($mode_array_has_items, ["object", "obj"]);
			$mode_array_items=$this->generateNodeItems($mode_array_has_items, $values["array"]["values"]);

			return
				[
					"json"=>$this->generateMap($mode_json_items, null, "json"),
					"json_union_types"=>$this->generateMap($mode_json_items, $values["json"]["types"], "json"),
					"json_union_alias"=>$this->generateMap($mode_json_items, $values["json"]["alias"], "json"),

					"array"=>$this->generateMap($mode_array_items, null, "array"),
					"array_union_types"=>$this->generateMap($mode_array_items, $values["array"]["types"], "array"),
					"array_union_alias"=>$this->generateMap($mode_array_items, $values["array"]["alias"], "array"),

					"array_list"=>$this->generateArrayList()
				];
		}
	
	public function make(string $opt, string $mode) : array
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