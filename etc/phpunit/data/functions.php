<?php

declare(strict_types=1);

namespace Tests\Data;

use Extractorizee\Builder;

function json_content(string $path, string $name) : string
	{
		$content=\file_get_contents("{$path}/{$name}.json");
		$content = $content ? \trim($content) : "";
		if(!$content) throw new \Exception("Файл {$name}.json пуст");

		return $content;
	}

function test(
	Builder $builder,
	string|null $mode=null,
	string|null $schema=null,
	string|null $template=null,
	mixed $data=null,
	array $errors_option=["main", false],
	bool $errors_count=false,
	bool $warnings_option=false,
	mixed $expected_result=null,
	mixed $expected_errors=null,
	mixed $expected_warnings=null
	) : array
	{
		if($mode) $builder->setMode($mode);
		if($schema) $builder->setSchema($schema);
		if($template) $builder->setTemplate($template);
		if($data) $builder->setData($data);

		$builder->make();

		$expected=
			[
				$expected_result,
				$expected_errors
			];
		if($warnings_option)
			{
				$expected[]=$expected_warnings;
			}

		$result = $builder->result();
		$errors = $builder->errors($errors_option[0], $errors_option[1]);
		if($errors_count === true)
			{
				$errors = \count($builder->errors($errors_option[0], $errors_option[1]));
			}
		$warnings = $builder->warnings(true);

		$actual=
			[
				$result,
				$errors
			];
		if($warnings_option)
			{
				$actual[]=$warnings;
			}

		return ["expected" => $expected, "actual" => $actual];
	}