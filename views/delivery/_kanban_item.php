<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Invoice $invoice */
/** @var bool $allowEdit */

$allowEdit = $allowEdit ?? false;
$canAddPayment =
  $invoice->balance_amount > 0 &&
  $invoice->status != \app\models\Invoice::STATUS_CANCELLED;
?>

<div class="kanban-item" draggable="true" data-id="<?= $invoice->id ?>">
  <div class="d-flex justify-content-between align-items-center">
    <a href="#" class="kanban-item-code" onclick="return false;"><?= Html::encode($invoice->code) ?></a>
    <span class="kanban-item-amount"><?= Yii::$app->utils->khrFormat($invoice->grand_total) ?></span>
  </div>
  <div class="d-flex justify-content-between align-items-center mt-1">
    <div class="kanban-item-customer"><i class="ri-user-line me-1"></i><?= Html::encode($invoice->customer ? $invoice->customer->name : 'N/A') ?></div>
    <div class="kanban-item-date"><?= Yii::$app->utils::date($invoice->date) ?></div>
  </div>
  <?php if ($invoice->deliveryPerson): ?>
    <div class="kanban-item-delivery"><i class="ri-truck-line me-1"></i><?= Html::encode($invoice->deliveryPerson->name) ?></div>
  <?php endif; ?>
  <div class="kanban-item-actions">
    <button
      type="button"
      class="btn btn-sm btn-outline-info"
      data-bs-toggle="modal"
      data-bs-target="#modal-invoice"
      data-title="<?= Yii::t('app', 'view_invoice') ?>"
      data-url="<?= Url::to(['invoice/view', 'id' => $invoice->id, 'type' => 'modal']) ?>"
      title="<?= Yii::t('app', 'view') ?>">
      <i class="ri-eye-line me-1"></i><?= Yii::t('app', 'view') ?>
    </button>

    <?php if ($canAddPayment): ?>
      <button
        type="button"
        class="btn btn-sm btn-outline-success"
        data-bs-toggle="modal"
        data-bs-target="#modal-invoice"
        data-title="<?= Yii::t('app', 'record_payment') . ': ' . Html::encode($invoice->code) ?>"
        data-url="<?= Url::to(['invoice/add-payment', 'id' => $invoice->id, 'type' => 'modal']) ?>"
        title="<?= Yii::t('app', 'record_payment') ?>">
        <i class="ri-money-dollar-circle-line me-1"></i><?= Yii::t('app', 'record_payment') ?>
      </button>
    <?php endif; ?>

    <?php if ($allowEdit): ?>
      <button
        type="button"
        class="btn btn-sm btn-outline-primary"
        data-bs-toggle="modal"
        data-bs-target="#modal-invoice"
        data-title="<?= Yii::t('app', 'update_invoice') . ': ' . Html::encode($invoice->code) ?>"
        data-url="<?= Url::to(['invoice/update', 'id' => $invoice->id, 'type' => 'modal']) ?>"
        title="<?= Yii::t('app', 'edit') ?>">
        <i class="ri-pencil-line me-1"></i><?= Yii::t('app', 'edit') ?>
      </button>
    <?php endif; ?>
  </div>
</div>