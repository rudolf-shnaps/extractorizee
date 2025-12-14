<?php

namespace ExtractorizeeFixers;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\FixerDefinition\CodeSample;
use PhpCsFixer\Tokenizer\Tokens;
use PhpCsFixer\Tokenizer\Token;

final class EqualToIndenticalFixer extends AbstractFixer
{
	private string $mode="";

	public function setMode(string $mode) : void
		{
			$this->mode=$mode;		
		}
	
	public function getName() : string
		{
			return "ExtractorizeeFixers/equal_to_indentical";
		}
	
    public function getDefinition(): FixerDefinition
		{
			return new FixerDefinition(
				'Replace == to ===.',
				[
					new CodeSample(
						"<?php if(1 == 1) echo \"1\";"
					),
					new CodeSample(
						"<?php if(1 != 2) echo \"1\";"
					),
				]
			);
		}

    public function isCandidate(Tokens $tokens): bool
		{
			return $tokens->isAnyTokenKindsFound([T_IS_EQUAL, T_IS_NOT_EQUAL]);
		}

    protected function applyFix(\SplFileInfo $file, Tokens $tokens): void
		{
			$check=[];

			foreach ($tokens as $index => $token)
				{
					if ($token->isGivenKind(T_IS_EQUAL))
						{
							if($this->mode === "check")
								{
									$prev=$tokens->getPrevMeaningfulToken($index);
									$next=$tokens->getNextMeaningfulToken($index);

									$check[]="{$tokens[$prev]->getContent()} {$token->getContent()} {$tokens[$next]->getContent()}";
								}
							if($this->mode === "replace")
								{
									$tokens[$index] = new Token([T_IS_IDENTICAL, '===']);
								}
						}
					if ($token->isGivenKind(T_IS_NOT_EQUAL))
						{
							if($this->mode === "check")
								{
									$prev=$tokens->getPrevMeaningfulToken($index);
									$next=$tokens->getNextMeaningfulToken($index);

									$check[]="{$tokens[$prev]->getContent()} {$token->getContent()} {$tokens[$next]->getContent()}";
								}
							if($this->mode === "replace")
								{
									$tokens[$index] = new Token([T_IS_NOT_IDENTICAL, '!==']);
								}
						}
				}

			if($this->mode === "check" && \count($check) > 0)
				{
					echo "\n\n";
					echo "***************************************\n";
					echo "*   {$file->getFilename()}\n";
					echo "***************************************\n\n";
					foreach($check as $v)
						{
							echo "{$v}\n";
						}
					echo "\n\n";
				}
		}
}