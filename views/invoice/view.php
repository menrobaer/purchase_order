<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Invoice $model */

/** @var app\models\InvoicePayment $paymentModel */
/** @var app\models\InvoicePayment[] $payments */
/** @var array $paymentMethods */

// Register JsBarcode library
$this->registerJsFile('https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);


$this->title = Yii::t('app', 'invoice_details') . ': ' . $model->code;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'invoices'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$totalCost = 0.0;
foreach ($model->items as $it) {
  $costPer = $it->cost ?? 0.0;
  $qty = isset($it->quantity) ? (float) $it->quantity : 0.0;
  $totalCost += $costPer * $qty;
}
$totalSale = (float) $model->grand_total;
$totalMargin = $totalSale - $totalCost;
$marginPercent = $totalSale > 0 ? ($totalMargin / $totalSale) * 100 : 0;

/** @var app\components\Utils $utils */
$utils = Yii::$app->utils;
?>
<style>
  .invoice-signature .col-3 {
    margin-top: 2rem;
  }

  .invoice-signature .sig-line {
    height: 4rem;
    border-bottom: 1px solid #333;
    display: flex;
    align-items: flex-end;
    justify-content: center;
  }

  .invoice-signature .sig-label {
    margin-top: 0.25rem;
  }

  #barcode-container {
    position: relative !important;
    width: fit-content !important;
    margin-left: auto !important;
  }

  #barcode-container>div:first-child {
    display: flex !important;
  }

  #invoice-code {
    background-color: #fff !important;
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    z-index: 10 !important;
    white-space: nowrap !important;
    padding: 2px 4px !important;
  }
