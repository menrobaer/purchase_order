<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\DeliveryPersonSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'delivery_persons');
$this->params['breadcrumbs'][] = $this->title;

echo \app\widgets\Modal::widget([
  'id' => 'modal-delivery-person',
  'size' => 'modal-md',
]);
?>
<div class="delivery-person-index">
  <?php Pjax::begin(['id' => 'delivery-person-pjax-container']); ?>
  <div class="card">
    <div class="card-body">
      <div class="card-header border-0">
        <div class="row g-4">
          <div class="col-sm-auto">
            <div>
              <?= Html::button(
                '<i class="ri-add-line align-bottom me-1"></i> ' . Yii::t('app', 'add_delivery_person'),
                [
                  'class' => 'btn btn-success',
                  'data' => [
                    'bs-toggle' => 'modal',
                    'bs-target' => '#modal-delivery-person',
                    'title' => Yii::t('app', 'add_delivery_person'),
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
          'id' => 'table-delivery-person-list',
          'class' => 'table table-hover table-striped align-middle table-nowrap mb-0',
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
                    'bs-target' => '#modal-delivery-person',
                    'title' => Yii::t('app', 'update') . ': ' . $model->name,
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
                      'class' => 'btn btn-sm btn-outline-danger disabled',
                      'data-bs-toggle' => 'tooltip',
                      'data-bs-placement' => 'top',
                      'data-bs-title' => Yii::t('app', 'delivery_person_in_use'),
                    ],
                  );
                }
                return Html::a(
                  '<i class="ri ri-delete-bin-2-line"></i>',
                  $url,
                  [
                    'class' => 'btn btn-sm btn-outline-danger sa-delete',
                    'data-pjax' => '0',
                    'data-name' => $model->name,
                    'data-pjax-container' => '#delivery-person-pjax-container',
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