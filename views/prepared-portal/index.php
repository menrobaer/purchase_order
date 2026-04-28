<?php

/** @var yii\web\View $this */
/** @var string $userDisplayName */
/** @var string $status */
/** @var array $counts */
/** @var app\models\Invoice[] $invoices */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'prepared_invoices');
$utils = Yii::$app->utils;

$tabs = [
  'all' => Yii::t('app', 'all'),
  'in_preparing' => Yii::t('app', 'in_preparing'),
  'ready' => Yii::t('app', 'ready_for_delivery'),
  'finished' => Yii::t('app', 'completed'),
];
?>

<style>
  .prepared-header-card {
    border: 0;
    border-radius: 16px;
    background: linear-gradient(135deg, #4ea8de 0%, #48bfe3 100%);
    color: #fff;
  }

  .prepared-tab-list {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
    padding-bottom: 0.25rem;
  }

  .prepared-tab {
    border-radius: 999px;
    white-space: nowrap;
    font-size: 0.85rem;
    border: 1px solid #dbe2ea;
    background: #fff;
    color: #495057;
  }

  .prepared-tab.active {
    background: #212529;
    color: #fff;
    border-color: #212529;
  }

  .prepared-card {
    border-radius: 14px;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
  }

  .prepared-code {
    font-weight: 700;
    color: #0d6efd;
  }

  .prepared-meta {
    font-size: 0.85rem;
    color: #6c757d;
  }

  .prepared-amount {
    font-weight: 700;
    color: #198754;
  }
</style>

<div class="card prepared-header-card mb-3">
  <div class="card-body py-3">
    <div class="d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small opacity-75"><?= Yii::t('app', 'prepared_by') ?></div>
        <h5 class="my-2"><?= Html::encode($userDisplayName) ?></h5>
        <div class="small opacity-75"><?= Yii::t('app', 'prepared_invoices') ?></div>
      </div>
      <div class="text-end">
        <div class="small opacity-75"><?= Yii::t('app', 'total') ?></div>
        <div class="fs-4 fw-semibold"><?= Html::encode($counts['all']) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="prepared-tab-list mb-3">
  <?php foreach ($tabs as $key => $label): ?>
    <a href="<?= Url::to(['index', 'status' => $key]) ?>" class="btn prepared-tab <?= $status === $key ? 'active' : '' ?>">
      <?= Html::encode($label) ?>
      <span class="ms-1 badge bg-light text-dark"><?= Html::encode($counts[$key] ?? 0) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<?php if (empty($invoices)): ?>
  <div class="alert alert-info"><?= Yii::t('app', 'no_prepared_invoices') ?></div>
<?php else: ?>
  <div class="d-flex flex-column gap-3">
    <?php foreach ($invoices as $invoice): ?>
      <?php
      $totalItems = count($invoice->items);
      $checkedItems = 0;
      foreach ($invoice->items as $it) {
        $checkedItems += (int) $it->prepared_checked;
      }
      $percent = $totalItems > 0 ? (int) round(($checkedItems / $totalItems) * 100) : 0;
      ?>
      <div class="card prepared-card">
        <div class="card-body p-3">
          <div class="d-flex align-items-start justify-content-between gap-2">
            <div>
              <div class="prepared-code"><?= Html::encode($invoice->code) ?></div>
              <div class="prepared-meta mt-1"><?= Html::encode($invoice->customer ? $invoice->customer->name : Yii::t('app', 'walk_in')) ?></div>
              <div class="prepared-meta"><?= Html::encode($utils->date($invoice->date)) ?></div>
            </div>
            <div class="text-end">
              <div class="prepared-amount"><?= $utils->khrFormat($invoice->grand_total) ?></div>
              <span class="badge bg-secondary-subtle text-secondary mt-1"><?= Html::encode($invoice->getDeliveryStatusLabel()) ?></span>
            </div>
          </div>

          <div class="mt-3">
            <div class="d-flex justify-content-between prepared-meta mb-1">
              <span><?= Yii::t('app', 'prepared_progress') ?></span>
              <span><?= Html::encode($checkedItems) ?>/<?= Html::encode($totalItems) ?></span>
            </div>
            <div class="progress" role="progressbar" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar bg-info" style="width: <?= $percent ?>%;"><?= $percent ?>%</div>
            </div>
          </div>

          <div class="mt-3 d-flex justify-content-end">
            <a href="<?= Url::to(['view', 'id' => $invoice->id]) ?>" class="btn btn-primary rounded-pill px-4">
              <?= Yii::t('app', 'view_invoice') ?>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>