<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Invoice $model */
/** @var bool $isDuplicate */

$isDuplicate = $isDuplicate ?? false;
$this->title = $isDuplicate ? Yii::t('app', 'duplicate_invoice') : Yii::t('app', 'create_invoice');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'invoices'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sale-create">
    <div class="card">
        <div class="card-header border-0 align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1"><?= Html::encode(
                                                        $this->title,
                                                    ) ?></h4>
        </div>
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
                'customers' => $customers,
                'deliveryPersons' => $deliveryPersons,
                'preparedBys' => $preparedBys,
                'products' => $products,
                'isDuplicate' => $isDuplicate ?? false,
                'items' => $items ?? null,
            ]) ?>
        </div>
    </div>
</div>