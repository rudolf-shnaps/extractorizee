<?php

use ExtractorizeeFixers\BackSlashesFixer;

$fixer = new BackSlashesFixer();
$fixer->setMode("remove_check");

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
			"ExtractorizeeFixers/back_slashes" => true,
		])
	->setUsingCache(false)
    ->setFinder($finder);