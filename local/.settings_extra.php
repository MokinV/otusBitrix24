<?php

return [
    'exception_handling' =>
        [
            'value' =>
                [
                    'debug' => true,
                    'handled_errors_types' => 4437,
                    'exception_errors_types' => 4437,
                    'ignore_silence' => false,
                    'assertion_throws_exception' => true,
                    'assertion_error_type' => 256,
                    'log' => [
                        //'class_name' => \App\Debug\Log::class,
                        'settings' => [
                            'file' => 'local/logs/exceptions.log',
                            'log_size' => 1000000,
                        ],
                    ],
                ],
            'readonly' => false,
        ],
    'composer' => [
        'value' => [
            //'config_path' => $_SERVER['DOCUMENT_ROOT'] . '/local/composer.json'
        ]
    ]
];
