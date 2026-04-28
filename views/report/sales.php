<?php

/** @var yii\web\View $this */
/** @var string $dateRange */
/** @var float $totalSales */
/** @var int $invoiceCount */
/** @var int $totalUnits */
/** @var array $dailySales */
/** @var array $topProducts */
/** @var app\models\Invoice[] $recentInvoices */

use app\components\Utils;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'sales_report');
?>

<div class="row mb-4 align-items-center">
  <div class="col-lg-6">
    <h4 class="fs-18 mb-1"><?= Yii::t('app', 'sales_report') ?></h4>
    <p class="text-muted mb-0"><?= Yii::t('app', 'sales_report_subtitle') ?></p>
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
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'total_sales') ?></p>
        <h4 class="fs-22 mb-1"><?= Utils::khrFormat($totalSales) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'total_invoice_value') ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-height-100">
      <div class="card-body">
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'orders') ?></p>
        <h4 class="fs-22 mb-1"><?= Html::encode($invoiceCount) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'paid_processed') ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-height-100">
      <div class="card-body">
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'units_sold') ?></p>
        <h4 class="fs-22 mb-1"><?= Html::encode($totalUnits) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'sum_invoice_items') ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-height-100">
      <div class="card-body">
        <p class="text-uppercase fw-medium text-muted mb-1"><?= Yii::t('app', 'invoice_margins') ?></p>
        <h4 class="fs-22 mb-1"><?= Utils::khrFormat($totalMargin) ?></h4>
        <p class="text-muted mb-0 small"><?= Yii::t('app', 'sum_all_invoices') ?></p>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-xl-7">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><?= Yii::t('app', 'top_products') ?></h5>
        <small class="text-muted"><?= Yii::t('app', 'by_units_sold') ?></small>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-borderless align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col"><?= Yii::t('app', 'product') ?></th>
                <th scope="col"><?= Yii::t('app', 'units') ?></th>
                <th scope="col"><?= Yii::t('app', 'revenue') ?></th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($topProducts)): ?>
                <tr>
                  <td colspan="3" class="text-center text-muted py-4"><?= Yii::t('app', 'no_product_sales_recorded') ?></td>
                </tr>
              <?php else: ?>
                <?php foreach ($topProducts as $product): ?>
                  <tr>
                    <td><?= Html::encode(
                          $product['product_name'] ?: Yii::t('app', 'unknown'),
                        ) ?></td>
                    <td><?= Html::encode($product['quantity']) ?></td>
                    <td><?= Utils::khrFormat($product['revenue']) ?></td>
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
        <h5 class="mb-0"><?= Yii::t('app', 'recent_sales') ?></h5>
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
                  <td colspan="3" class="text-center text-muted py-4"><?= Yii::t('app', 'no_sales_in_range') ?></td>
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
                    <td><?= Utils::khrFormat($invoice->grand_total) ?></td>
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

<div class="row mt-4">
  <div class="col-xl-12">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><?= Yii::t('app', 'daily_orders') ?></h5>
        <small class="text-muted"><?= Yii::t('app', 'breakdown_by_date') ?></small>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col"><?= Yii::t('app', 'date') ?></th>
                <th scope="col"><?= Yii::t('app', 'orders') ?></th>
                <th scope="col"><?= Yii::t('app', 'sales') ?></th>
                <th scope="col"><?= Yii::t('app', 'margins') ?></th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($dailySales)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted py-4"><?= Yii::t('app', 'no_daily_data') ?></td>
                </tr>
              <?php else: ?>
                <?php foreach ($dailySales as $day): ?>
                  <tr>
                    <td><?= Utils::date($day['period']) ?></td>
                    <td><?= Html::encode($day['orders']) ?></td>
                    <td><?= Utils::khrFormat($day['total']) ?></td>
                    <td><?= Utils::khrFormat($day['margins']) ?></td>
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