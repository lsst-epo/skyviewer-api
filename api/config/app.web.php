<?php

use craft\helpers\App;
use craft\helpers\MailerHelper;
use craft\mail\transportadapters\Smtp;

return [
    'components' => [
        'session' => function() {
            // Get the default component config:
            $config = craft\helpers\App::sessionConfig();

            // Replace component class:
            $config['class'] = yii\redis\Session::class;

            // Define additional properties:
            $config['redis'] = [
                'class' => yii\redis\Connection::class,
                'hostname' => App::env('REDIS_HOSTNAME') ?: 'localhost',
                'port' => App::env('REDIS_PORT') ?: 6378,
                'password' => App::env('REDIS_PASSWORD') ?: null,
                'database' => App::env('REDIS_CRAFT_DB') ?: 0,
                'useSSL' => App::env('REDIS_USE_SSL'),
                'contextOptions' => [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ]
                ]
            ];

            // Return the initialized component:
            return Craft::createObject($config);
        },
        'mailer' => function () {
            $config = App::mailerConfig();

            $adapter = MailerHelper::createTransportAdapter(
                Smtp::class,
                [
                    'host' => App::env('EMAIL_SMTP_HOST_NAME'),
                    'port' => App::env('EMAIL_SMTP_PORT'),
                    'encryptionMethod' => 'tls',
                    'useAuthentication' => false
                ]
            );

            $config['transport'] = $adapter->defineTransport();

            return Craft::createObject($config);
        }
    ],
];

?>