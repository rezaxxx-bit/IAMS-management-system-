<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Exports Settings
    |--------------------------------------------------------------------------
    */
    'exports' => [
        'chunk_size' => 1000,
        'pre_calculate_formulas' => false,
        'csv' => [
            'delimiter' => ',',
            'enclosure' => '"',
            'line_ending' => PHP_EOL,
            'use_bom' => false,
            'include_separator_line' => false,
            'excel_compatibility' => false,
        ],
    ],

    // ... pengaturan lainnya biasanya ada di bawah sini
];