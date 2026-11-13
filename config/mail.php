<?php

$smtpHost = env('MAIL_HOST', 'smtp.mailgun.org');
$smtpUsername = env('MAIL_USERNAME');
$smtpPassword = env('MAIL_PASSWORD');

$awsRegion = env('AWS_DEFAULT_REGION', 'us-east-2');
$sesHost = env('MAIL_SES_HOST', "email-smtp.{$awsRegion}.amazonaws.com");
$sesUsername = env('MAIL_SES_USERNAME', env('MAIL_USERNAME'));
$sesPassword = env('MAIL_SES_PASSWORD', env('MAIL_PASSWORD'));

if (class_exists(\App\Support\SesSmtpCredentialsResolver::class)) {
    $resolvedSmtp = \App\Support\SesSmtpCredentialsResolver::resolve(
        $smtpHost,
        $smtpUsername,
        $smtpPassword,
        env('AWS_ACCESS_KEY_ID'),
        env('AWS_SECRET_ACCESS_KEY'),
        $awsRegion
    );
    $smtpUsername = $resolvedSmtp['username'];
    $smtpPassword = $resolvedSmtp['password'];

    $resolvedSes = \App\Support\SesSmtpCredentialsResolver::resolve(
        $sesHost,
        $sesUsername,
        $sesPassword,
        env('AWS_ACCESS_KEY_ID'),
        env('AWS_SECRET_ACCESS_KEY'),
        $awsRegion
    );
    $sesUsername = $resolvedSes['username'];
    $sesPassword = $resolvedSes['password'];
}

$hostingHost = env('MAIL_HOSTING_HOST', 'mail.disajcali.gov.co');
$hostingPort = (int) env('MAIL_HOSTING_PORT', 465);
$hostingEncryption = env('MAIL_HOSTING_ENCRYPTION', 'ssl');
$hostingUsername = env('MAIL_HOSTING_USERNAME', env('IMAP_USERNAME', 'informacion@disajcali.gov.co'));

$officeHost = env('MAIL_OFFICE365_HOST', env('MAIL_SECOND_HOST', 'smtp.office365.com'));
$officePort = (int) env('MAIL_OFFICE365_PORT', env('MAIL_SECOND_PORT', 587));
$officeEncryption = env('MAIL_OFFICE365_ENCRYPTION', env('MAIL_SECOND_ENCRYPTION', 'tls'));
$officeUsername = env('MAIL_OFFICE365_USERNAME', env('MAIL_SECOND_USERNAME'));
$officePassword = env('MAIL_OFFICE365_PASSWORD', env('MAIL_SECOND_PASSWORD'));

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send any email
    | messages sent by your application. Alternative mailers may be setup
    | and used as needed; however, this mailer will be used by default.
    |
    */

    'default' => env('MAIL_MAILER', 'smtp'),
    'archive_bcc' => env('MAIL_ARCHIVE_BCC'),
    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers to be used while
    | sending an e-mail. You will specify which one you are using for your
    | mailers below. You are free to add additional mailers as required.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses",
    |            "postmark", "log", "array", "failover"
    |
    */

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => $smtpHost,
            'port' => env('MAIL_PORT', 587),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'scheme' => strtolower((string) env('MAIL_ENCRYPTION', 'tls')) === 'ssl' ? 'smtps' : 'smtp',
            'username' => $smtpUsername,
            'password' => $smtpPassword,
            'timeout' => 15,
            'auth_mode' => null,
            'from' => [
                'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
                'name' => env('MAIL_FROM_NAME', 'SIRISCALI'),
            ],
            'force_from' => false,
        ],

        'amazon_ses' => [
            'transport' => 'smtp',
            'host' => $sesHost,
            'port' => (int) env('MAIL_SES_PORT', 587),
            'encryption' => env('MAIL_SES_ENCRYPTION', 'tls'),
            'scheme' => strtolower((string) env('MAIL_SES_ENCRYPTION', 'tls')) === 'ssl' ? 'smtps' : 'smtp',
            'username' => $sesUsername,
            'password' => $sesPassword,
            'timeout' => 15,
            'auth_mode' => null,
            'from' => [
                'address' => env('MAIL_SES_FROM_ADDRESS', env('MAIL_FROM_ADDRESS', 'informacion@disajcali.gov.co')),
                'name' => env('MAIL_SES_FROM_NAME', env('MAIL_FROM_NAME', 'SIRISCALI')),
            ],
            'force_from' => true,
            'proveedor' => 'amazon_ses',
        ],

        'hosting' => [
            'transport' => 'smtp',
            'host' => $hostingHost,
            'port' => $hostingPort,
            'encryption' => $hostingEncryption,
            'scheme' => strtolower((string) $hostingEncryption) === 'ssl' ? 'smtps' : 'smtp',
            'username' => $hostingUsername,
            'password' => env('MAIL_HOSTING_PASSWORD', env('IMAP_PASSWORD')),
            'timeout' => 15,
            'auth_mode' => null,
            'from' => [
                'address' => env('MAIL_HOSTING_FROM_ADDRESS', $hostingUsername ?: env('MAIL_FROM_ADDRESS')),
                'name' => env('MAIL_HOSTING_FROM_NAME', env('MAIL_FROM_NAME', 'SIRISCALI')),
            ],
            'force_from' => true,
            'proveedor' => 'hosting',
        ],

        'office365' => [
            'transport' => 'smtp',
            'host' => $officeHost,
            'port' => $officePort,
            'encryption' => $officeEncryption,
            'scheme' => strtolower((string) $officeEncryption) === 'ssl' ? 'smtps' : 'smtp',
            'username' => $officeUsername,
            'password' => $officePassword,
            'timeout' => 15,
            'auth_mode' => null,
            'from' => [
                'address' => env('MAIL_OFFICE365_FROM_ADDRESS', env('MAIL_SECOND_FROM_ADDRESS', $officeUsername)),
                'name' => env('MAIL_OFFICE365_FROM_NAME', env('MAIL_SECOND_FROM_NAME', env('MAIL_FROM_NAME', 'SIRISCALI'))),
            ],
            'force_from' => true,
            'proveedor' => 'office365',
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'mailgun' => [
            'transport' => 'mailgun',
        ],

        'postmark' => [
            'transport' => 'postmark',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -t -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all e-mails sent by your application to be sent from
    | the same address. Here, you may specify a name and address that is
    | used globally for all e-mails that are sent by your application.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    |
    | If you are using Markdown based email rendering, you may configure your
    | theme and component paths here, allowing you to customize the design
    | of the emails. Or, you may simply stick with the Laravel defaults!
    |
    */

    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],

];
