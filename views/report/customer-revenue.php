<?php

/** @var yii\web\View $this */
/** @var string $dateRange */
/** @var float $totalRevenue */
/** @var int $invoiceCount */
/** @var int $uniqueCustomers */
/** @var float $averageInvoice */
/** @var array $topCustomers */
/** @var app\models\Invoice[] $recentInvoices */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'customer_revenue_report');
$utils = Yii::$app->utils;
?>

<div class="row mb-4 align-items-center">
  <div class="col-lg-6">
    <h4 class="fs-18 mb-1"><?= Yii::t('app', 'customer_revenue') ?></h4>
    <p class="text-muted mb-0"><?= Yii::t('app', 'customer_revenue_subtitle') ?></p>
  </div>
  <div class="col-lg-6">
    <form method="get" class="d-flex justify-content-lg-end mt-3 mt-lg-0">
      <div class="input-group" style="max-width: 300px;">
        <input
          type="text"
          name="date_range"
          class="form-control border-0 dash-filter-picker shadow"
          data-provider="flatpickr"
          data-range-date="true"
          data-date-format="d M, Y"
          value="<?= Html::encode($dateRange) ?>">
        <button type="submit" class="input-group-text bg-primary border-primary text-white">
          <i class="ri-calendar-2-line"></i>
        </button>
      </div>
    </form>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card card-height-100">
      <div class="card-body">
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'total_revenue') ?></p>
        <h4 class="fs-22 mb-1"><?= $utils->khrFormat($totalRevenue) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'invoices_count', ['count' => Html::encode($invoiceCount)]) ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-height-100">
      <div class="card-body">
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'unique_customers') ?></p>
        <h4 class="fs-22 mb-1"><?= Html::encode($uniqueCustomers) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'customers_served') ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-height-100">
      <div class="card-body">
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'invoice_margins') ?></p>
        <h4 class="fs-22 mb-1"><?= $utils->khrFormat($totalMargin) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'sum_all_invoice_margins') ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-height-100">
      <div class="card-body">
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'range') ?></p>
        <h4 class="fs-22 mb-1"><?= Html::encode($dateRange) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'selected_period') ?></p>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-xl-7">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><?= Yii::t('app', 'top_customers') ?></h5>
        <small class="text-muted"><?= Yii::t('app', 'ranked_by_collected_revenue') ?></small>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col"><?= Yii::t('app', 'customer') ?></th>
                <th scope="col"><?= Yii::t('app', 'revenue') ?></th>
                <th scope="col"><?= Yii::t('app', 'invoices') ?></th>
                <th scope="col"><?= Yii::t('app', 'avg_per_invoice') ?></th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($topCustomers)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted py-4"><?= Yii::t('app', 'no_customer_revenue_available') ?></td>
                </tr>
              <?php else: ?>
                <?php foreach ($topCustomers as $customer): ?>
                  <tr>
                    <td><?= Html::encode(
                          $customer['customer_name'] ?: Yii::t('app', 'walk_in_unknown'),
                        ) ?></td>
                    <td><?= $utils->khrFormat(
                          $customer['total_revenue'],
                        ) ?></td>
                    <td><?= Html::encode($customer['invoice_count']) ?></td>
                    <td><?= $utils->khrFormat(
                          $customer['total_revenue'] /
                            max(1, $customer['invoice_count']),
                        ) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-5">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><?= Yii::t('app', 'recent_invoices') ?></h5>
        <a href="<?= Url::to([
                    'invoice/index',
                  ]) ?>" class="text-decoration-underline"><?= Yii::t('app', 'view_all') ?></a>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-borderless align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col"><?= Yii::t('app', 'code') ?></th>
                <th scope="col"><?= Yii::t('app', 'customer') ?></th>
                <th scope="col"><?= Yii::t('app', 'amount') ?></th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($recentInvoices)): ?>
                <tr>
                  <td colspan="3" class="text-center text-muted py-4"><?= Yii::t('app', 'no_invoices_in_range') ?></td>
                </tr>
              <?php else: ?>
                <?php foreach ($recentInvoices as $invoice): ?>
                  <tr>
                    <td>
                      <a href="<?= Url::to([
                                  'invoice/view',
                                  'id' => $invoice->id,
                                ]) ?>" class="link-primary fw-semibold">
                        <?= Html::encode($invoice->code) ?>
                      </a>
                    </td>
                    <td><?= Html::encode(
                          $invoice->customer ? $invoice->customer->name : Yii::t('app', 'walk_in'),
                        ) ?></td>
                    <td><?= $utils->khrFormat($invoice->paid_amount) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>