<?php

namespace app\controllers;

use app\models\Invoice;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class DeliveryPortalController extends Controller
{
  public function behaviors()
  {
    return [
      'access' => [
        'class' => AccessControl::class,
        'rules' => [
          [
            'actions' => ['login'],
            'allow' => true,
            'roles' => ['?', '@'],
          ],
          [
            'actions' => ['index', 'update-status', 'logout'],
            'allow' => true,
            'roles' => ['@'],
          ],
        ],
      ],
      'verbs' => [
        'class' => VerbFilter::class,
        'actions' => [
          'update-status' => ['POST'],
          'logout' => ['POST'],
        ],
      ],
    ];
  }

  public function actionLogin()
  {
    return $this->redirect(['site/login']);
  }

  public function actionIndex($status = 'all')
  {
    $this->layout = 'delivery-portal';
    $this->ensureDeliveryRole();

    $validFilters = ['all', 'not_started', 'ready_for_delivery', 'in_process', 'finished'];
    if (!in_array($status, $validFilters, true)) {
      $status = 'all';
    }

    // Show only invoices from the last 2 days (today + yesterday).
    $startDate = date('Y-m-d', strtotime('-1 day'));

    $baseQuery = Invoice::find()
      ->where(['delivery_person_id' => Yii::$app->user->id])
      ->andWhere(['not in', 'status', [Invoice::STATUS_CANCELLED, Invoice::STATUS_DELETED]])
      ->andWhere(['>=', 'date', $startDate]);

    $counts = [
      'all' => (clone $baseQuery)->count(),
      'not_started' => (clone $baseQuery)
        ->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_NOT_STARTED])
        ->count(),
      'ready_for_delivery' => (clone $baseQuery)
        ->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY])
        ->count(),
      'in_process' => (clone $baseQuery)
        ->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_IN_DELIVERY])
        ->count(),
      'finished' => (clone $baseQuery)
        ->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_FINISHED])
        ->count(),
    ];

    $listQuery = clone $baseQuery;
    if ($status === 'not_started') {
      $listQuery->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_NOT_STARTED]);
    } elseif ($status === 'ready_for_delivery') {
      $listQuery->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY]);
    } elseif ($status === 'in_process') {
      $listQuery->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_IN_DELIVERY]);
    } elseif ($status === 'finished') {
      $listQuery->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_FINISHED]);
    }

    $invoices = $listQuery
      ->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC])
      ->limit(200)
      ->all();

    return $this->render('index', [
      'userDisplayName' => $this->getCurrentUserDisplayName(),
      'status' => $status,
      'counts' => $counts,
      'invoices' => $invoices,
    ]);
  }

  public function actionUpdateStatus($id, $status)
  {
    $this->ensureDeliveryRole();

    $statusMap = [
      'in_process' => Invoice::DELIVERY_STATUS_IN_DELIVERY,
      'finished' => Invoice::DELIVERY_STATUS_FINISHED,
    ];

    if (!isset($statusMap[$status])) {
      Yii::$app->session->setFlash('warning', Yii::t('app', 'invalid_status'));
      return $this->redirect(['index']);
    }

    $invoice = Invoice::findOne([
      'id' => $id,
      'delivery_person_id' => Yii::$app->user->id,
    ]);

    if ($invoice === null) {
      throw new NotFoundHttpException(Yii::t('app', 'invoice_not_found'));
    }

    $targetStatus = $statusMap[$status];
    if (
      $targetStatus === Invoice::DELIVERY_STATUS_FINISHED &&
      (int) $invoice->delivery_status === Invoice::DELIVERY_STATUS_NOT_STARTED
    ) {
      Yii::$app->session->setFlash('warning', Yii::t('app', 'delivery_status_invalid_transition'));
      return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    if ((int) $invoice->delivery_status !== $targetStatus) {
      $invoice->delivery_status = $targetStatus;
      if ($invoice->save(false)) {
        Yii::$app->utils->insertActivityLog([
          'controller' => 'delivery-portal',
          'action' => 'update-status',
          'method' => 'POST',
          'params' => [
            'id' => $invoice->id,
            'user_id' => Yii::$app->user->id,
            'delivery_status' => $targetStatus,
          ],
        ]);
        Yii::$app->session->setFlash('success', Yii::t('app', 'delivery_status_updated'));
      } else {
        Yii::$app->session->setFlash('warning', Yii::t('app', 'delivery_status_update_failed'));
      }
    }

    return $this->redirect(Yii::$app->request->referrer ?: ['index']);
  }

  public function actionLogout()
  {
    Yii::$app->user->logout();
    return $this->redirect(['login']);
  }

  private function ensureDeliveryRole()
  {
    if (Yii::$app->user->isGuest || (int) (Yii::$app->user->identity->role_id ?? 0) !== 3) {
      throw new ForbiddenHttpException(Yii::t('app', 'forbidden_access'));
    }
  }

  private function getCurrentUserDisplayName()
  {
    $identity = Yii::$app->user->identity;
    if ($identity === null) {
      return '';
    }

    $firstName = trim((string) ($identity->first_name ?? ''));
    $lastName = trim((string) ($identity->last_name ?? ''));
    $fullName = trim($firstName . ' ' . $lastName);

    return $fullName !== '' ? $fullName : (string) ($identity->username ?? '');
  }
}
