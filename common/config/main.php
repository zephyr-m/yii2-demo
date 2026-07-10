<?php

declare(strict_types=1);

return [
    'language' => 'ru-RU',
    'sourceLanguage' => 'en-US',
    'container' => [
        'singletons' => [
            \common\components\PhoneNormalizerInterface::class => \common\components\PhoneNormalizer::class,
        ],
    ],
    'bootstrap' => [
        \common\bootstrap\MailerBootstrap::class,
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'formatter' => [
            'datetimeFormat' => 'php:d.m.Y H:i',
        ],
        'crm' => [
            'class' => \common\services\crm\CrmService::class,
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => \yii\i18n\PhpMessageSource::class,
                    'basePath' => '@common/messages',
                ],
            ],
        ],
    ],
];
