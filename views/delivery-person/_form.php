<?php

use app\models\User;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\DeliveryPerson $model */
/** @var yii\widgets\ActiveForm $form */

$users = User::find()
  ->where(['status' => User::STATUS_ACTIVE])
  ->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])
  ->all();

$userOptions = [];
foreach ($users as $user) {
  $userOptions[$user->id] = trim($user->first_name . ' ' . $user->last_name) . ' (' . $user->username . ')';
}
?>

<div class="delivery-person-form">

  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'autofocus' => true]) ?>

  <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

  <?= $form->field($model, 'address')->textarea(['rows' => 3]) ?>

  <?= $form->field($model, 'user_id')->dropDownList($userOptions, [
    'prompt' => Yii::t('app', 'select_user'),
    'class' => 'form-select has-select2',
  ]) ?>

  <?= $form
    ->field($model, 'status', [
      'template' => '<label class="form-check-label">' . Yii::t('app', 'status') . '</label>
    <div class="form-check form-switch">{input}<label class="form-check-label">' . Yii::t('app', 'active') . '</label></div>{error}{hint}',
    ])
    ->checkbox(
      [
        'class' => 'form-check-input',
        'role' => 'switch',
        'label' => false,
      ],
      false,
    ) ?>

  <div class="d-flex mt-4 gap-3">
    <?= Html::button(Yii::t('app', 'cancel'), [
      'class' => 'btn btn-light px-5 rounded-pill',
      'id' => 'btn-dismiss-modal',
    ]) ?>
    <?= Html::submitButton(
      $model->isNewRecord ? Yii::t('app', 'save') : Yii::t('app', 'save_changes'),
      ['class' => 'btn btn-dark text-uppercase rounded-pill px-5'],
    ) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>