<?php

$defaultPublicHtml = realpath(base_path('../public_html')) ?: base_path('../public_html');
$publicHtmlRoot = rtrim((string) env('PUBLIC_HTML_PATH', $defaultPublicHtml), '/\\');

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Por defecto apunta a "public_html" (carpeta externa al proyecto donde
    | residen video, img, Escalafon, Documentos, reportes y demás módulos).
    |
    */

    'default' => env('FILESYSTEM_DISK', env('FILESYSTEM_DRIVER', 'public_html')),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    */

    'disks' => [

        'public_html' => [
            'driver'     => 'local',
            'root'       => $publicHtmlRoot,
            'url'        => rtrim((string) env('APP_URL'), '/'),
            'visibility' => 'public',
        ],

        'local' => [
            'driver'     => 'local',
            'root'       => $publicHtmlRoot . '/img',
            'url'        => rtrim((string) env('APP_URL'), '/') . '/img',
            'visibility' => 'public',
        ],

        'reparto' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Reparto',
        ],

        'soportes' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Soportes',
        ],

        'circulares' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Circulares',
        ],

        'videos' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/video',
            'url'    => rtrim((string) env('APP_URL'), '/') . '/video',
        ],

        'clasificados' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Clasificados',
        ],

        'siniestros' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Siniestros',
        ],

        'teletrabajo' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Teletrabajo',
        ],

        'solicitudes' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Solicitudes',
        ],

        'tanqueo' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Tanqueo',
        ],

        'remoto' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/SoportesRemoto',
        ],

        'fichaRemision' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/fichaRemision',
        ],

        'fichapreliminar' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/fichaPreliminar',
        ],

        'biometria' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Biometria',
        ],

        'ArchivoJudicial' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/IngresoArchivoJudicial',
        ],

        'RecursosHumanos' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/RecursosHumanos',
        ],

        'FotosCarnet' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/img/carnet',
            'url'    => rtrim((string) env('APP_URL'), '/') . '/img/carnet',
        ],

        'Escalafon' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/Escalafon',
        ],

        'Votos' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/img/Votos',
            'url'    => rtrim((string) env('APP_URL'), '/') . '/img/Votos',
        ],

        'VigilanciaJudicial' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/VigilanciaJudicial',
        ],

        'Reportes' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/reportes',
            'url'    => rtrim((string) env('APP_URL'), '/') . '/reportes',
        ],

        'backups' => [
            'driver' => 'local',
            'root'   => base_path('../backups'),
        ],

        'public' => [
            'driver'     => 'local',
            'root'       => $publicHtmlRoot,
            'url'        => rtrim((string) env('APP_URL'), '/'),
            'visibility' => 'public',
        ],

        'dispositivos' => [
            'driver'     => 'local',
            'root'       => $publicHtmlRoot . '/img/dispositivos',
            'url'        => rtrim((string) env('APP_URL'), '/') . '/img/dispositivos',
            'visibility' => 'public',
        ],

        'supervisionContrato' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/supervisioncontrato',
        ],

        'contratista' => [
            'driver' => 'local',
            'root'   => $publicHtmlRoot . '/contratista',
            'url'    => rtrim((string) env('APP_URL'), '/') . '/contratista',
        ],

        's3' => [
            'driver'                  => 's3',
            'key'                     => env('AWS_ACCESS_KEY_ID'),
            'secret'                  => env('AWS_SECRET_ACCESS_KEY'),
            'region'                  => env('AWS_DEFAULT_REGION'),
            'bucket'                  => env('AWS_BUCKET'),
            'url'                     => env('AWS_URL'),
            'endpoint'                => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        ],

        'azure' => [
            'driver'            => 'azure',
            'sasToken'          => env('AZURE_STORAGE_SAS_TOKEN'),
            'container'         => env('AZURE_STORAGE_CONTAINER'),
            'url'               => env('AZURE_STORAGE_URL'),
            'prefix'            => null,
            'connection_string' => env('AZURE_STORAGE_CONNECTION_STRING'),
            'retry'             => [
                'tries'    => 3,
                'interval' => 500,
                'increase' => 'exponential',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
