<?php

declare(strict_types=1);

use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;
use PhpCsFixerCustomFixers\Fixer\ConstructorEmptyBracesFixer;
use PhpCsFixerCustomFixers\Fixer\NoPhpStormGeneratedCommentFixer;
use PhpCsFixerCustomFixers\Fixer\NoUselessDoctrineRepositoryCommentFixer;
use PhpCsFixerCustomFixers\Fixer\NoUselessParenthesisFixer;
use PhpCsFixerCustomFixers\Fixers;

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__ . '/src')
    ->exclude(['vendor', 'var', 'node_modules', 'tests']);

$config = new PhpCsFixer\Config();

return $config
    ->setParallelConfig(ParallelConfigFactory::detect())
    ->setRiskyAllowed(true)
    ->registerCustomFixers(new Fixers())
    ->setRules([
        '@DoctrineAnnotation' => true,
        '@Symfony' => true,
        'array_indentation' => true,
        'array_push' => true,
        'binary_operator_spaces' => true,
        'cast_spaces' => true,
        'clean_namespace' => true,
        'combine_consecutive_issets' => true,
        'combine_consecutive_unsets' => true,
        'concat_space' => [
            'spacing' => 'one',
        ],
        'control_structure_continuation_position' => true,
        'declare_parentheses' => true,
        'dir_constant' => true,
        'escape_implicit_backslashes' => true,
        'explicit_string_variable' => true,
        'fully_qualified_strict_types' => true,
        'function_to_constant' => true,
        'function_typehint_space' => true,
        'global_namespace_import' => [
            'import_classes' => true,
            'import_constants' => true,
            'import_functions' => true,
        ],
        'implode_call' => true,
        'is_null' => true,
        'linebreak_after_opening_tag' => true,
        'method_argument_space' => [
            'on_multiline' => 'ignore',
            'keep_multiple_spaces_after_comma' => false,
        ],
        'method_chaining_indentation' => true,
        'modernize_types_casting' => true,
        'multiline_whitespace_before_semicolons' => false,
        'native_constant_invocation' => true,
        'native_function_casing' => true,
        'native_function_invocation' => [
            'include' => ['@compiler_optimized', '@internal'],
            'scope' => 'namespaced',
            'strict' => true,
        ],
        'native_function_type_declaration_casing' => true,
        'no_empty_statement' => true,
        'no_leading_namespace_whitespace' => true,
        'no_multiline_whitespace_around_double_arrow' => true,
        'no_short_bool_cast' => true,
        'no_singleline_whitespace_before_semicolons' => false,
        'no_spaces_around_offset' => true,
        'no_trailing_comma_in_singleline_array' => true,
        'no_unset_cast' => true,
        'no_unused_imports' => true,
        'no_useless_return' => true,
        'object_operator_without_whitespace' => true,
        'php_unit_method_casing' => false,
        'return_assignment' => true,
        'semicolon_after_instruction' => true,
        'simplified_if_return' => false,
        'single_quote' => true,
        'single_space_after_construct' => true,
        'standardize_not_equals' => true,
        'trim_array_spaces' => true,
        'unary_operator_spaces' => true,
        'ordered_class_elements' => [
            'order' => [
                'use_trait',
                'constant_public',
                'constant_protected',
                'constant_private',
                'property_public',
                'property_protected',
                'property_private',
                'construct',
                'destruct',
                'magic',
                'case',
                'method_public',
                'method_protected',
                'method_private',
                'phpunit',
            ],
            'sort_algorithm' => 'alpha',
        ],
        'ordered_imports' => [
            'sort_algorithm' => 'alpha',
            'imports_order' => [
                'class',
                'function',
                'const',
            ],
        ],
        'phpdoc_to_comment' => false,
        'trailing_comma_in_multiline' => [
            'elements' => [
                'arguments',
                'arrays',
                'parameters',
            ],
        ],
        'yoda_style' => [
            'equal' => false,
            'identical' => false,
            'less_and_greater' => false,
        ],
        ConstructorEmptyBracesFixer::name() => true,
        NoPhpStormGeneratedCommentFixer::name() => true,
        NoUselessDoctrineRepositoryCommentFixer::name() => true,
        NoUselessParenthesisFixer::name() => true,
    ])
    ->setFinder($finder);
