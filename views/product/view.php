<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use app\models\Inventory;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// Check if product has inventory records
$inventoryCount = $model->getInventories()->count();
$isProductUsed = $inventoryCount > 0;

/** @var app\components\Utils $utils */
$utils = Yii::$app->utils;

echo \app\widgets\Modal::widget([
  'id' => 'modal-product',
  'size' => 'modal-md',
]);
?>

<div class="product-view">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header border-bottom-dashed d-flex justify-content-between align-items-center py-3">
          <div>
            <h5 class="card-title mb-0 fw-bold"><?= Html::encode(
                                                  $this->title,
                                                ) ?></h5>
            <small class="text-muted">SKU: <span class="fw-semibold"><?= Html::encode(
                                                                        $model->sku,
                                                                      ) ?></span></small>
          </div>
          <div class="d-flex gap-2">
            <?= Html::button(
              '<i class="ri-edit-line me-1"></i> Update',
              [
                'class' => 'btn btn-primary btn-sm',
                'data' => [
                  'bs-toggle' => 'modal',
                  'bs-target' => '#modal-product',
                  'title' => 'Update Item : ' . $model->name,
                  'url' => Url::to(['update', 'id' => $model->id]),
                ],
              ],
            ) ?>
            <?php if ($isProductUsed): ?>
              <?= Html::button(
                '<i class="ri-delete-bin-line me-1"></i> Delete',
                [
                  'class' => 'btn btn-danger btn-sm disabled',
                  'title' =>
                  'Product cannot be deleted because it has been used in ' .
                    $inventoryCount .
                    ' transaction(s)',
                  'data-bs-toggle' => 'tooltip',
                ],
              ) ?>
            <?php else: ?>
              <?= Html::a(
                '<i class="ri-delete-bin-line me-1"></i> Delete',
                ['delete', 'id' => $model->id],
                [
                  'class' => 'btn btn-danger btn-sm',
                  'data' => [
                    'confirm' =>
                    'Are you sure you want to delete this item?',
                    'method' => 'post',
                  ],
                ],
              ) ?>
            <?php endif; ?>
          </div>
        </div>

        <div class="card-body p-4">
          <div class="row g-4">
            <!-- Left: Image & Stock Summary -->
            <div class="col-lg-3">
              <!-- Product Image -->
              <div class="text-center mb-4">
                <?= Html::img($model->getImagePath(), [
                  'class' =>
                  'img-fluid rounded border border-light shadow-sm',
                  'style' =>
                  'max-height: 280px; object-fit: contain;',
                  'alt' => $model->name,
                ]) ?>
              </div>
            </div>
            <div class="col-lg-3">
              <!-- Stock Valuation Box -->
              <div class="card bg-danger-subtle border-0">
                <div class="card-body text-center">
                  <h6 class="text-muted text-uppercase mb-2 fw-semibold">Cost Value</h6>
                  <h3 class="fw-bold text-danger mb-0">
                    <?= $utils->khrFormat(
                      $model->cost
                    ) ?>
                  </h3>
                  <small class="text-muted">@ Cost Price</small>
                </div>
              </div>
              <div class="card bg-info-subtle border-0">
                <div class="card-body text-center">
                  <h6 class="text-muted text-uppercase mb-2 fw-semibold">Sale Value</h6>
                  <h3 class="fw-bold text-info mb-0">
                    <?= $utils->khrFormat(
                      $model->price,
                    ) ?>
                  </h3>
                  <small class="text-muted">@ Sale Price</small>
                </div>
              </div>
            </div>
            <!-- Right: Product Details -->
            <div class="col-lg-6">
              <!-- Product Information Table -->
              <div class="table-responsive">
                <table class="table table-borderless table-sm">
                  <tbody>
                    <tr>
                      <td class="fw-semibold text-muted" style="width: 30%;">Product Name</td>
                      <td><?= Html::encode(
                            $model->name,
                          ) ?></td>
                    </tr>
                    <tr class="border-bottom">
                      <td class="fw-semibold text-muted">SKU</td>
                      <td><?= Html::encode(
                            $model->sku,
                          ) ?></td>
                    </tr>
                    <tr class="border-bottom">
                      <td class="fw-semibold text-muted">Description</td>
                      <td><?= nl2br(
                            Html::encode($model->description),
                          ) ?></td>
                    </tr>
                    <tr>
                      <td class="fw-semibold text-muted">Status</td>
                      <td> <?= $model->getStatusBadge() ?></td>
                    </tr>
                    <tr>
                      <td class="fw-semibold text-muted">Cost Price</td>
                      <td><span class="text-danger fw-bold"><?= $utils->khrFormat(
                                                              $model->cost,
                                                            ) ?></span></td>
                    </tr>
                    <tr class="border-bottom">
                      <td class="fw-semibold text-muted">Sale Price</td>
                      <td><span class="text-success fw-bold"><?= $utils->khrFormat(
                                                                $model->price,
                                                              ) ?></span></td>
                    </tr>
                    <tr>
                      <td class="fw-semibold text-muted">Margin</td>
                      <td>
                        <?php
                        $margin =
                          $model->price - $model->cost;
                        $marginPercent =
                          $model->cost > 0
                          ? ($margin / $model->cost) *
                          100
                          : 0;
                        ?>
                        <span class="fw-bold"><?= $utils->khrFormat(
                                                $margin,
                                              ) ?></span>
                        <span class="text-primary">(<?= number_format(
                                                      $marginPercent,
                                                      2,
                                                    ) ?>%)</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>