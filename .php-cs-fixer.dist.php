<?php

$finder = PhpCsFixer\Finder::create()
    ->in([__DIR__ . '/app'])
    ->exclude(['storage'])
;

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PSR12' => true,
        'array_syntax' => ['syntax' => 'short'],
        'single_quote' => true,
        'no_unused_imports' => true,
        'ordered_imports' => true,
        'no_trailing_whitespace' => true,
        'binary_operator_spaces' => [
            'operators' => ['=>' => 'align_single_space_minimal']
        ],
    ])
    ->setFinder($finder);
