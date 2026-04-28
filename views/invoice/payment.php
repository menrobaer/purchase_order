<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Invoice $model */
/** @var app\models\InvoicePayment $paymentModel */
/** @var array $paymentMethods */
/** @var bool $isModal */

$isModal = $isModal ?? false;
$utils = Yii::$app->utils;
?>

<div class="invoice-payment-form">
  <div class="card border-0 shadow-sm mb-0">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="text-muted text-uppercase fw-semibold mb-0"><?= Yii::t('app', 'record_payment') ?></h6>
        <small class="text-muted">
          <?= Yii::t('app', 'balance') ?>: <?= $utils->khrFormat($model->balance_amount) ?>
        </small>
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
          ['invoice/add-payment', 'id' => $model->id, 'type' => $isModal ? 'modal' : null],
          'post',
          ['id' => 'invoice-payment-form'],
        ) ?>

        <?php if ($isModal): ?>
          <?= Html::hiddenInput('_modal', '1') ?>
        <?php endif; ?>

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
              max="<?= number_format($model->balance_amount, 0, '.', '') ?>"
              name="InvoicePayment[amount]"
              value="<?= number_format($paymentModel->amount, 0, '.', '') ?>"
              class="form-control"
              required>
          </div>
          <?= Html::error($paymentModel, 'amount', ['class' => 'text-danger small']) ?>
          <div id="payment-suggestions" class="btn-group btn-group-sm mt-2" role="group" data-balance="<?= number_format($model->balance_amount, 2, '.', '') ?>">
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
          <?= Html::error($paymentModel, 'payment_method_id', ['class' => 'text-danger small']) ?>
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
          <?= Html::error($paymentModel, 'date', ['class' => 'text-danger small']) ?>
        </div>

        <div class="mb-3">
          <label class="form-label"><?= Yii::t('app', 'remark') ?></label>
          <textarea name="InvoicePayment[remark]" class="form-control" rows="2"><?= Html::encode($paymentModel->remark) ?></textarea>
        </div>

        <div class="d-flex gap-2">
          <?php if ($isModal): ?>
            <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= Yii::t('app', 'cancel') ?></button>
          <?php else: ?>
            <?= Html::a(Yii::t('app', 'cancel'), ['view', 'id' => $model->id], ['class' => 'btn btn-light']) ?>
          <?php endif; ?>
          <button type="submit" class="btn btn-success"><?= Yii::t('app', 'record_payment') ?></button>
        </div>

        <?= Html::endForm() ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php
$balanceJs = json_encode((float) $model->balance_amount);
$js = <<<JS
(function() {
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

  if (!paymentAmount.length || !paymentForm.length) {
    return;
  }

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
})();
JS;
$this->registerJs($js);
?>