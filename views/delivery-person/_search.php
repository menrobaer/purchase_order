<?php

use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\DeliveryPersonSearch $model */

$form = ActiveForm::begin([
  'action' => ['index'],
  'method' => 'get',
  'options' => [
    'class' => 'd-flex gap-3 flex-wrap align-items-center',
    'data-pjax' => 1,
  ],
]);
?>

<div id="filterContainer" class="d-flex gap-3 flex-wrap">
  <?= $form
    ->field($model, 'status', [
      'options' => ['class' => 'd-flex flex-column filter-field'],
    ])
    ->dropDownList($model->getStatusList(), [
      'prompt' => Yii::t('app', 'all_status'),
      'class' => 'form-select has-select2',
      'onchange' => '$(this.form).trigger("submit")',
    ])
    ->label(Yii::t('app', 'status')) ?>
</div>

<div class="d-flex flex-column">
  <label class="control-label"><?= Yii::t('app', 'search') ?></label>
  <div class="search-box">
    <?= $form
      ->field($model, 'name', [
        'template' => '{input}',
        'options' => ['tag' => false],
      ])
      ->textInput([
        'class' => 'form-control ps-5',
        'placeholder' => Yii::t('app', 'search_delivery_persons'),
        'id' => 'searchDeliveryPersonList',
      ])
      ->label(false) ?>
    <i class="ri-search-line search-icon"></i>
  </div>
</div>

<?php ActiveForm::end(); ?>

<?php
$js = <<<JS
$(document).on('keyup', '#searchDeliveryPersonList', function() {
  var form = $(this).closest('form');
  clearTimeout(window.searchDeliveryPersonTimeout);
  window.searchDeliveryPersonTimeout = setTimeout(function() {
    form.trigger('submit');
  }, 500);
});
$(document).on('focus click', '#searchDeliveryPersonList', function() {
  $(this).select();
});
JS;
$this->registerJs($js);
?>