</style>
<div class="invoice-view">
  <div class="row">
    <div class="col-xxl-9">
      <div class="card" id="demo">
        <div class="row">
          <div class="col-lg-12">
            <div class="card-header border-bottom-dashed p-4">
              <div class="d-flex justify-content-end">
                <div class="flex-shrink-0 mt-sm-0 mt-3 text-end">
                  <div class="mb-4 d-print-none" data-html2canvas-ignore="true">
                    <?php if (!Yii::$app->request->isAjax): ?>
                      <?php if (
                        $model->status != \app\models\Invoice::STATUS_CANCELLED &&
                        $model->status != \app\models\Invoice::STATUS_PAID
                      ): ?>
                        <?= Html::a(
                          '<i class="ri-edit-line align-bottom me-1"></i> ' . Yii::t('app', 'update'),
                          ['update', 'id' => $model->id],
                          [
                            'class' => 'btn btn-primary btn-sm',
                          ],
                        ) ?>
                      <?php else: ?>
                        <?= Html::button(
                          '<i class="ri-edit-line align-bottom me-1"></i> ' . Yii::t('app', 'update'),
                          [
                            'class' => 'btn btn-primary btn-sm disabled',
                            'title' => Yii::t('app', 'invoice_not_editable'),
                          ],
                        ) ?>
                      <?php endif; ?>
                    <?php endif; ?>
                    <?= Html::a(
                      '<i class="ri-delete-bin-line align-bottom me-1"></i> ' . Yii::t('app', 'delete'),
                      ['delete', 'id' => $model->id],
                      [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => [
                          'confirm' => Yii::t('app', 'confirm_delete'),
                          'method' => 'post',
                        ],
                      ],
                    ) ?>

                    <div class="btn-group">
                      <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= Yii::t('app', 'actions') ?>
                      </button>
                      <ul class="dropdown-menu">
                        <li>
                          <a class="dropdown-item invoice-action" href="#" data-action-url="<?= Url::to(
                                                                                              ['invoice/cancel', 'id' => $model->id],
                                                                                            ) ?>" data-action-title="<?= Yii::t('app', 'cancel_invoice') ?>" data-action-text="<?= Yii::t('app', 'cancel_invoice_confirm') ?>"><?= Yii::t('app', 'cancel') ?></a>
                        </li>
                      </ul>
                    </div>
                    <button type="button" id="btn-print-invoice" class="btn btn-soft-info btn-sm"><i class="ri-printer-line align-bottom me-1"></i> <?= Yii::t('app', 'print') ?></button>
                  </div>

                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="card-body p-4 border-top border-top-dashed">
              <div class="row g-3">
                <div class="col-4">
                  <p class="fw-bold mb-2"><?= Yii::t('app', 'bill_to') ?>: <?= $model->customer ? Html::encode($model->customer->name) : '-' ?></p>
                  <p class="text-muted mb-0"><span><?= Yii::t('app', 'prepared_by') ?>: </span><?= $model->preparedBy ? Html::encode($model->preparedBy->getName()) : '-' ?></p>
                  <p class="text-muted mb-0"><span><?= Yii::t('app', 'phone') ?>: </span><?= $model->phone ? Html::encode($model->phone) : '-' ?></p>
                  <p class="text-muted mb-1"><span><?= Yii::t('app', 'address') ?>: </span><?= $model->address ? Html::encode($model->address) : '-' ?></p>
                </div>
                <div class="col-4">
                  <div class="text-center">
                    <h3 class="fw-bold mb-0 invoice-title">វិក្កយបត្រ<br>Invoice</h3>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div id="barcode-container" class="mb-3">
                    <div><svg id="invoice-barcode"></svg></div>
                    <div id="invoice-code"><?= $model->code ?></div>
                  </div>
                  <p class="mb-0"><span class="text-muted"><?= Yii::t('app', 'date') ?>:</span> <?= $utils->date($model->date) ?></p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="card-body p-4">
              <div class="table-responsives">
                <table class="table table-sm table-borderless text-center align-top mb-0">
                  <thead>
                    <tr class="table-active">
                      <th scope="col" style="width: 50px;">#</th>
                      <th scope="col" class="text-start" style="min-width: 250px;"><?= Yii::t('app', 'product_details') ?></th>
                      <th scope="col" style="min-width: 60px;"><?= Yii::t('app', 'price') ?></th>
                      <th scope="col" style="min-width: 50px;"><?= Yii::t('app', 'quantity') ?></th>
                      <th scope="col" class="text-end" style="min-width: 60px;"><?= Yii::t('app', 'amount') ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($model->items as $index => $item): ?>
                      <tr>
                        <th scope="row"><?= str_pad(
                                          $index + 1,
                                          2,
                                          '0',
                                          STR_PAD_LEFT,
                                        ) ?></th>
                        <td class="text-start">
                          <?= Html::a(
                            Html::tag('span', Html::encode($item->product_name), ['class' => 'fw-bold']),
                            ['product/view', 'id' => $item->product_id],
                            ['class' => 'text-dark link-primary']
                          ) ?>
                          <div class="d-flex align-items-center mt-2">
                            <div class="flex-grow-1">
                              <?php if ($item->description): ?>
                                <p class="text-muted mb-0"><?= nl2br(
                                                              Html::encode($item->description),
                                                            ) ?></p>
                              <?php endif; ?>
                            </div>
                          </div>
                        </td>
                        <td>
                          <?= $utils->khrFormat($item->price) ?>
                          <?php if ($item->discount > 0): ?>
                            <div class="text-danger small">
                              - <?= $item->discount_type === 'percentage'
                                  ? number_format($item->discount, 0) . '%'
                                  : $utils->khrFormat($item->discount) ?>
                            </div>
                          <?php endif; ?>
                        </td>
                        <td><?= $item->quantity ?></td>
                        <td class="text-end">
                          <div class="fw-bold"><?= $utils->khrFormat(
                                                  $item->quantity * $item->price,
                                                ) ?></div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <div class="border-top border-top-dashed mt-2">
                <table class="table table-sm table-borderless table-nowrap align-middle mb-0 ms-auto" style="width:250px">
                  <tbody>
                    <tr>
                      <td><?= Yii::t('app', 'sub_total') ?></td>
                      <td class="text-end"><?= $utils->khrFormat($model->sub_total) ?></td>
                    </tr>
                    <?php if ($model->discount_amount > 0): ?>
                      <tr>
                        <td><?= Yii::t('app', 'discount') ?></td>
                        <td class="text-end text-danger">- <?= $utils->khrFormat($model->discount_amount) ?></td>
                      </tr>
                    <?php endif; ?>
                    <?php if ($model->delivery_fee > 0): ?>
                      <tr>
                        <td><?= Yii::t('app', 'delivery_fee') ?></td>
                        <td class="text-end"><?= $utils->khrFormat($model->delivery_fee) ?></td>
                      </tr>
                    <?php endif; ?>
                    <?php if ($model->extra_charge > 0): ?>
                      <tr>
                        <td><?= Yii::t('app', 'extra_charge') ?></td>
                        <td class="text-end"><?= $utils->khrFormat($model->extra_charge) ?></td>
                      </tr>
                    <?php endif; ?>
                    <tr>
                      <td><?= Yii::t('app', 'paid') ?></td>
                      <td class="text-end"><?= $utils->khrFormat($model->paid_amount) ?></td>
                    </tr>
                    <tr>
                      <td><?= Yii::t('app', 'balance') ?></td>
                      <td class="text-end text-danger"><?= $utils->khrFormat($model->balance_amount) ?></td>
                    </tr>
                    <tr class="border-top border-top-dashed fs-15">
                      <th scope="row"><?= Yii::t('app', 'total_amount') ?></th>
                      <th class="text-end text-dark fs-5"><?= $utils->khrFormat($model->grand_total) ?></th>
                    </tr>
                  </tbody>
                </table>
              </div>
              <?php if ($model->remark): ?>
                <div class="mt-4 d-print-none" id="invoice-note">
                  <div class="alert alert-info">
                    <p class="mb-0"><span class="fw-semibold"><?= Yii::t('app', 'notes') ?>:</span>
                      <span><?= nl2br(Html::encode($model->remark)) ?></span>
                    </p>
                  </div>
                </div>
              <?php endif; ?>

              <?php if ($outlet && $outlet->terms): ?>
                <div class="mt-4">
                  <h6 class="text-muted text-uppercase fw-semibold mb-2"><?= Yii::t('app', 'terms_and_conditions') ?>:</h6>
                  <p class="text-muted mb-0"><?= nl2br(
                                                Html::encode($outlet->terms),
                                              ) ?></p>
                </div>
              <?php endif; ?>

              <div class="row font-size-sm invoice-signature">
                <div class="col-3 offset-2 text-center">
                  <div class="sig-line"></div>
                  <div class="sig-label">Customer / អ្នកទិញ</div>
                </div>
                <div class="col-3 offset-2 text-center">
                  <div class="sig-line">
                    <?php if ($outlet && $outlet->getSignaturePath()): ?>
                      <?= Html::img($outlet->getSignaturePath(), [
                        'style' => 'max-height: 60px; max-width: 120px; object-fit: contain;',
                        'alt' => 'Signature',
                      ]) ?>
                    <?php endif; ?>
                  </div>
                  <div class="sig-label">Sales / អ្នកលក់</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xxl-3 mt-xxl-0 mt-4 d-print-none" data-html2canvas-ignore="true">
      <div class="card">
        <div class="card-body">
          <h6 class="text-muted text-uppercase fw-semibold mb-3"><?= Yii::t('app', 'margin_summary') ?></h6>
          <div class="d-flex justify-content-between mb-2">
            <span><?= Yii::t('app', 'total_cost') ?></span>
            <strong><?= $utils->khrFormat($totalCost) ?></strong>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span><?= Yii::t('app', 'total_sale') ?></span>
            <strong><?= $utils->khrFormat($totalSale) ?></strong>
          </div>
          <hr />
          <div class="d-flex justify-content-between mb-2">
            <span><?= Yii::t('app', 'margin') ?></span>
            <strong><?= $utils->khrFormat($totalMargin) ?></strong>
          </div>
          <div class="d-flex justify-content-between">
            <span><?= Yii::t('app', 'margin_percent') ?></span>
            <strong><?= number_format($marginPercent, 1) ?>%</strong>
          </div>
        </div>
      </div>
      <?php $canAcceptPayment =
        $model->balance_amount > 0 &&
        $model->status != \app\models\Invoice::STATUS_CANCELLED; ?>
      <?php if ($canAcceptPayment): ?>
        <div class="card mt-3">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="text-muted text-uppercase fw-semibold mb-0"><?= Yii::t('app', 'record_payment') ?></h6>
              <small class="text-muted"><?= Yii::t('app', 'balance') ?>: <?= $utils->khrFormat($model->balance_amount) ?></small>
            </div>
            <?php if ($paymentModel->hasErrors()): ?>
              <div class="alert alert-danger small mb-3">
                <?= Html::errorSummary($paymentModel, [
                  'header' => '',
                  'class' => 'mb-0',
                ]) ?>
              </div>
            <?php endif; ?>
            <?php if (empty($paymentMethods)): ?>
              <div class="alert alert-warning mb-0">
                <?= Yii::t('app', 'add_payment_method_first') ?>
              </div>
            <?php else: ?>
              <?= Html::beginForm(
                ['invoice/add-payment', 'id' => $model->id],
                'post',
                ['id' => 'invoice-payment-form'],
              ) ?>
              <div class="mb-3">
                <label class="form-label d-flex justify-content-between">
                  <span><?= Yii::t('app', 'amount') ?></span>
                  <small class="text-muted">
                    <?= Yii::t('app', 'remaining') ?>: <?= $utils->khrFormat($model->balance_amount) ?>
                  </small>
                </label>
                <div class="input-group">
                  <span class="input-group-text">៛</span>
                  <input
                    id="payment-amount-input"
                    type="number"
                    step="0.01"
                    min="0.01"
                    max="<?= number_format(
                            $model->balance_amount,
                            2,
                            '.',
                            '',
                          ) ?>"
                    name="InvoicePayment[amount]"
                    value="<?= number_format(
                              $paymentModel->amount,
                              2,
                              '.',
                              '',
                            ) ?>"
                    class="form-control"
                    required>
                </div>
                <?= Html::error($paymentModel, 'amount', [
                  'class' => 'text-danger small',
                ]) ?>
                <div
                  id="payment-suggestions"
                  class="btn-group btn-group-sm mt-2"
                  role="group"
                  data-balance="<?= number_format(
                                  $model->balance_amount,
                                  2,
                                  '.',
                                  '',
                                ) ?>">
                  <button type="button" class="btn btn-outline-secondary payment-suggestion" data-percent="0.25">25%</button>
                  <button type="button" class="btn btn-outline-secondary payment-suggestion" data-percent="0.5">50%</button>
                  <button type="button" class="btn btn-outline-secondary payment-suggestion" data-percent="0.75">75%</button>
                  <button type="button" class="btn btn-outline-secondary payment-suggestion" data-percent="1"><?= Yii::t('app', 'full_amount') ?></button>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label"><?= Yii::t('app', 'payment_method') ?></label>
                <?= Html::dropDownList(
                  'InvoicePayment[payment_method_id]',
                  $paymentModel->payment_method_id,
                  $paymentMethods,
                  [
                    'prompt' => Yii::t('app', 'select_payment_method'),
                    'class' => 'form-select',
                    'required' => true,
                  ],
                ) ?>
                <?= Html::error($paymentModel, 'payment_method_id', [
                  'class' => 'text-danger small',
                ]) ?>
              </div>
              <div class="mb-3">
                <label class="form-label"><?= Yii::t('app', 'payment_date') ?></label>
                <input
                  class="form-control"
                  type="text"
                  name="InvoicePayment[date]"
                  value="<?= Html::encode($paymentModel->date) ?>"
                  data-provider="flatpickr"
                  data-date-format="Y-m-d"
                  data-alt-input="true"
                  data-alt-format="d M, Y"
                  autocomplete="off"
                  required>
                <?= Html::error($paymentModel, 'date', [
                  'class' => 'text-danger small',
                ]) ?>
              </div>
              <div class="mb-3">
                <label class="form-label"><?= Yii::t('app', 'remark') ?></label>
                <textarea
                  name="InvoicePayment[remark]"
                  class="form-control"
                  rows="2"><?= Html::encode($paymentModel->remark) ?></textarea>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-success"><?= Yii::t('app', 'record_payment') ?></button>
              </div>
              <?= Html::endForm() ?>
            <?php endif; ?>
          </div>
        </div>
      <?php elseif ($model->status == \app\models\Invoice::STATUS_CANCELLED): ?>
        <div class="card mt-3">
          <div class="card-body text-center text-danger">
            <?= Yii::t('app', 'payments_disabled_cancelled') ?>
          </div>
        </div>
      <?php else: ?>
        <div class="card mt-3">
          <div class="card-body text-center text-success">
            <?= Yii::t('app', 'invoice_settled') ?>
          </div>
        </div>
      <?php endif; ?>
      <?php if (!empty($payments)): ?>
        <div class="card mt-3">
          <div class="card-body">
            <h6 class="text-muted text-uppercase fw-semibold mb-3"><?= Yii::t('app', 'payment_history') ?></h6>
            <div style="max-height: 260px; overflow: auto;">
              <table class="table table-borderless table-sm mb-0">
                <tbody>
                  <?php foreach ($payments as $payment): ?>
                    <tr class="border-bottom">
                      <td>
                        <div class="small">
                          <a href="<?= Url::to([
                                      'invoice/view',
                                      'id' => $model->id,
                                    ]) ?>" class="text-decoration-underline"><?= Html::encode(
                                                                                $payment->code,
                                                                              ) ?></a>
                        </div>
                        <div>
                          <strong><?= Html::encode(
                                    $utils->date($payment->date),
                                  ) ?></strong>
                        </div>
                      </td>
                      <td class="text-end">
                        <div><?= Html::encode(
                                $payment->paymentMethod
                                  ? $payment->paymentMethod->name
                                  : '-',
                              ) ?></div>
                        <div class="text-primary fw-bold"><?= $utils->dollarFormat(
                                                            $payment->amount,
                                                          ) ?></div>
                      </td>
                    </tr>
                    <?php if ($payment->remark): ?>
                      <tr>
                        <td colspan="4" class="text-muted small">
                          <?= nl2br(Html::encode($payment->remark)) ?>
                        </td>
                      </tr>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php endif; ?>
      <?php if (!empty($activities)): ?>
        <div class="card mt-3">
          <div class="card-body">
            <h6 class="text-muted text-uppercase fw-semibold mb-3"><?= Yii::t('app', 'activity_log') ?></h6>
            <div style="max-height:300px; overflow:auto;">
              <?php foreach ($activities as $act): ?>
                <div class="mb-2">
                  <div>
                    <?= Html::encode($act->formatTimestamp()) ?> - <strong>
                      <?= Html::encode($act->action) ?></strong>
                    <?= Yii::t('app', 'by') ?> <?= Html::encode(
                                                  $act->user ? $act->user->getName() : Yii::t('app', 'system'),
                                                ) ?></div>
                  <div class="text-muted">IP: <?= Html::encode(
                                                $act->ip_address,
                                              ) ?></div>
                </div>
                <hr class="my-2" />
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if (Yii::$app->request->isAjax): ?>
    <div class="d-print-none mt-3">
      <?= Html::button(
        '<i class="ri-close-line align-bottom me-1"></i> ' . Yii::t('app', 'cancel'),
        [
          'class' => 'btn btn-light btn-lg px-5',
          'data-bs-dismiss' => 'modal',
        ],
      ) ?>
    </div>
  <?php endif; ?>
