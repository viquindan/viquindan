<?php

return [
    'id' => 'cronoleo-ai-backend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'your-secret-validation-key-here',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ]
        ],
        'response' => [
            'charset' => 'UTF-8',
        ],
        'session' => [
            'class' => 'yii\web\Session',
            'name' => 'cronoleo-session',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
            'loginUrl' => ['site/login'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'db' => require __DIR__ . '/db.php',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                '' => 'site/index',
                'login' => 'site/login',
                'logout' => 'site/logout',
                'POST api/course/quick-search' => 'course/quick-search',
                'POST api/course/create' => 'course/create',
                'GET api/course/<id:\d+>' => 'course/view',
                'GET api/course/continue/<id:\d+>' => 'course/continue',
                'POST api/exercises/generate' => 'exercise/generate',
                'GET api/exercises/standard-test/<id:\d+>' => 'exercise/standard-test',
                'POST api/exercises/submit' => 'exercise/submit',
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
    ],
    'params' => require __DIR__ . '/params.php',
];
