<?php

use ExtractorizeeFixers\EqualToIndenticalFixer;

$fixer = new EqualToIndenticalFixer();
$fixer->setMode("replace");

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
;

return (new PhpCsFixer\Config())
    ->registerCustomFixers(
		[
			$fixer,
		])
    ->setRules(
		[
			"ExtractorizeeFixers/equal_to_indentical" => true,
		])
	->setUsingCache(false)
    ->setFinder($finder);