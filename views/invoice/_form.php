<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Invoice $model */
/** @var yii\widgets\ActiveForm $form */

$isDuplicate = $isDuplicate ?? false;
$items = $items ?? $model->items;
$deliveryPersons = $deliveryPersons ?? [];
$preparedBys = $preparedBys ?? [];
$customers = $customers ?? [];
$products = $products ?? [];

ksort($products, SORT_NATURAL | SORT_FLAG_CASE);
$customerSelectId = Html::getInputId($model, 'customer_id');

$productCatalog = [];
foreach ($products as $productData) {
  $productCatalog[] = [
    'id' => (int) ($productData['id'] ?? 0),
    'name' => (string) ($productData['name'] ?? ''),
    'sku' => (string) ($productData['sku'] ?? ''),
    'image' => (string) ($productData['image'] ?? ''),
    'price' => (float) ($productData['price'] ?? 0),
    'cost' => (float) ($productData['cost'] ?? 0),
  ];
}

$initialSelectedItems = [];
foreach ($items as $item) {
  $initialSelectedItems[] = [
    'productId' => (int) ($item->product_id ?? 0),
    'productName' => (string) ($item->product_name ?? ''),
    'sku' => (string) ($item->sku ?? ''),
    'unit' => (string) ($item->unit ?: 'unit'),
    'quantity' => (float) ($item->quantity ?? 1),
    'fullPrice' => (float) ($item->full_price ?? 0),
    'cost' => (float) ($item->cost ?? 0),
  ];
}
?>

<style>
  .customer-addon .field-invoice-customer_id {
    margin-bottom: 0;
  }

  .customer-addon .input-group {
    flex-wrap: nowrap;
  }

  .customer-addon .input-group>.form-control,
  .customer-addon .input-group>.select2-container {
    flex: 1 1 auto;
    min-width: 0;
  }

  .customer-addon .input-group>.select2-container {
    width: 1% !important;
  }

  .customer-addon .input-group .btn {
    white-space: nowrap;
  }

  .product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.55rem;
    max-height: 58vh;
    overflow-y: auto;
    padding-right: 0.15rem;
  }

  .product-search-wrap {
    margin-bottom: 0.65rem;
  }

  .product-search-input {
    height: 36px;
    font-size: 0.86rem;
  }

  .product-grid-empty {
    grid-column: 1 / -1;
    border: 1px dashed #d6dde5;
    border-radius: 10px;
    padding: 0.75rem;
    text-align: center;
    color: #6c757d;
    background: #fafcfe;
    font-size: 0.82rem;
  }

  .product-card {
    border: 0;
    border-radius: 10px;
    background: #fff;
    cursor: pointer;
    transition: background-color 0.16s ease, box-shadow 0.16s ease;
    overflow: hidden;
    padding: 0.35rem;
  }

  .product-card:hover {
    background: #fcfdff;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
  }

  .product-card-add {
    border: 1px dashed #d1dbe6;
    background: #f9fbfd;
  }

  .product-card-add:hover {
    border-color: #9fb2c7;
    background: #f4f8fc;
  }

  .product-card-media-add {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c7a89;
    border: 1px dashed #c7d3e1;
  }

  .product-card-add-icon {
    font-size: 1.25rem;
    line-height: 1;
  }

  .product-card-image {
    width: 100%;
    height: 100%;
    border-radius: 8px;
    object-fit: cover;
    display: block;
    background: #fff;
  }

  .product-card-name {
    margin-top: 5px;
    font-size: 0.76rem;
    line-height: 1.8;
    font-weight: 600;
    color: #212529;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    line-clamp: 2;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    margin-bottom: 0.55rem;
  }

  .product-card-media {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 3;
    border-radius: 8px;
    overflow: hidden;
    background: #f6f8fa;
  }

  .product-card-price {
    position: absolute;
    right: 0.35rem;
    bottom: 0.35rem;
    z-index: 1;
    background: #fff;
    color: #2e7d32;
    font-weight: 700;
    text-align: center;
    padding: 0.16rem 0.42rem;
    border-radius: 999px;
    font-size: 0.74rem;
    line-height: 1.2;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
  }

  .selected-items-list {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
    max-height: 58vh;
    overflow-y: auto;
  }

  .selected-item-row {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 0.65rem;
    background: #fff;
  }

  .selected-item-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    margin-bottom: 0.45rem;
  }

  .selected-item-name {
    font-size: 0.86rem;
    font-weight: 600;
    line-height: 1.2;
  }

  .selected-item-total {
    color: #198754;
    font-weight: 700;
    white-space: nowrap;
    font-size: 0.85rem;
  }

  .selected-item-controls {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
    gap: 0.45rem;
    align-items: end;
  }

  .selected-item-controls .form-label {
    font-size: 0.72rem;
    margin-bottom: 0.2rem;
    color: #6c757d;
  }

  .selected-item-controls .form-control {
    font-size: 0.82rem;
    padding: 0.28rem 0.45rem;
  }

  .selected-item-remove {
    height: 32px;
    margin-bottom: 0.1rem;
  }

  .qty-inline-group {
    display: flex;
    align-items: center;
    gap: 0.35rem;
  }

  .qty-inline-label {
    font-size: 0.74rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.02em;
    white-space: nowrap;
  }

  .qty-stepper {
    display: inline-flex;
    align-items: center;
    border: 1px solid #dfe5eb;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
    height: 32px;
  }

  .qty-stepper-btn {
    width: 28px;
    height: 30px;
    border: 0;
    background: #f7f9fb;
    color: #495057;
    font-size: 0.95rem;
    line-height: 1;
    padding: 0;
  }

  .qty-stepper-btn:hover {
    background: #edf2f6;
  }

  .qty-stepper-input {
    width: 48px;
    border: 0;
    box-shadow: none;
    text-align: center;
    font-size: 0.82rem;
    padding: 0 0.25rem;
  }

  .qty-stepper-input:focus {
    outline: none;
    box-shadow: none;
  }

  .price-inline-group {
    display: flex;
    align-items: center;
    gap: 0.35rem;
  }

  .price-inline-label {
    font-size: 0.74rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.02em;
    white-space: nowrap;
  }

  .price-inline-input {
    max-width: 95px;
    height: 32px;
  }

  .selected-items-empty {
    border: 1px dashed #ced4da;
    border-radius: 10px;
    padding: 0.8rem;
    text-align: center;
    color: #6c757d;
    background: #fafbfc;
    font-size: 0.85rem;
  }

  @media (min-width: 768px) {
    .product-grid {
      grid-template-columns: repeat(5, minmax(0, 1fr));
    }
  }

  @media (max-width: 1199.98px) {
    .selected-items-list {
      max-height: none;
    }

    .customer-addon .input-group {
      flex-wrap: nowrap;
      gap: 0;
    }
  }
