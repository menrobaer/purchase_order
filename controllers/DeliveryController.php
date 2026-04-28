<?php

namespace app\controllers;

use app\models\ActivityLog;
use app\models\Invoice;
use app\models\Outlet;
use Exception;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;

/**
 * DeliveryController handles delivery tracking and Kanban board management.
 */
class DeliveryController extends Controller
{
  /**
   * @inheritDoc
   */
  public function behaviors()
  {
    return [
      'verbs' => [
        'class' => VerbFilter::className(),
        'actions' => [
          'delete' => ['POST'],
        ],
      ],
    ];
  }

  /**
   * Display invoices as a Kanban board with 3 status columns.
   * @return string
   */
  public function actionIndex()
  {
    $this->layout = 'main';
    $outlet = Outlet::find()->one();
    $daysToShow = max(1, (int) ($outlet->delivery_invoice_days ?? 2));
    $startDate = date('Y-m-d', strtotime('-' . ($daysToShow - 1) . ' days'));

    // Fetch invoices by status
    $notStarted = Invoice::find()
      ->where(['delivery_status' => Invoice::DELIVERY_STATUS_NOT_STARTED])
      ->andWhere(['not in', 'status', [Invoice::STATUS_CANCELLED, Invoice::STATUS_DELETED]])
      ->andWhere(['>=', 'date', $startDate])
      ->orderBy(['created_at' => SORT_DESC])
      ->all();

    $inDelivery = Invoice::find()
      ->where(['delivery_status' => Invoice::DELIVERY_STATUS_IN_DELIVERY])
      ->andWhere(['not in', 'status', [Invoice::STATUS_CANCELLED, Invoice::STATUS_DELETED]])
      ->andWhere(['>=', 'date', $startDate])
      ->orderBy(['created_at' => SORT_DESC])
      ->all();

    $completed = Invoice::find()
      ->where(['delivery_status' => Invoice::DELIVERY_STATUS_FINISHED])
      ->andWhere(['not in', 'status', [Invoice::STATUS_CANCELLED, Invoice::STATUS_DELETED]])
      ->andWhere(['>=', 'date', $startDate])
      ->orderBy(['created_at' => SORT_DESC])
      ->all();

    $readyForDelivery = Invoice::find()
      ->where(['delivery_status' => Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY])
      ->andWhere(['not in', 'status', [Invoice::STATUS_CANCELLED, Invoice::STATUS_DELETED]])
      ->andWhere(['>=', 'date', $startDate])
      ->orderBy(['created_at' => SORT_DESC])
      ->all();

    return $this->render('index', [
      'notStarted' => $notStarted,
      'inDelivery' => $inDelivery,
      'completed' => $completed,
      'readyForDelivery' => $readyForDelivery,
      'daysToShow' => $daysToShow,
    ]);
  }

  /**
   * Update invoice status via AJAX (for drag-and-drop).
   * @return array
   */
  public function actionUpdateStatus()
  {
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    if (!Yii::$app->request->isAjax) {
      return ['success' => false, 'message' => 'Invalid request'];
    }

    $invoiceId = Yii::$app->request->post('invoice_id');
    $newStatus = Yii::$app->request->post('status');

    $validStatuses = [
      Invoice::DELIVERY_STATUS_NOT_STARTED,
      Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY,
      Invoice::DELIVERY_STATUS_IN_DELIVERY,
      Invoice::DELIVERY_STATUS_FINISHED,
    ];

    if (!in_array($newStatus, $validStatuses)) {
      return ['success' => false, 'message' => 'Invalid status'];
    }

    try {
      $invoice = Invoice::findOne($invoiceId);
      if (!$invoice) {
        return ['success' => false, 'message' => 'Invoice not found'];
      }

      $invoice->delivery_status = $newStatus;
      if ($invoice->save(false)) {
        Yii::$app->utils::insertActivityLog([
          'controller' => 'delivery',
          'action' => 'update-status',
          'method' => 'POST',
          'params' => ['id' => $invoiceId, 'new_status' => $newStatus],
        ]);
        return ['success' => true, 'message' => 'Status updated'];
      }
      return ['success' => false, 'message' => 'Failed to update status'];
    } catch (\Exception $e) {
      return ['success' => false, 'message' => $e->getMessage()];
    }
  }
}
