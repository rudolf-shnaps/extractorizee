<?php
$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
;

return (new PhpCsFixer\Config())
    ->setRules(
		[
			"@PSR12" => true,
			'braces_position'=>
				[
					'anonymous_classes_opening_brace'=>'next_line_unless_newline_at_signature_end',
					'anonymous_functions_opening_brace'=>'next_line_unless_newline_at_signature_end',
					'control_structures_opening_brace'=>'next_line_unless_newline_at_signature_end'
				],
			'control_structure_continuation_position'=>
				[
					'position'=>'next_line',
				],
			'not_operator_with_space'=>true,
			'return_type_declaration'=>
				[
					'space_before' => 'one',
				],
			'indentation_type' => true,
		])
	->setIndent("\t")
	->setUsingCache(false)
    ->setFinder($finder);