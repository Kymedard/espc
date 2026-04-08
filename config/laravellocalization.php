<?php

return [
    'supportedLocales' => [
        'fr' => [
            'name'        => 'Français',
            'script'      => 'Latn',
            'native'      => 'Français',
            'regional'    => 'fr_FR',
            'flag'        => 'fr',
            'url_prefix'  => 'fr',
        ],
        'en' => [
            'name'        => 'English',
            'script'      => 'Latn',
            'native'      => 'English',
            'regional'    => 'en_US',
            'flag'        => 'us',
            'url_prefix'  => 'en',
        ],
    ],
    'useAcceptLanguageHeader' => true,
    'hideDefaultLocaleInURL' => true,
    'localesOrder' => ['fr', 'en'],
    'localesMapping' => [],
    'urlsIgnored' => [
        'nova*',
        'telescope*',
        'horizon*',
        'api*',
        'sanctum*',
    ],
    'localesPartial' => [],
    'https' => false,
    'https_force_redirect' => true,
    'https_force_redirect_status_code' => 301,
];
