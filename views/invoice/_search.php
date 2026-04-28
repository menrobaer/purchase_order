<?php

use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\InvoiceSearch $model */
/** @var array $customers */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="invoice-search">

  <?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
    'options' => [
      'class' => 'd-flex gap-3 flex-wrap align-items-center',
      'data-pjax' => 1,
    ],
  ]); ?>

  <div id="filterContainer" class="d-flex gap-3 flex-wrap">
    <?= $form
      ->field($model, 'customer_id', [
        'options' => ['class' => 'd-flex flex-column filter-field'],
      ])
      ->dropDownList($customers, [
        'prompt' => Yii::t('app', 'all_status'),
        'class' => 'form-select has-select2',
        'onchange' => '$(this.form).trigger("submit")',
      ])
      ->label(Yii::t('app', 'customer')) ?>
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
    <label class="control-label" for="searchInvoiceList"><?= Yii::t('app', 'search') ?></label>
    <div class="search-box">
      <?= $form
        ->field($model, 'globalSearch', [
          'template' => '{input}',
          'options' => ['tag' => false],
        ])
        ->textInput([
          'class' => 'form-control ps-5',
          'placeholder' => Yii::t('app', 'search_invoices'),
          'id' => 'searchInvoiceList',
        ])
        ->label(false) ?>
      <i class="ri-search-line search-icon"></i>
    </div>
  </div>
  <?php ActiveForm::end(); ?>

</div>

<?php
$js = <<<JS
$(document).on('keyup', '#searchInvoiceList', function() {
  var form = $(this).closest('form');
  clearTimeout(window.searchInvoiceTimeout);
  window.searchInvoiceTimeout = setTimeout(function() {
    form.trigger('submit');
  }, 500);
});
JS;
$this->registerJs($js);


?>