</style>

<div class="invoice-form">

  <?php
  $formOptions = ['id' => 'invoice-form'];
  if ($isDuplicate) {
    $formOptions['action'] = ['invoice/create'];
  }
  $form = ActiveForm::begin($formOptions);
  ?>

  <?php if (Yii::$app->request->isAjax): ?>
    <?= Html::hiddenInput('_modal', '1') ?>
  <?php endif; ?>

  <?= $form->field($model, 'quotation_id')->hiddenInput()->label(false) ?>

  <div class="row">
    <div class="col-md-2">
      <?= $form->field($model, 'code')->textInput(['readonly' => true]) ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'date')->textInput([
        'data-provider' => 'flatpickr',
        'data-date-format' => 'Y-m-d',
        'data-altFormat' => 'd M, Y',
      ]) ?>
    </div>
    <div class="col-md-2 d-none">
      <?= $form->field($model, 'due_date')->textInput([
        'data-provider' => 'flatpickr',
        'data-date-format' => 'Y-m-d',
        'data-altFormat' => 'd M, Y',
      ]) ?>
    </div>
    <div class="col-md-4">
      <div class="customer-addon">
        <?= $form->field($model, 'customer_id', [
          'template' => "{label}<div class=\"input-group\">{input}<button type=\"button\" class=\"btn btn-outline-primary\" id=\"btn-quick-add-customer\" data-bs-toggle=\"popover\" data-bs-placement=\"bottom\" data-bs-html=\"true\" title=\"" . Html::encode(Yii::t('app', 'add_customer')) . "\"><i class=\"ri-user-add-line\"></i> " . Yii::t('app', 'add_customer') . "</button></div>{error}",
          'options' => ['class' => 'mb-0'],
        ])->dropDownList($customers, [
          'prompt' => Yii::t('app', 'select_customer'),
          'class' => 'form-control has-select2',
          'value' => $model->customer_id ?: 1,
          'id' => $customerSelectId,
        ]) ?>
      </div>
    </div>
    <div class="col-md-2 mt-3 mt-lg-0">
      <?= $form->field($model, 'phone')->textInput() ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'address')->textInput() ?>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-12 col-lg-8">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white d-flex align-items-center justify-content-between">
          <h5 class="mb-0"><?= Yii::t('app', 'all_items') ?></h5>
        </div>
        <div class="card-body">
          <div class="product-search-wrap">
            <input type="text" class="form-control product-search-input" id="product-search-input" placeholder="<?= Html::encode(Yii::t('app', 'search')) ?>...">
          </div>
          <div class="product-grid" id="product-grid"></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-lg-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white">
          <h6 class="mb-0"><?= Yii::t('app', 'selected_items') ?></h6>
        </div>
        <div class="card-body">
          <div id="selected-items-list" class="selected-items-list"></div>
          <div id="selected-items-empty" class="selected-items-empty"><?= Yii::t('app', 'no_data_available') ?></div>
        </div>
      </div>
    </div>
  </div>

  <div id="invoice-items-hidden-inputs"></div>

  <div class="row mt-4">
    <div class="col-md-6">
      <div class="row">
        <div class="col-md-6">
          <?= $form->field($model, 'prepared_by_id')->dropDownList($preparedBys, [
            'prompt' => Yii::t('app', 'select_prepared_by'),
            'class' => 'form-control has-select2',
          ]) ?>
        </div>
        <div class="col-md-6">
          <?= $form->field($model, 'delivery_person_id')->dropDownList($deliveryPersons, [
            'prompt' => Yii::t('app', 'select_person'),
            'class' => 'form-control has-select2',
          ]) ?>
        </div>
      </div>
      <?= $form->field($model, 'remark')->textarea(['rows' => 4]) ?>
    </div>
    <div class="col-md-6">
      <div class="card p-3 bg-light">
        <div class="d-flex justify-content-between mb-2">
          <span class="fw-bold fs-5 text-primary"><?= Yii::t('app', 'sub_total') ?>:</span>
          <span id="sub-total-display" class="fw-bold fs-5 text-primary">0</span>
        </div>
        <?= $form
          ->field($model, 'sub_total')
          ->hiddenInput(['id' => 'sub-total-input'])
          ->label(false) ?>

        <div class="row mb-2 align-items-center">
          <div class="col-6 fw-bold fs-6"><?= Yii::t('app', 'total_discount') ?>:</div>
          <div class="col-6">
            <?= Html::activeTextInput($model, 'discount_amount', [
              'class' => 'form-control form-control-sm text-end',
              'id' => 'discount-amount-input',
              'type' => 'number',
              'step' => '0.01',
              'min' => 0,
            ]) ?>
          </div>
        </div>

        <div class="row mb-2">
          <div class="col-6"><?= Yii::t('app', 'delivery_fee') ?>:</div>
          <div class="col-6">
            <?= Html::activeTextInput($model, 'delivery_fee', [
              'class' => 'form-control form-control-sm text-end cost-calc',
              'type' => 'number',
              'step' => '0.01',
            ]) ?>
          </div>
        </div>

        <div class="row mb-2">
          <div class="col-6"><?= Yii::t('app', 'extra_charge') ?>:</div>
          <div class="col-6">
            <?= Html::activeTextInput($model, 'extra_charge', [
              'class' => 'form-control form-control-sm text-end cost-calc',
              'type' => 'number',
              'step' => '0.01',
            ]) ?>
          </div>
        </div>

        <div class="d-flex justify-content-between mt-2 pt-2 border-top text-success">
          <span class="h4 fw-bold"><?= Yii::t('app', 'grand_total') ?>:</span>
          <span class="h4 fw-bold" id="grand-total-display">0</span>
        </div>
        <?= $form
          ->field($model, 'grand_total')
          ->hiddenInput(['id' => 'grand-total-input'])
          ->label(false) ?>
      </div>
    </div>
  </div>

  <div class="d-flex mt-4 gap-3">
    <?php if (Yii::$app->request->isAjax): ?>
      <?= Html::button(
        Yii::t('app', 'cancel'),
        [
          'class' => 'btn btn-light px-5 rounded-pill',
          'data-bs-dismiss' => 'modal',
        ],
      ) ?>
    <?php else: ?>
      <?= Html::a(
        Yii::t('app', 'cancel'),
        ['index'],
        ['class' => 'btn btn-light px-5 rounded-pill'],
      ) ?>
    <?php endif; ?>
    <?php
    $submitLabel = $model->isNewRecord
      ? ($isDuplicate ? Yii::t('app', 'duplicate_invoice') : Yii::t('app', 'create_invoice'))
      : Yii::t('app', 'update_invoice');
    ?>
    <?= Html::submitButton($submitLabel, [
      'class' => 'btn btn-success text-uppercase rounded-pill px-5',
    ]) ?>
  </div>

  <?php ActiveForm::end(); ?>

