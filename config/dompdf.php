<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mode de débogage
    |--------------------------------------------------------------------------
    | Active la sortie de débogage HTML/DOM de DomPDF (à désactiver en prod).
    */

    'debug' => (bool) env('DOMPDF_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Activation des fonctionnalités
    |--------------------------------------------------------------------------
    */

    'enable_remote' => (bool) env('DOMPDF_ENABLE_REMOTE', false),

    'enable_html5_parser' => true,

    'enable_font_subsetting' => true,

    'enable_javascript' => false,

    /*
    |--------------------------------------------------------------------------
    | Police par défaut
    |--------------------------------------------------------------------------
    | Déjavu Sans couvre l'ensemble des caractères latins accentués (français).
    */

    'default_font' => env('DOMPDF_DEFAULT_FONT', 'dejavu sans'),

    'font_dir' => storage_path('fonts'),

    'font_cache' => storage_path('fonts/cache'),

    'temp_dir' => storage_path('framework/cache/dompdf'),

    /*
    |--------------------------------------------------------------------------
    | Chroot (répertoires autorisés)
    |--------------------------------------------------------------------------
    | Limite l'accès aux fichiers pour des raisons de sécurité.
    */

    'chroot' => realpath(base_path()),

    /*
    |--------------------------------------------------------------------------
    | Format papier et orientation par défaut
    |--------------------------------------------------------------------------
    */

    'default_paper_size' => env('DOMPDF_DEFAULT_PAPER_SIZE', 'a4'),

    'default_paper_orientation' => env('DOMPDF_DEFAULT_PAPER_ORIENTATION', 'portrait'),

    /*
    |--------------------------------------------------------------------------
    | Modes de rendu
    |--------------------------------------------------------------------------
    */

    'isPhpEnabled' => (bool) env('DOMPDF_ENABLE_PHP', true),

    'isRemoteEnabled' => (bool) env('DOMPDF_ENABLE_REMOTE', false),

    'isFontSubsettingEnabled' => (bool) env('DOMPDF_ENABLE_FONT_SUBSETTING', true),

    'isHtml5ParserEnabled' => true,

    'isJavascriptEnabled' => false,

    /*
    |--------------------------------------------------------------------------
    | Marge (px) lors du rendu HTML
    |--------------------------------------------------------------------------
    */

    'dpi' => (int) env('DOMPDF_DPI', 96),

];
