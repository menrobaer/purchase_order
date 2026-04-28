<?php

/** @var yii\web\View $this */
/** @var app\models\Invoice $invoice */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'invoice_preparation') . ': ' . $invoice->code;
$utils = Yii::$app->utils;

$totalItems = count($invoice->items);
$checkedItems = 0;
foreach ($invoice->items as $it) {
  $checkedItems += (int) $it->prepared_checked;
}
$percent = $totalItems > 0 ? (int) round(($checkedItems / $totalItems) * 100) : 0;
?>

<div class="mb-3">
  <a href="<?= Url::to(['index']) ?>" class="btn btn-light border rounded-pill px-4">
    <i class="ri-arrow-left-line"></i> <?= Yii::t('app', 'back') ?>
  </a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start gap-3">
      <div>
        <div class="text-muted small"><?= Yii::t('app', 'code') ?></div>
        <h5 class="mb-1"><?= Html::encode($invoice->code) ?></h5>
        <div class="text-muted small"><?= Html::encode($invoice->customer ? $invoice->customer->name : Yii::t('app', 'walk_in')) ?></div>
      </div>
      <div class="text-end">
        <div class="text-muted small"><?= Yii::t('app', 'total_amount') ?></div>
        <div class="fw-semibold"><?= $utils->khrFormat($invoice->grand_total) ?></div>
        <span class="badge bg-secondary-subtle text-secondary mt-1"><?= Html::encode($invoice->getDeliveryStatusLabel()) ?></span>
      </div>
    </div>

    <div class="mt-3">
      <div class="d-flex justify-content-between small text-muted mb-1">
        <span><?= Yii::t('app', 'prepared_progress') ?></span>
        <span><?= Html::encode($checkedItems) ?>/<?= Html::encode($totalItems) ?></span>
      </div>
      <div class="progress" role="progressbar" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar bg-info" style="width: <?= $percent ?>%;"><?= $percent ?>%</div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h6 class="mb-3"><?= Yii::t('app', 'items_checklist') ?></h6>

    <?php if (empty($invoice->items)): ?>
      <div class="alert alert-warning mb-0"><?= Yii::t('app', 'no_data_available') ?></div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 48px;"><?= Yii::t('app', 'status') ?></th>
              <th><?= Yii::t('app', 'product') ?></th>
              <th style="width: 90px;"><?= Yii::t('app', 'qty') ?></th>
              <th style="width: 140px;" class="text-end d-none"><?= Yii::t('app', 'amount') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($invoice->items as $item): ?>
              <tr>
                <td>
                  <?php if ((int) $item->prepared_checked === 1): ?>
                    <span class="badge bg-success"><?= Yii::t('app', 'checked') ?></span>
                  <?php else: ?>
                    <?= Html::beginForm(['check-item', 'invoiceId' => $invoice->id, 'itemId' => $item->id], 'post') ?>
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                      <i class="ri-check-line"></i>
                    </button>
                    <?= Html::endForm() ?>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="fw-semibold"><?= Html::encode($item->product_name) ?></div>
                  <div class="text-muted small"><?= Html::encode($item->description ?: '') ?></div>
                </td>
                <td><?= Html::encode($item->quantity) ?></td>
                <td class="text-end d-none"><?= $utils->khrFormat((float) $item->price * (int) $item->quantity) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>