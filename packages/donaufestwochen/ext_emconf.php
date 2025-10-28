<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Donaufestwochen',
    'description' => '',
    'category' => 'templates',
    'constraints' => [
        'depends' => [
            'bootstrap_package' => '15.0.0-15.99.99',
        ],
        'conflicts' => [
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'Fhooe\\Donaufestwochen\\' => 'Classes',
        ],
    ],
    'state' => 'stable',
    'uploadfolder' => 0,
    'createDirs' => '',
    'clearCacheOnLoad' => 1,
    'author' => 'Christa Sattler',
    'author_email' => 's2410456027@fhooe.at',
    'author_company' => 'fhooe',
    'version' => '1.0.0',
];
