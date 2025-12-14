<?php

namespace ExtractorizeeFixers;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\FixerDefinition\CodeSample;
use PhpCsFixer\Tokenizer\Tokens;
use PhpCsFixer\Tokenizer\Token;

final class MyStyleBracesFixer extends AbstractFixer
{	
	public function getName() : string
		{
			return "ExtractorizeeFixers/mystyle_braces";
		}
	
    public function getDefinition(): FixerDefinition
		{
			return new FixerDefinition(
				'add indents',
				[
					new CodeSample(
						"<?php\nfunction func()\n{\n\$a=1;\n}"
					),
				]
			);
		}

    public function isCandidate(Tokens $tokens): bool
		{
			return $tokens->isAnyTokenKindsFound(["{"]);
		}

    protected function applyFix(\SplFileInfo $file, Tokens $tokens): void
		{
			$can_start=false;
			$brace_level=0;
			$add=[];
			$ext=0;

			foreach ($tokens as $index => $token)
				{
					if($token->equals("{"))
						{
							if($can_start === false)
								{
									$can_start = $this->canStart($tokens, $index);
								}
							if($can_start)
								{
									$brace_level++;
								}
						}
					if($token->equals("}"))
						{
							$brace_level--;
							if($brace_level <= 0)
								{
									$brace_level=0;
									$can_start=false;
								}
						}
					if($brace_level > 0)
						{
							if($token->equals("{"))
								{
									$add[] = [($index) + $ext, "\t"];
									$ext++;
								}
							elseif($token->isWhitespace() && strpos($token->getContent(), "\n") !== false)
								{
									$add[] = [($index + 1) + $ext, str_repeat("\t", $brace_level)];
									$ext++;
								}
							else
								{
									continue;
								}
						}
				}
			foreach($add as $data)
				{
					$tokens->insertAt($data[0], new Token($data[1]));
				}
		}
	
	private function canStart(Tokens $tokens, $index) : bool|null
		{
			$minus=1;
			do
				{
					$prev = null;
					if($minus <= $index)
						{
							$prev=$tokens[$index-$minus];

							if($prev->equals("}") || $prev->equals("{")) return true;
							if($prev->isGivenKind([T_CLASS, T_INTERFACE, T_TRAIT])) return false;

							$minus++;
						}
				} while($prev !== null);
			
			return true;
		}
}