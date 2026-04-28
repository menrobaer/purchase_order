<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'delivery_portal_sign_in');
?>

<div class="row justify-content-center">
  <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
    <div class="card mt-4 shadow-sm border-0">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <h5 class="text-primary mb-1"><?= Yii::t('app', 'delivery_portal_sign_in') ?></h5>
          <p class="text-muted mb-0 small"><?= Yii::t('app', 'delivery_portal_login_subtitle') ?></p>
        </div>

        <?php $form = ActiveForm::begin([
          'id' => 'delivery-portal-login-form',
          'options' => [
            'autocomplete' => 'off',
          ],
        ]); ?>

        <?= $form->field($model, 'username')
          ->textInput([
            'placeholder' => Yii::t('app', 'enter_username'),
            'autofocus' => true,
            'autocomplete' => 'off',
          ])
          ->label(Yii::t('app', 'username')) ?>

        <?= $form->field($model, 'password')
          ->passwordInput([
            'placeholder' => Yii::t('app', 'enter_password'),
            'autocomplete' => 'off',
          ])
          ->label(Yii::t('app', 'password')) ?>

        <?= $form->field($model, 'rememberMe')->checkbox([
          'label' => Yii::t('app', 'remember_me'),
        ]) ?>

        <div class="mt-3 d-grid">
          <?= Html::submitButton(Yii::t('app', 'sign_in'), [
            'class' => 'btn btn-success btn-lg',
            'name' => 'login-button',
          ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
      </div>
    </div>
  </div>
</div>