</div>

<template id="quick-customer-popover-template">
  <form id="quick-customer-form" class="quick-customer-form" autocomplete="off">
    <div class="mb-2">
      <label class="form-label mb-1" for="quick-customer-name"><?= Yii::t('app', 'name') ?></label>
      <input type="text" class="form-control form-control-sm" id="quick-customer-name" maxlength="50" required>
    </div>
    <div class="mb-2">
      <label class="form-label mb-1" for="quick-customer-phone"><?= Yii::t('app', 'phone') ?></label>
      <input type="text" class="form-control form-control-sm" id="quick-customer-phone" maxlength="50">
    </div>
    <div class="mb-2">
      <label class="form-label mb-1" for="quick-customer-address"><?= Yii::t('app', 'address') ?></label>
      <textarea class="form-control form-control-sm" id="quick-customer-address" rows="2" maxlength="255"></textarea>
    </div>
    <div class="d-flex justify-content-end gap-2">
      <button type="button" class="btn btn-light btn-sm" id="quick-customer-cancel"><?= Yii::t('app', 'cancel') ?></button>
      <button type="submit" class="btn btn-primary btn-sm" id="quick-customer-save"><?= Yii::t('app', 'save') ?></button>
    </div>
  </form>
</template>

<template id="quick-product-popover-template">
  <form id="quick-product-form" class="quick-product-form" autocomplete="off">
    <div class="mb-2">
      <label class="form-label mb-1" for="quick-product-name"><?= Yii::t('app', 'name') ?></label>
      <input type="text" class="form-control form-control-sm" id="quick-product-name" maxlength="120" required>
    </div>
    <div class="mb-2">
      <label class="form-label mb-1" for="quick-product-price"><?= Yii::t('app', 'price') ?></label>
      <input type="number" class="form-control form-control-sm" id="quick-product-price" min="0.01" step="0.01" required>
    </div>
    <div class="d-flex justify-content-end gap-2">
      <button type="button" class="btn btn-light btn-sm" id="quick-product-cancel"><?= Yii::t('app', 'cancel') ?></button>
      <button type="submit" class="btn btn-primary btn-sm" id="quick-product-save"><?= Yii::t('app', 'save') ?></button>
    </div>
  </form>
