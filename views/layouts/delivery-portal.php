<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Html;
use yii\helpers\Url;

AppAsset::register($this);
$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => 'UTF-8'], 'charset');
$this->registerMetaTag([
  'name' => 'viewport',
  'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no',
]);
$this->registerLinkTag([
  'rel' => 'icon',
  'type' => 'image/x-icon',
  'href' => Yii::getAlias('@web/images/favicon.ico'),
]);
?>
<?php $this->beginPage(); ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
  <title><?= Html::encode($this->title) ?></title>
  <script src="<?= Yii::getAlias('@web/js/layout.js') ?>"></script>
  <?php $this->head(); ?>
</head>

<body class="bg-light">
  <?php $this->beginBody(); ?>

  <div class="min-vh-100 d-flex flex-column">
    <header class="bg-white border-bottom sticky-top">
      <div class="container py-2 d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-semibold"><?= Yii::t('app', 'delivery_portal') ?></div>
          <small class="text-muted"><?= Html::encode(Yii::$app->name) ?></small>
        </div>
        <?= Html::beginForm(Url::to(['delivery-portal/logout']), 'post', ['class' => 'm-0']) ?>
        <?= Html::submitButton(Yii::t('app', 'logout'), [
          'class' => 'btn btn-outline-danger btn-sm rounded-pill px-3',
        ]) ?>
        <?= Html::endForm() ?>
      </div>
    </header>

    <main class="flex-grow-1">
      <div class="container py-3">
        <?php if (Yii::$app->session->hasFlash('success')): ?>
          <div class="alert alert-success py-2 mb-3">
            <?= Html::encode(Yii::$app->session->getFlash('success')) ?>
          </div>
        <?php endif; ?>
        <?php if (Yii::$app->session->hasFlash('warning')): ?>
          <div class="alert alert-warning py-2 mb-3">
            <?= Html::encode(Yii::$app->session->getFlash('warning')) ?>
          </div>
        <?php endif; ?>

        <?= $content ?>
      </div>
    </main>
  </div>

  <?php $this->endBody(); ?>
</body>

</html>
<?php $this->endPage(); ?>