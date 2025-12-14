<?php

declare(strict_types=1);

namespace Tests\Data\CommonTypes;

use Extractorizee\Config;

final class Types
{
	private array $real_types;
	private array $alias;
	private array $values;
	private array $any;
	private array $always_exclude;

	public function __construct()
		{
			$this->real_types=array_merge
				(
					Config::type_common_null,
					Config::type_common_scalar,
					Config::type_common_array,
					Config::type_common_object,
				);
			
			$this->alias=Config::type_alias;

			$this->values=
				[
					"NULL"=>
						[
							"regular"=>['null', 'null', 'null'],
							"empty"=>['null', 'null', 'null'],
							"error"=>[],
							"error_exclude"=>['NULL'],
						],
					"boolean"=>
						[
							"regular"=>['true', 'false'],
							"empty"=>['false', 'false', 'false'],
							"error"=>[],
							"error_exclude"=>['boolean'],
						],
					"string"=>
						[
							"regular"=>['"qwerty"', '"asdf"', '"zxcv"'],
							"empty"=>['""', '""', '""'],
							"error"=>[],
							"error_exclude"=>['string'],
						],
					"integer"=>
						[
							"regular"=>['123', '456', '789'],
							"empty"=>['0', '0', '0'],
							"error"=>[],
							"error_exclude"=>['integer'],
						],
					"double"=>
						[
							"regular"=>['1.123', '1.0', '1.10001'],
							"empty"=>['0.0', '0.00', '0.000'],
							"error"=>[],
							"error_exclude"=>['double'],
						],
					"numeric"=>
						[
							"regular"=>['123', '1.1', '"123"', '"123.1"', '"000123000"'],
							"empty"=>['0', '0.0', '0.00', '"0.0"', '"0"'],
							"error"=>[],
							"error_exclude"=>['integer', 'double'],
						],
					"array"=> // скопируется в list при генерации alias'ов
						[
							"regular"=>['[1,2,3]', '["a", "b", "c"]', '[null, true, false]'],
							"empty"=>['[]', '[]', '[]'],
							"error"=>[],
							"error_exclude"=>['array'],
						],
					"object"=>
						[
							"regular"=>['{"a": 1, "b": 2, "c": 3}', '{"a": "a", "b": "b", "c": "c"}', '{"a": null, "b": true, "c": false}'],
							"empty"=>['{}', '{}', '{}'],
							"error"=>[],
							"error_exclude"=>['object'],
						],
					"php_array"=> // заменится на array для mode=array
						[
							"regular"=>['{"a": 1, "b": 2, "c": 3}', '{"a": "a", "b": "b", "c": "c"}', '{"a": null, "b": true, "c": false}'],
							"empty"=>['{}', '{}', '{}'],
							"error"=>[],
							"error_exclude"=>['array', 'object'], // исключаем типы, т.к. для mode=array эти оба типа одно и то же
						],
				];
			
			$this->any=
				[
					"regular"=>['null', 'true', '"qwerty"', '123', '1.123', '[1,2,3]', '{"a": 1, "b": 2, "c": 3}'],
					"empty"=>['null', 'false', '""', '0', '0.0', '"000"', '"0.00"', '[]', '{}'],
					"error"=>[],
				];
			
			$this->always_exclude=['numeric', 'php_array'];
		}
	
	private function generateValuesError() : void
		{
			foreach($this->real_types as $type)
				{
					if(!isset($this->values[$type])) throw new \Exception("{$type} not found");
					$error_exclude=array_merge($this->values[$type]["error_exclude"], $this->always_exclude);
					foreach($this->real_types as $t)
						{
							if( ! in_array($t, $error_exclude)) $this->values[$type]["error"][]=$this->values[$t]["regular"][0];
						}
				}
		}
	
	private function generateAliasValues() : void
		{
			foreach($this->alias as $a=>$r)
				{
					if(isset($this->values[$r])) $this->values[$a]=$this->values[$r];
				}
		}
	
	public function generate() : array
		{
			// генерим ошибки для каждого типа
			$this->generateValuesError();

			// копируем для каждого алиаса
			$this->generateAliasValues();

			// только потом добавляем any
			$this->values["any"]=$this->any;

			// делаем массив под mode=json,
			// удаляем array и arr (эти типы запрещены в json),
			// убираем php_array
			$mode_json_values=$this->values;
			unset($mode_json_values["array"], $mode_json_values["arr"], $mode_json_values["php_array"]);

			// добавляем list к типам и убираем array
			$mode_json_types=array_diff(["list", ...$this->real_types], ["array"]);
			// убираем алиасы arr и list
			$mode_json_alias=array_diff(array_keys($this->alias), ["arr", "list"]);

			// делаем массив под mode=array,
			// копируем php_array в array и arr,
			// удаляем object, obj (эти типы запрещены в array)
			// убираем php_array
			$mode_array_values=$this->values;
			$mode_array_values["array"] = $mode_array_values["arr"] = $mode_array_values["php_array"];
			unset($mode_array_values["object"], $mode_array_values["obj"], $mode_array_values["php_array"]);

			// добавляем list к типам и убираем object
			$mode_array_types=array_diff(["list", ...$this->real_types], ["object"]);
			// убираем алиасы obj и list
			$mode_array_alias=array_diff(array_keys($this->alias), ["obj", "list"]);

			return
				[
					"json"=>
						[
							"values"=>$mode_json_values,
							"types"=>$mode_json_types,
							"alias"=>$mode_json_alias,
						],
					"array"=>
						[
							"values"=>$mode_array_values,
							"types"=>$mode_array_types,
							"alias"=>$mode_array_alias,
						]
				];
		}
}