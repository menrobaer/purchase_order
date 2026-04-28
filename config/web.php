<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$baseUrl = str_replace('/web', '', (new \yii\web\Request())->getBaseUrl());
$config = [
  'id' => 'purchase-order',
  'name' => 'VIP Purchase Order',
  'basePath' => dirname(__DIR__),
  'bootstrap' => ['log'],
  'language' => 'km-KH',
  'timeZone' => 'Asia/Phnom_Penh',
  'on beforeRequest' => static function () use ($params) {
    $language = Yii::$app->session->get('language', 'km-KH');
    $allowedLanguages = array_keys($params['appLanguages'] ?? ['km-KH' => 'Khmer']);

    if (!in_array($language, $allowedLanguages, true)) {
      $language = 'km-KH';
    }

    Yii::$app->language = $language;
  },
  'aliases' => [
    '@bower' => '@vendor/bower-asset',
    '@npm' => '@vendor/npm-asset',
  ],
  'components' => [
    'utils' => [
      'class' => 'app\components\Utils',
    ],
    'request' => [
      // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
      'cookieValidationKey' => 'purchase-order-mgG_03qcoAV5W1d6W8xvJ7giJSbXsXNM',
      'baseUrl' => $baseUrl,
    ],
    'cache' => [
      'class' => 'yii\caching\FileCache',
    ],
    'user' => [
      'identityClass' => 'app\models\User',
      'enableAutoLogin' => true,
    ],
    'errorHandler' => [
      'errorAction' => 'site/error',
    ],
    'mailer' => [
      'class' => \yii\symfonymailer\Mailer::class,
      'viewPath' => '@app/mail',
      // send all mails to a file by default.
      'useFileTransport' => true,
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
    'db' => $db,
    'i18n' => [
      'translations' => [
        'app' => [
          'class' => 'yii\i18n\PhpMessageSource',
          'basePath' => '@app/languages',
          // Keep sourceLanguage different from runtime locales so key-based messages
          // are resolved via languages/{locale}/app.php for both en-US and km-KH.
          'sourceLanguage' => 'en',
        ],
      ],
    ],
    'urlManager' => [
      'baseUrl' => $baseUrl,
      'enablePrettyUrl' => true,
      'showScriptName' => false,
      'rules' => [],
    ],
  ],
  'as access' => [
    'class' => 'yii\filters\AccessControl',
    'except' => ['site/login', 'site/error', 'delivery-portal/login', 'prepared-portal/login'],
    'rules' => [
      [
        'allow' => true,
        'roles' => ['@'],
      ],
    ],
  ],
  'params' => $params,
];

if (YII_ENV_DEV) {
  // configuration adjustments for 'dev' environment
  // $config['bootstrap'][] = 'debug';
  $config['modules']['debug'] = [
    'class' => 'yii\debug\Module',
    // uncomment the following to add your IP if you are not connecting from localhost.
    //'allowedIPs' => ['127.0.0.1', '::1'],
  ];

  $config['bootstrap'][] = 'gii';
  $config['modules']['gii'] = [
    'class' => 'yii\gii\Module',
    // uncomment the following to add your IP if you are not connecting from localhost.
    //'allowedIPs' => ['127.0.0.1', '::1'],
  ];
}

return $config;
