<?php

return [
    'id' => 'cronoleo-ai-backend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'request' => [
            'enableCsrfValidation' => false,
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ]
        ],
        'response' => [
            'format' => yii\web\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
        ],
        'db' => require __DIR__ . '/db.php',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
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
    'params' => [
        'claudeApiKey' => getenv('CLAUDE_API_KEY') ?: 'your-claude-api-key-here',
        'claudeApiUrl' => 'https://api.anthropic.com/v1/messages',
    ],
];
