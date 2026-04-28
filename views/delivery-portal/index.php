<?php

/** @var yii\web\View $this */
/** @var string $userDisplayName */
/** @var string $status */
/** @var array $counts */
/** @var app\models\Invoice[] $invoices */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'assigned_deliveries');
$utils = Yii::$app->utils;

$tabs = [
  'all' => Yii::t('app', 'all'),
  'not_started' => Yii::t('app', 'in_preparing'),
  'ready_for_delivery' => Yii::t('app', 'ready_for_delivery'),
  'in_process' => Yii::t('app', 'in_process'),
  'finished' => Yii::t('app', 'completed'),
];
?>

<style>
  .portal-header-card {
    border: 0;
    border-radius: 16px;
    background: linear-gradient(135deg, #9dbeef 0%, #0aa2c0 100%);
    color: #fff;
  }

  .portal-tab-list {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
    padding-bottom: 0.25rem;
  }

  .portal-tab {
    border-radius: 999px;
    white-space: nowrap;
    font-size: 0.85rem;
    border: 1px solid #dbe2ea;
    background: #fff;
    color: #495057;
  }

  .portal-tab.active {
    background: #212529;
    color: #fff;
    border-color: #212529;
  }

  .delivery-card {
    border-radius: 14px;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
  }

  .delivery-code {
    font-weight: 700;
    color: #0d6efd;
  }

  .delivery-meta {
    font-size: 0.85rem;
    color: #6c757d;
  }

  .delivery-amount {
    font-weight: 700;
    color: #198754;
  }

  .delivery-actions {
    display: flex;
    gap: 0.5rem;
  }

  .delivery-actions form {
    flex: 1;
  }

  .delivery-actions .btn {
    width: 100%;
    border-radius: 999px;
  }
</style>

<div class="card portal-header-card mb-3">
  <div class="card-body py-3">
    <div class="d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small opacity-75"><?= Yii::t('app', 'delivery_person') ?></div>
        <h5 class="my-2"><?= Html::encode($userDisplayName) ?></h5>
        <div class="small opacity-75"><?= Yii::t('app', 'assigned_deliveries') ?></div>
      </div>
      <div class="text-end">
        <div class="small opacity-75"><?= Yii::t('app', 'total') ?></div>
        <div class="fs-4 fw-semibold"><?= Html::encode($counts['all']) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="portal-tab-list mb-3">
  <?php foreach ($tabs as $key => $label): ?>
    <a href="<?= Url::to(['index', 'status' => $key]) ?>" class="btn portal-tab <?= $status === $key ? 'active' : '' ?>">
      <?= Html::encode($label) ?>
      <span class="ms-1 badge bg-light text-dark"><?= Html::encode($counts[$key] ?? 0) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<?php if (empty($invoices)): ?>
  <div class="alert alert-info"><?= Yii::t('app', 'no_assigned_deliveries') ?></div>
<?php else: ?>
  <div class="d-flex flex-column gap-3">
    <?php foreach ($invoices as $invoice): ?>
      <div class="card delivery-card">
        <div class="card-body p-3">
          <div class="d-flex align-items-start justify-content-between gap-2">
            <div>
              <div class="delivery-code"><?= Html::encode($invoice->code) ?></div>
              <div class="delivery-meta mt-1"><?= Html::encode($invoice->customer ? $invoice->customer->name : Yii::t('app', 'walk_in')) ?></div>
              <div class="delivery-meta"><?= Html::encode($invoice->phone ?: '-') ?></div>
            </div>
            <div class="text-end">
              <div class="delivery-amount"><?= $utils->khrFormat($invoice->grand_total) ?></div>
              <span class="badge bg-secondary-subtle text-secondary mt-1"><?= Html::encode($invoice->getDeliveryStatusLabel()) ?></span>
            </div>
          </div>

          <div class="delivery-meta mt-2">
            <i class="ri-map-pin-line"></i>
            <?= Html::encode($invoice->address ?: '-') ?>
          </div>
          <div class="delivery-meta mt-1">
            <i class="ri-calendar-line"></i>
            <?= Html::encode($utils->date($invoice->date)) ?>
          </div>

          <div class="delivery-actions mt-3">
            <?php if ((int) $invoice->delivery_status === \app\models\Invoice::DELIVERY_STATUS_NOT_STARTED): ?>
              <button type="button" class="btn btn-light border" disabled>
                <?= Yii::t('app', 'in_preparing') ?>
              </button>
            <?php elseif ((int) $invoice->delivery_status === \app\models\Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY): ?>
              <?= Html::beginForm(['update-status', 'id' => $invoice->id, 'status' => 'in_process'], 'post') ?>
              <?= Html::submitButton(Yii::t('app', 'mark_in_process'), ['class' => 'btn btn-warning']) ?>
              <?= Html::endForm() ?>
            <?php elseif ((int) $invoice->delivery_status === \app\models\Invoice::DELIVERY_STATUS_IN_DELIVERY): ?>
              <?= Html::beginForm(['update-status', 'id' => $invoice->id, 'status' => 'finished'], 'post') ?>
              <?= Html::submitButton(Yii::t('app', 'mark_finished'), ['class' => 'btn btn-success']) ?>
              <?= Html::endForm() ?>
            <?php else: ?>
              <button type="button" class="btn btn-light border" disabled>
                <?= Yii::t('app', 'completed') ?>
              </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>