</div>


<?php
// Register print styles
$printCss = <<<CSS
@page {
  size: A5 portrait;
  margin: 10mm;
}

@media print {
  html,
  body {
    font-size: 11px;
    line-height: 1.4;
    margin: 0 !important;
    padding: 0 !important;
    background: #fff !important;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }

  body * {
    visibility: hidden !important;
  }

  .invoice-view,
  .invoice-view * {
    visibility: visible !important;
  }

  .invoice-view {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    z-index: 999999 !important;
    background: #fff !important;
  }

  .receipt-print {
    display: none !important;
  }

  .invoice-view .col-xxl-3,
  .d-print-none,
  [data-html2canvas-ignore='true'] {
    display: none !important;
  }

  .invoice-view .col-xxl-9 {
    width: 100% !important;
    max-width: 100% !important;
    flex: 0 0 100% !important;
  }

  .invoice-view .card,
  .invoice-view .card-header,
  .invoice-view .card-body,
  .invoice-view .table,
  .invoice-view .table th,
  .invoice-view .table td {
    box-shadow: none !important;
    page-break-inside: avoid;
  }
}
CSS;
$this->registerCss($printCss);

$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
$balanceJs = json_encode($model->balance_amount);
$js = <<<JS
  function submitPost(url) {
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = url;

    var csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '{$csrfParam}';
    csrfInput.value = '{$csrfToken}';
    form.appendChild(csrfInput);

    document.body.appendChild(form);
    form.submit();
  }

  $(document).on('click', '.invoice-action', function (e) {
    e.preventDefault();
    var url = $(this).data('action-url');
    var title = $(this).data('action-title');
    var text = $(this).data('action-text');

    Swal.fire({
      title: title,
      text: text,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, continue',
      cancelButtonText: 'No, keep it'
    }).then(function(result) {
      if (result.isConfirmed) {
        submitPost(url);
      }
    });
  });

  // Print Invoice using current view
  $('#btn-print-invoice').on('click', function () {
    window.print();
  });

  // Generate barcode
  $(document).ready(function() {
    if (typeof JsBarcode === 'undefined') {
      console.warn('JsBarcode library not loaded');
      return;
    }
    
    var invoiceCode = "$model->code";
    if (invoiceCode && invoiceCode.trim()) {
      try {
        JsBarcode('#invoice-barcode', invoiceCode, {
          format: 'CODE128',
          width: 1,
          height: 20,
          displayValue: false,
          margin: 1
        });
      } catch(e) {
        console.error('Barcode generation error:', e);
      }
    }
  });

  var invoiceBalance = Number({$balanceJs} || 0);
  var paymentAmount = $('#payment-amount-input');
  var paymentForm = $('#invoice-payment-form');
  var paymentDateInput = paymentForm.find('input[name="InvoicePayment[date]"]');

  if (paymentDateInput.length && typeof flatpickr === 'function' && !paymentDateInput[0]._flatpickr) {
    flatpickr(paymentDateInput[0], {
      dateFormat: 'Y-m-d',
      altInput: true,
      altFormat: 'd M, Y',
      allowInput: true,
      defaultDate: paymentDateInput.val() || null,
    });
  }

  if (paymentAmount.length && paymentForm.length) {
    $('.payment-suggestion').on('click', function () {
      var percent = parseFloat($(this).data('percent'));
      if (isNaN(percent)) {
        return;
      }
      var suggested = invoiceBalance * percent;
      paymentAmount.val(suggested ? suggested.toFixed(0) : '0');
    });

    paymentForm.on('submit', function (e) {
      var value = Number(paymentAmount.val());
      if (isNaN(value) || value <= 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Invalid amount',
          text: 'Please enter a positive payment amount.',
        });
        e.preventDefault();
        return false;
      }
      if (value > invoiceBalance) {
        Swal.fire({
          icon: 'warning',
          title: 'Amount exceeds balance',
          text: 'You cannot pay more than the remaining balance.',
        });
        e.preventDefault();
        return false;
      }
      return true;
    });
  }
JS;
$this->registerJs($js);


?>