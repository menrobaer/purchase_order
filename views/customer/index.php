<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\CustomerSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'customers');
$this->params['breadcrumbs'][] = $this->title;

echo \app\widgets\Modal::widget([
  'id' => 'modal-customer',
  'size' => 'modal-md',
]);
?>
<div class="customer-index">
  <?php Pjax::begin(['id' => 'customer-pjax-container']); ?>
  <div class="card">
    <div class="card-body">
      <div class="card-header border-0">
        <div class="row g-4">
          <div class="col-sm-auto">
            <div>
              <?= Html::button(
                '<i class="ri-add-line align-bottom me-1"></i> ' . Yii::t('app', 'add_customer'),
                [
                  'class' => 'btn btn-success',
                  'data' => [
                    'bs-toggle' => 'modal',
                    'bs-target' => '#modal-customer',
                    'title' => Yii::t('app', 'add_new_customer'),
                    'url' => Url::to(['create']),
                  ],
                ],
              ) ?>
            </div>
          </div>
          <div class="col-sm">
            <div class="d-flex justify-content-sm-end">
              <?= $this->render('_search', [
                'model' => $searchModel,
              ]) ?>
            </div>
          </div>
        </div>
      </div>
      <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => [
          'id' => 'table-customer-list',
          'class' =>
          'table table-hover table-striped align-middle table-nowrap mb-0',
        ],
        'layout' => "
            <div class='table-responsive'>
                {items}
            </div>
            <hr>
            <div class='row small text-muted'>
                <div class='col-md-6'>
                    {summary}
                </div>
                <div class='col-md-6 text-end'>
                    {pager}
                </div>
            </div>
        ",
        'pager' => [
          'class' => \yii\bootstrap5\LinkPager::class,
          'options' => ['class' => 'pagination justify-content-end'],
          'maxButtonCount' => 5,
          'linkOptions' => ['class' => 'page-link', 'data-pjax' => 1],
        ],
        'columns' => [
          ['class' => 'yii\grid\SerialColumn'],
          'name',
          'phone',
          [
            'attribute' => 'status',
            'format' => 'raw',
            'value' => function ($model) {
              return $model->getStatusBadge();
            },
          ],
          [
            'class' => 'yii\grid\ActionColumn',
            'header' => Yii::t('app', 'actions'),
            'headerOptions' => [
              'class' => 'text-center',
              'style' => 'width: 120px',
            ],
            'contentOptions' => ['class' => 'text-center'],
            'template' => '{update} {delete}',
            'buttons' => [
              'update' => function ($url, $model) {
                return Html::button('<i class="ri ri-pencil-line"></i>', [
                  'class' => 'btn btn-sm btn-outline-primary me-1',
                  'data' => [
                    'bs-toggle' => 'modal',
                    'bs-target' => '#modal-customer',
                    'title' => Yii::t('app', 'update_customer') . ' : ' . $model->name,
                    'url' => Url::to(['update', 'id' => $model->id]),
                  ],
                ]);
              },
              'delete' => function ($url, $model) {
                if ($model->isUsed()) {
                  return Html::a(
                    '<i class="ri ri-delete-bin-2-line"></i>',
                    '#',
                    [
                      'title' => Yii::t('app', 'delete'),
                      'class' =>
                      'btn btn-sm btn-outline-danger disabled',
                      'data-bs-toggle' => 'tooltip',
                      'data-bs-placement' => 'top',
                      'data-bs-title' => Yii::t('app', 'customer_in_use'),
                    ],
                  );
                }
                return Html::a(
                  '<i class="ri ri-delete-bin-2-line"></i>',
                  $url,
                  [
                    'title' => Yii::t('app', 'delete'),
                    'class' => 'btn btn-sm btn-outline-danger sa-delete',
                    'data-pjax' => '0',
                    'data-name' => $model->name,
                    'data-pjax-container' => '#customer-pjax-container',
                  ],
                );
              },
            ],
          ],
        ],
      ]) ?>

    </div>
  </div>
  <?php Pjax::end(); ?>
</div>