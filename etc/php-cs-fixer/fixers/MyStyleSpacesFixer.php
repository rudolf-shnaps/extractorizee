<?php

namespace ExtractorizeeFixers;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\FixerDefinition\CodeSample;
use PhpCsFixer\Tokenizer\Tokens;
use PhpCsFixer\Tokenizer\Token;

final class MyStyleSpacesFixer extends AbstractFixer
{	
	public function getName() : string
		{
			return "ExtractorizeeFixers/mystyle_spaces";
		}
	
    public function getDefinition(): FixerDefinition
		{
			return new FixerDefinition(
				'add indents',
				[
					new CodeSample(
						"<?php
						if (\$a)
							{
								foreach (\$a as \$b)
									{
										echo \"{\$b}\";
									}
							}
						"
					),
				]
			);
		}

    public function isCandidate(Tokens $tokens): bool
		{
			return $tokens->isAnyTokenKindsFound([T_IF, T_ELSEIF, T_WHILE, T_FOR, T_FOREACH, T_SWITCH, T_CATCH]);
		}

    protected function applyFix(\SplFileInfo $file, Tokens $tokens): void
		{
			$remove=[];

			foreach($tokens as $index => $token)
				{
					$token->isWhitespace();
					if(\in_array($token->getId(), [T_IF, T_ELSEIF, T_WHILE, T_FOR, T_FOREACH, T_SWITCH, T_CATCH]))
						{
							if($tokens[$index + 1]->isWhitespace() && $tokens[$index + 1]->getContent() === " ")
								{
									$remove[]=$index+1;
								}
						}
				}
			foreach($remove as $index)
				{
					$tokens->clearAt($index);
				}
		}
}