</template>

<?php
$productCatalogJs = json_encode($productCatalog, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$initialSelectedItemsJs = json_encode($initialSelectedItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$quickCustomerUrl = Url::to(['customer/ajax-request']);
$customerSelectJsId = $customerSelectId;
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
$qtyLabelJs = json_encode(Yii::t('app', 'qty'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$priceLabelJs = json_encode(Yii::t('app', 'price'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$selectItemAlertJs = json_encode(Yii::t('app', 'Please select at least one item.'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$noProductsFoundJs = json_encode(Yii::t('app', 'no_data_available'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$addNewProductLabelJs = json_encode(Yii::t('app', 'add_new_product'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$productPlaceholderImageJs = json_encode((string) (Yii::$app->params['notFoundImage'] ?? ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
$js = <<<JS
var productCatalog = $productCatalogJs || [];
var selectedItems = $initialSelectedItemsJs || [];
var quickCustomerUrl = '$quickCustomerUrl';
var customerSelectId = '$customerSelectJsId';
var csrfParam = '$csrfParam';
var csrfToken = '$csrfToken';
var qtyLabel = $qtyLabelJs;
var priceLabel = $priceLabelJs;
var selectItemAlert = $selectItemAlertJs;
var noProductsFoundLabel = $noProductsFoundJs;
var addNewProductLabel = $addNewProductLabelJs;
var productPlaceholderImage = $productPlaceholderImageJs;

function escapeHtml(value) {
    return String(value == null ? '' : value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function toNumber(value, fallback) {
    var parsed = parseFloat(value);
    if (isNaN(parsed)) {
        return fallback;
    }
    return parsed;
}

  function normalizeProductId(value) {
    if (value === null || value === undefined) {
      return '';
    }
    return String(value).trim();
  }

  function toPostProductId(value) {
    var parsed = parseInt(value, 10);
    if (isNaN(parsed) || parsed <= 0) {
      return '';
    }
    return String(parsed);
  }

function formatMoney(value) {
    var amount = Math.max(0, toNumber(value, 0));
    return '៛ ' + Math.round(amount).toLocaleString('en-US', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    });
}

function findProduct(productId) {
  var wantedId = normalizeProductId(productId);
    for (var i = 0; i < productCatalog.length; i++) {
    if (normalizeProductId(productCatalog[i].id) === wantedId) {
            return productCatalog[i];
        }
    }
    return null;
}

function normalizeSelectedItems() {
    var merged = {};
    selectedItems.forEach(function(item) {
        var key = String(item.productId || item.productName || Math.random());
        if (!merged[key]) {
            merged[key] = {
            productId: normalizeProductId(item.productId || ''),
                productName: String(item.productName || ''),
                sku: String(item.sku || ''),
                unit: String(item.unit || 'unit'),
                quantity: Math.max(1, toNumber(item.quantity, 1)),
                fullPrice: Math.max(0, toNumber(item.fullPrice, 0)),
                cost: Math.max(0, toNumber(item.cost, 0)),
            };
            return;
        }
        merged[key].quantity += Math.max(1, toNumber(item.quantity, 1));
    });

    selectedItems = Object.keys(merged).map(function(key) {
        return merged[key];
    });
}

function renderProductGrid() {
    var grid = $('#product-grid');
    if (!grid.length) {
        return;
    }

  var keyword = String($('#product-search-input').val() || '').toLowerCase().trim();
  var filteredProducts = productCatalog.filter(function(product) {
    if (!keyword) {
      return true;
    }
    var name = String(product.name || '').toLowerCase();
    var sku = String(product.sku || '').toLowerCase();
    return name.indexOf(keyword) !== -1 || sku.indexOf(keyword) !== -1;
  });

    var html =
      '<div class="product-card product-card-add add-product-card" role="button" tabindex="0" title="' + escapeHtml(addNewProductLabel) + '">' +
        '<div class="product-card-media product-card-media-add">' +
        '<i class="ri-add-line product-card-add-icon"></i>' +
        '</div>' +
      '<div class="product-card-name">' + escapeHtml(addNewProductLabel) + '</div>' +
        '</div>';

    if (!filteredProducts.length) {
        html += '<div class="product-grid-empty">' + escapeHtml(noProductsFoundLabel) + '</div>';
        grid.html(html);
        return;
    }

  filteredProducts.forEach(function(product) {
      var imageSrc = String(product.image || '').trim();
      if (!imageSrc) {
        imageSrc = productPlaceholderImage;
      }
        html +=
            '<div class="product-card" data-product-id="' + escapeHtml(product.id) + '">' +
        '<div class="product-card-media">' +
      '<img class="product-card-image" src="' + escapeHtml(imageSrc) + '" alt="' + escapeHtml(product.name || 'product') + '">' +
    '<div class="product-card-price">' + escapeHtml(formatMoney(product.price)) + '</div>' +
            '</div>' +
            '<div class="product-card-name">' + escapeHtml(product.name || '') + '</div>' +
            '</div>';
    });
    grid.html(html);
}

function syncHiddenInvoiceItems() {
    var container = $('#invoice-items-hidden-inputs');
    if (!container.length) {
        return;
    }

    var html = '';
    selectedItems.forEach(function(item, index) {
        var unit = item.unit || 'unit';
        var cost = Math.max(0, toNumber(item.cost, 0));
        var fullPrice = Math.max(0, toNumber(item.fullPrice, 0));
        var quantity = Math.max(1, toNumber(item.quantity, 1));
        var productId = toPostProductId(item.productId);

        html += '<input type="hidden" name="InvoiceItem[' + index + '][product_id]" value="' + escapeHtml(productId) + '">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][product_name]" value="' + escapeHtml(item.productName) + '">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][sku]" value="' + escapeHtml(item.sku || '') + '">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][unit]" value="' + escapeHtml(unit) + '">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][quantity]" value="' + escapeHtml(quantity) + '">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][description]" value="">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][discount_type]" value="fixed">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][discount]" value="0">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][full_price]" value="' + escapeHtml(fullPrice) + '">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][cost]" value="' + escapeHtml(cost) + '">';
        html += '<input type="hidden" name="InvoiceItem[' + index + '][price]" value="' + escapeHtml(fullPrice) + '">';
    });

    container.html(html);
}

function renderSelectedItems() {
    var list = $('#selected-items-list');
    var empty = $('#selected-items-empty');
    if (!list.length) {
        return;
    }

    if (!selectedItems.length) {
        list.html('');
        empty.show();
        syncHiddenInvoiceItems();
        calculateTotals();
        return;
    }

    empty.hide();

    var html = '';
    selectedItems.forEach(function(item, index) {
        var lineTotal = toNumber(item.quantity, 0) * toNumber(item.fullPrice, 0);
        html +=
            '<div class="selected-item-row" data-index="' + index + '">' +
            '<div class="selected-item-top">' +
            '<div class="selected-item-name">' + escapeHtml(item.productName) + '</div>' +
        '<div class="selected-item-total">' + escapeHtml(formatMoney(lineTotal)) + '</div>' +
            '</div>' +
            '<div class="selected-item-controls">' +
            '<div class="qty-inline-group">' +
            '<span class="qty-inline-label">' + escapeHtml(qtyLabel) + '</span>' +
            '<div class="qty-stepper">' +
            '<button type="button" class="qty-stepper-btn item-qty-minus">-</button>' +
            '<input type="number" min="1" step="1" class="qty-stepper-input item-qty-input" value="' + escapeHtml(item.quantity) + '">' +
            '<button type="button" class="qty-stepper-btn item-qty-plus">+</button>' +
            '</div>' +
            '</div>' +
            '<div class="price-inline-group">' +
            '<span class="price-inline-label">' + escapeHtml(priceLabel) + '</span>' +
            '<input type="number" min="0" step="0.01" class="form-control item-price-input price-inline-input" value="' + escapeHtml(item.fullPrice) + '">' +
            '</div>' +
            '<button type="button" class="btn btn-sm btn-outline-danger selected-item-remove item-remove-btn"><i class="ri-delete-bin-line"></i></button>' +
            '</div>' +
            '</div>';
    });

    list.html(html);
    syncHiddenInvoiceItems();
    calculateTotals();
}

function addProductToSelection(productId) {
    var product = findProduct(productId);
    if (!product) {
        return;
    }

    var found = selectedItems.find(function(item) {
      return normalizeProductId(item.productId) === normalizeProductId(product.id);
    });

    if (found) {
        found.quantity = Math.max(1, toNumber(found.quantity, 1)) + 1;
    } else {
        selectedItems.push({
        productId: normalizeProductId(product.id),
            productName: String(product.name || ''),
            sku: String(product.sku || ''),
            unit: 'unit',
            quantity: 1,
            fullPrice: Math.max(0, toNumber(product.price, 0)),
            cost: Math.max(0, toNumber(product.cost, toNumber(product.price, 0))),
        });
    }

    renderSelectedItems();
}

function calculateTotals() {
    var subTotal = 0;
    selectedItems.forEach(function(item) {
        var qty = Math.max(1, toNumber(item.quantity, 1));
        var price = Math.max(0, toNumber(item.fullPrice, 0));
        subTotal += qty * price;
    });

    var discountInput = $('[name="Invoice[discount_amount]"]');
    var discountAmount = Math.max(0, toNumber(discountInput.val(), 0));
    if (discountAmount > subTotal) {
        discountAmount = subTotal;
        discountInput.val(discountAmount.toFixed(0));
    }

    $('#sub-total-display').text(formatMoney(subTotal));
    $('#sub-total-input').val(subTotal);

    var deliveryFee = toNumber($('[name="Invoice[delivery_fee]"]').val(), 0);
    var extraCharge = toNumber($('[name="Invoice[extra_charge]"]').val(), 0);
    var grandTotal = subTotal - discountAmount + deliveryFee + extraCharge;

    $('#grand-total-display').text(formatMoney(grandTotal));
    $('#grand-total-input').val(grandTotal);
}

normalizeSelectedItems();
renderProductGrid();
renderSelectedItems();

$(document).on('click', '.product-card', function() {
    addProductToSelection($(this).data('product-id'));
});

$(document).on('input', '#product-search-input', function() {
  renderProductGrid();
});

$(document).on('input change', '.item-qty-input', function() {
    var row = $(this).closest('.selected-item-row');
    var idx = parseInt(row.data('index'), 10);
    if (isNaN(idx) || !selectedItems[idx]) {
        return;
    }
    selectedItems[idx].quantity = Math.max(1, toNumber($(this).val(), 1));
    renderSelectedItems();
});

  $(document).on('click', '.item-qty-minus', function() {
    var row = $(this).closest('.selected-item-row');
    var idx = parseInt(row.data('index'), 10);
    if (isNaN(idx) || !selectedItems[idx]) {
      return;
    }
    selectedItems[idx].quantity = Math.max(1, toNumber(selectedItems[idx].quantity, 1) - 1);
    renderSelectedItems();
  });

  $(document).on('click', '.item-qty-plus', function() {
    var row = $(this).closest('.selected-item-row');
    var idx = parseInt(row.data('index'), 10);
    if (isNaN(idx) || !selectedItems[idx]) {
      return;
    }
    selectedItems[idx].quantity = Math.max(1, toNumber(selectedItems[idx].quantity, 1) + 1);
    renderSelectedItems();
  });

$(document).on('input change', '.item-price-input', function() {
    var row = $(this).closest('.selected-item-row');
    var idx = parseInt(row.data('index'), 10);
    if (isNaN(idx) || !selectedItems[idx]) {
        return;
    }
    selectedItems[idx].fullPrice = Math.max(0, toNumber($(this).val(), 0));
    renderSelectedItems();
});

$(document).on('click', '.item-remove-btn', function() {
    var row = $(this).closest('.selected-item-row');
    var idx = parseInt(row.data('index'), 10);
    if (isNaN(idx)) {
        return;
    }
    selectedItems.splice(idx, 1);
    renderSelectedItems();
});

$(document).on('input change', '[name="Invoice[discount_amount]"], .cost-calc', function() {
    calculateTotals();
});

$('#invoice-form').on('submit', function(e) {
  normalizeSelectedItems();
  syncHiddenInvoiceItems();

  if (!selectedItems.length) {
    e.preventDefault();
    alert(selectItemAlert);
    return false;
  }

  return true;
});

$('#invoice-date').on('change', function() {
    var date = $(this).val();
    if (date) {
        var dueDateElem = document.querySelector('#invoice-due_date');
        if (dueDateElem && dueDateElem._flatpickr) {
            dueDateElem._flatpickr.set('minDate', date);
        }
    }
});

var popoverTrigger = document.getElementById('btn-quick-add-customer');
var quickCustomerPopover = null;
var quickProductPopover = null;
var quickProductPopoverTrigger = null;

function bindQuickProductPopoverEvents() {
  var popoverEl = null;
  var popovers = document.querySelectorAll('.popover');
  for (var i = 0; i < popovers.length; i++) {
    if (popovers[i].querySelector('#quick-product-form')) {
      popoverEl = popovers[i];
      break;
    }
  }
  if (!popoverEl) {
    return;
  }

  var form = popoverEl.querySelector('#quick-product-form');
  var cancelBtn = popoverEl.querySelector('#quick-product-cancel');
  var saveBtn = popoverEl.querySelector('#quick-product-save');
  var nameInput = popoverEl.querySelector('#quick-product-name');
  var priceInput = popoverEl.querySelector('#quick-product-price');

  if (!form || !nameInput || !priceInput) {
    return;
  }

  nameInput.focus();

  if (cancelBtn) {
    cancelBtn.addEventListener('click', function() {
      if (quickProductPopover) {
        quickProductPopover.hide();
      }
    });
  }

  form.addEventListener('submit', function(e) {
    e.preventDefault();

    var name = (nameInput.value || '').trim();
    var price = Math.max(0, toNumber(priceInput.value, 0));

    if (!name) {
      nameInput.focus();
      return;
    }

    if (price <= 0) {
      priceInput.focus();
      return;
    }

    if (saveBtn) {
      saveBtn.disabled = true;
    }

    var customId = 'custom-' + Date.now();
    var customProduct = {
      id: customId,
      name: name,
      sku: '',
      image: productPlaceholderImage,
      price: price,
      cost: price,
    };

    productCatalog.unshift(customProduct);
    selectedItems.push({
      productId: '',
      productName: name,
      sku: '',
      unit: 'unit',
      quantity: 1,
      fullPrice: price,
      cost: price,
    });

    if (quickProductPopover) {
      quickProductPopover.hide();
    }

    renderProductGrid();
    renderSelectedItems();
  });
}

function bindQuickCustomerPopoverEvents() {
    var popoverEl = document.querySelector('.popover');
    if (!popoverEl) {
        return;
    }

    var form = popoverEl.querySelector('#quick-customer-form');
    var cancelBtn = popoverEl.querySelector('#quick-customer-cancel');
    var saveBtn = popoverEl.querySelector('#quick-customer-save');
    var nameInput = popoverEl.querySelector('#quick-customer-name');
    var phoneInput = popoverEl.querySelector('#quick-customer-phone');
    var addressInput = popoverEl.querySelector('#quick-customer-address');

    if (!form || !nameInput) {
        return;
    }

    nameInput.focus();

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            if (quickCustomerPopover) {
                quickCustomerPopover.hide();
            }
        });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        var name = (nameInput.value || '').trim();
        var phone = (phoneInput && phoneInput.value ? phoneInput.value : '').trim();
        var address = (addressInput && addressInput.value ? addressInput.value : '').trim();

        if (!name) {
            nameInput.focus();
            return;
        }

        if (saveBtn) {
            saveBtn.disabled = true;
        }

        var payload = new URLSearchParams();
        payload.append('mode', 'quick-create-customer');
        payload.append('name', name);
        payload.append('phone', phone);
        payload.append('address', address);
        payload.append(csrfParam, csrfToken);

        fetch(quickCustomerUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: payload.toString()
        })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (!data || !data.success || !data.customer) {
                    throw new Error(data && data.message ? data.message : 'Failed to create customer.');
                }

                var customerSelect = $('#' + customerSelectId);
                if (customerSelect.length) {
                    var optionExists = customerSelect.find('option[value="' + data.customer.id + '"]').length > 0;
                    if (!optionExists) {
                        customerSelect.append(new Option(data.customer.name, data.customer.id, false, false));
                    }
                    customerSelect.val(String(data.customer.id)).trigger('change');
                }

                if (quickCustomerPopover) {
                    quickCustomerPopover.hide();
                }
            })
            .catch(function(error) {
                alert(error.message || 'Failed to create customer.');
            })
            .finally(function() {
                if (saveBtn) {
                    saveBtn.disabled = false;
                }
            });
    });
}

if (popoverTrigger && window.bootstrap && window.bootstrap.Popover) {
    quickCustomerPopover = new bootstrap.Popover(popoverTrigger, {
        html: true,
        sanitize: false,
        trigger: 'click',
        placement: 'bottom',
        content: function() {
            var template = document.getElementById('quick-customer-popover-template');
            return template ? template.innerHTML : '';
        }
    });

    popoverTrigger.addEventListener('shown.bs.popover', function() {
        bindQuickCustomerPopoverEvents();
    });
}

  $(document).on('click', '.add-product-card', function() {
    if (!(window.bootstrap && window.bootstrap.Popover)) {
      return;
    }

    var trigger = this;

    if (quickProductPopover && quickProductPopoverTrigger !== trigger) {
      quickProductPopover.dispose();
      quickProductPopover = null;
      quickProductPopoverTrigger = null;
    }

    if (!quickProductPopover) {
      quickProductPopover = new bootstrap.Popover(trigger, {
        html: true,
        sanitize: false,
        trigger: 'manual',
        placement: 'bottom',
        content: function() {
          var template = document.getElementById('quick-product-popover-template');
          return template ? template.innerHTML : '';
        }
      });
      quickProductPopoverTrigger = trigger;
      trigger.addEventListener('shown.bs.popover', function() {
        bindQuickProductPopoverEvents();
      }, { once: true });
    }

    quickProductPopover.toggle();
  });
JS;
$this->registerJs($js);
?>