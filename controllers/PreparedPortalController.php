<?php

namespace app\controllers;

use app\models\Invoice;
use app\models\InvoiceItem;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class PreparedPortalController extends Controller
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
            'actions' => ['index', 'view', 'check-item', 'logout'],
            'allow' => true,
            'roles' => ['@'],
          ],
        ],
      ],
      'verbs' => [
        'class' => VerbFilter::class,
        'actions' => [
          'check-item' => ['POST'],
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
    $this->layout = 'prepared-portal';
    $this->ensurePreparedRole();

    $validFilters = ['all', 'in_preparing', 'ready', 'finished'];
    if (!in_array($status, $validFilters, true)) {
      $status = 'all';
    }

    $startDate = date('Y-m-d', strtotime('-1 day'));

    $baseQuery = Invoice::find()
      ->where(['prepared_by_id' => Yii::$app->user->id])
      ->andWhere(['not in', 'status', [Invoice::STATUS_CANCELLED, Invoice::STATUS_DELETED]])
      ->andWhere(['>=', 'date', $startDate]);

    $counts = [
      'all' => (clone $baseQuery)->count(),
      'in_preparing' => (clone $baseQuery)
        ->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_NOT_STARTED])
        ->count(),
      'ready' => (clone $baseQuery)
        ->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY])
        ->count(),
      'finished' => (clone $baseQuery)
        ->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_FINISHED])
        ->count(),
    ];

    $listQuery = clone $baseQuery;
    if ($status === 'in_preparing') {
      $listQuery->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_NOT_STARTED]);
    } elseif ($status === 'ready') {
      $listQuery->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY]);
    } elseif ($status === 'finished') {
      $listQuery->andWhere(['delivery_status' => Invoice::DELIVERY_STATUS_FINISHED]);
    }

    $invoices = $listQuery
      ->with(['customer', 'items'])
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

  public function actionView($id)
  {
    $this->layout = 'prepared-portal';
    $this->ensurePreparedRole();

    $invoice = Invoice::find()
      ->with(['customer', 'items'])
      ->where([
        'id' => $id,
        'prepared_by_id' => Yii::$app->user->id,
      ])
      ->one();

    if ($invoice === null) {
      throw new NotFoundHttpException(Yii::t('app', 'invoice_not_found'));
    }

    return $this->render('view', [
      'invoice' => $invoice,
    ]);
  }

  public function actionCheckItem($invoiceId, $itemId)
  {
    $this->ensurePreparedRole();

    $invoice = Invoice::findOne([
      'id' => $invoiceId,
      'prepared_by_id' => Yii::$app->user->id,
    ]);

    if ($invoice === null) {
      throw new NotFoundHttpException(Yii::t('app', 'invoice_not_found'));
    }

    $item = InvoiceItem::findOne([
      'id' => $itemId,
      'invoice_id' => $invoice->id,
    ]);

    if ($item === null) {
      throw new NotFoundHttpException(Yii::t('app', 'invoice_item_not_found'));
    }

    if ((int) $item->prepared_checked === 0) {
      $item->prepared_checked = 1;
      $item->save(false, ['prepared_checked']);
    }

    $totalItems = (int) InvoiceItem::find()->where(['invoice_id' => $invoice->id])->count();
    $checkedItems = (int) InvoiceItem::find()->where([
      'invoice_id' => $invoice->id,
      'prepared_checked' => 1,
    ])->count();

    if ($totalItems > 0 && $checkedItems === $totalItems) {
      if ((int) $invoice->delivery_status === Invoice::DELIVERY_STATUS_NOT_STARTED) {
        $invoice->delivery_status = Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY;
        $invoice->save(false, ['delivery_status']);
      }

      Yii::$app->session->setFlash('success', Yii::t('app', 'invoice_ready_for_delivery'));
    } else {
      Yii::$app->session->setFlash('success', Yii::t('app', 'item_marked_prepared'));
    }

    Yii::$app->utils->insertActivityLog([
      'controller' => 'prepared-portal',
      'action' => 'check-item',
      'method' => 'POST',
      'params' => [
        'invoice_id' => $invoice->id,
        'item_id' => $item->id,
        'user_id' => Yii::$app->user->id,
      ],
    ]);

    return $this->redirect(['view', 'id' => $invoice->id]);
  }

  public function actionLogout()
  {
    Yii::$app->user->logout();
    return $this->redirect(['login']);
  }

  private function ensurePreparedRole()
  {
    if (Yii::$app->user->isGuest || (int) (Yii::$app->user->identity->role_id ?? 0) !== 4) {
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
