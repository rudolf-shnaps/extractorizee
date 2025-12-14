<?php

namespace ExtractorizeeFixers;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\FixerDefinition\CodeSample;
use PhpCsFixer\Tokenizer\Tokens;
use PhpCsFixer\Tokenizer\Token;
use PhpCsFixer\Tokenizer\Analyzer\FunctionsAnalyzer;

final class BackSlashesFixer extends AbstractFixer
{
	private string $mode="";

	public function setMode(string $mode) : void
		{
			$this->mode=$mode;		
		}
	
	public function getName() : string
		{
			return "ExtractorizeeFixers/back_slashes";
		}
	
    public function getDefinition(): FixerDefinition
		{
			return new FixerDefinition(
				'Remove or add a backslash before global function.',
				[
					new CodeSample(
						"<?php count([1,2,3]);"
					),
				]
			);
		}

    public function isCandidate(Tokens $tokens): bool
		{
			return $tokens->isTokenKindFound(T_STRING);
		}

    protected function applyFix(\SplFileInfo $file, Tokens $tokens): void
		{
			$check=[];
			$add=[];
			$add_check=[];
			$remove=[];
			$remove_check=[];
			$ext=0;

			foreach ($tokens as $index => $token)
				{
					if (!$token->isGivenKind(T_STRING)) { continue; }

					// узнаем - это глобальная функция или нет
					$is_global=(new FunctionsAnalyzer())->isGlobalFunctionCall($tokens, $index);

					// узнаем индекс предыдущего токена
					$prev=$tokens->getPrevMeaningfulToken($index);

					// узнаем - есть обратный слэш перед функцией
					$is_backslash=null;
					if($is_global)
						{
							if($prev !== null)
								{
									$is_backslash=$tokens[$prev]->getContent() === "\\" ? true : false;
								}
						}

					if($is_global && $is_backslash === true && $this->mode === "remove")
						{
							// при удалении индекс не смещается
							$remove[] = $prev;
						}
					if($is_global && $is_backslash === true && $this->mode === "remove_check")
						{
							$remove_check[$token->getContent()]=1;
						}

					if($is_global && $is_backslash === false && $this->mode === "add")
						{
							// при добавлении индекс накопительно смещается на 1 с каждым добавлением
							$add[] = $index + $ext;
							$ext++;
						}
					if($is_global && $is_backslash === false && $this->mode === "add_check")
						{
							$add_check[$token->getContent()]=1;
						}
				}
			
			if($this->mode === "add" && \count($add) > 0)
				{
					foreach($add as $index)
						{
							$tokens->insertAt($index, new Token("\\"));
						}
				}
			if($this->mode === "remove" && \count($remove) > 0)
				{
					foreach($remove as $index)
						{
							$tokens->clearAt($index);
						}
				}
			
			if($this->mode === "add_check") $check = $add_check;
			if($this->mode === "remove_check") $check = $remove_check;
			if(\count($check) > 0)
				{
					echo "\n\n";
					echo "***************************************\n";
					echo "*   {$file->getFilename()}\n";
					echo "***************************************\n\n";
					foreach($check as $k=>$v)
						{
							echo "{$k}\n";
						}
					echo "\n\n";
				}
		}
}