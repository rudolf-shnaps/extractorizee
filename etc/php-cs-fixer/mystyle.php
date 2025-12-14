<?php

use ExtractorizeeFixers\MyStyleBracesFixer;
use ExtractorizeeFixers\MyStyleSpacesFixer;

$braces_fixer = new MyStyleBracesFixer();
$spaces_fixer = new MyStyleSpacesFixer();

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
;

return (new PhpCsFixer\Config())
    ->registerCustomFixers(
		[
			$braces_fixer,
			$spaces_fixer,
		])
    ->setRules(
		[
			"ExtractorizeeFixers/mystyle_braces" => true,
			"ExtractorizeeFixers/mystyle_spaces" => true,
		])
	->setUsingCache(false)
    ->setFinder($finder);