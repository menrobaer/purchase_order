<?php

namespace app\controllers;

use app\models\ActivityLog;
use app\models\Customer;
use app\models\Product;
use app\models\InvoiceItem;
use app\models\Invoice;
use app\models\InvoicePayment;
use app\models\InvoiceSearch;
use app\models\PaymentMethod;
use app\models\User;
use Exception;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * InvoiceController provides index and view pages for invoices.
 */
class InvoiceController extends Controller
{
  /**
   * @inheritDoc
   */
  public function behaviors()
  {
    return array_merge(
      parent::behaviors(),
      [
        'access' => [
          'class' => \yii\filters\AccessControl::class,
          'rules' => [
            [
              'actions' => \app\models\User::getUserPermission(Yii::$app->controller->id),
              'allow' => true,
            ]
          ],
        ],
        'verbs' => [
          'class' => VerbFilter::class,
          'actions' => [
            'delete' => ['POST'],
          ],
        ],
      ]
    );
  }

  /**
   * Lists all Invoice models.
   *
   * @return string
   */
  public function actionIndex()
  {
    $searchModel = new InvoiceSearch();
    $dataProvider = $searchModel->search($this->request->queryParams);

    return $this->render('index', [
      'searchModel' => $searchModel,
      'dataProvider' => $dataProvider,
      'customers' => $this->getCustomers(),
    ]);
  }
  /**
   * Displays a single Invoice model.
   * @param int $id ID
   * @return string
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionView($id, $type = null)
  {
    $model = $this->findModel($id);
    if ($type == 'modal') {
      return $this->renderAjax('view', $this->prepareInvoiceViewData($model));
    }
    return $this->render('view', $this->prepareInvoiceViewData($model));
  }

  public function actionPrintA5($id)
  {
    $model = $this->findModel($id);
    return $this->render('print-a5', ['model' => $model]);
  }

  public function actionAddPayment($id, $type = null)
  {
    $invoice = $this->findModel($id);
    $isModal = $type === 'modal' || (bool) $this->request->post('_modal');

    if ($invoice->status == Invoice::STATUS_CANCELLED) {
      Yii::$app->session->setFlash(
        'error',
        Yii::t('app', 'cannot_record_payment_cancelled_invoice'),
      );
      if ($isModal) {
        return $this->redirect(['delivery/index']);
      }
      return $this->redirect(['view', 'id' => $invoice->id]);
    }

    $paymentModel = new InvoicePayment(['date' => date('Y-m-d')]);
    $paymentModel->invoice_id = $invoice->id;
    if ($paymentModel->amount === null) {
      $paymentModel->amount = (float) $invoice->balance_amount;
    }

    if ($this->request->isPost && $paymentModel->load($this->request->post())) {
      $paymentModel->code = $this->generatePaymentCode($invoice);
      $paymentModel->created_at = date('Y-m-d H:i:s');
      $paymentModel->created_by = Yii::$app->user->id;
      $paymentModel->amount = round((float) $paymentModel->amount, 2);
      $balance = round((float) $invoice->balance_amount, 2);

      if ($balance <= 0) {
        $paymentModel->addError('amount', Yii::t('app', 'invoice_already_fully_paid'));
      }
      if ($paymentModel->amount <= 0) {
        $paymentModel->addError(
          'amount',
          Yii::t('app', 'payment_amount_must_greater_zero'),
        );
      }
      if ($paymentModel->amount > $balance) {
        $paymentModel->addError(
          'amount',
          Yii::t('app', 'amount_cannot_exceed_balance'),
        );
      }

      if (!$paymentModel->hasErrors()) {
        $transaction = Yii::$app->db->beginTransaction();
        try {
          if (!$paymentModel->save()) {
            throw new Exception('Failed to record payment.');
          }

          $invoice->paid_amount = round(
            $invoice->paid_amount + $paymentModel->amount,
            2,
          );
          $invoice->balance_amount = max(
            0,
            round($invoice->grand_total - $invoice->paid_amount, 2),
          );
          if ($invoice->balance_amount <= 0) {
            $invoice->status = Invoice::STATUS_PAID;
            $invoice->balance_amount = 0;
          } elseif ($invoice->status !== Invoice::STATUS_PROCESS) {
            $invoice->status = Invoice::STATUS_PROCESS;
          }

          if (
            !$invoice->save(false, ['paid_amount', 'balance_amount', 'status'])
          ) {
            throw new Exception('Failed to sync invoice totals.');
          }

          $transaction->commit();
          try {
            Yii::$app->utils::insertActivityLog([
              'action' => 'payment',
              'params' => [
                'invoice_id' => $invoice->id,
                'payment_id' => $paymentModel->id,
                'amount' => $paymentModel->amount,
              ],
            ]);
          } catch (\Throwable $e) {
            // logging failure should not block the request
          }

          Yii::$app->session->setFlash(
            'success',
            Yii::t('app', 'payment_recorded_successfully'),
          );
          if ($isModal) {
            return $this->redirect(['delivery/index']);
          }
          return $this->redirect(['view', 'id' => $invoice->id]);
        } catch (Exception $e) {
          $transaction->rollBack();
          Yii::$app->session->setFlash('error', $e->getMessage());
        }
      } else {
        Yii::$app->session->setFlash(
          'error',
          Yii::t('app', 'please_fix_payment_input_errors'),
        );
      }
    }

    $payload = [
      'model' => $invoice,
      'paymentModel' => $paymentModel,
      'paymentMethods' => $this->getPaymentMethodList(),
      'isModal' => $isModal,
    ];

    if ($isModal) {
      return $this->renderAjax('payment', $payload);
    }

    return $this->render('payment', $payload);
  }

  /**
   * Creates a new Invoice model.
   * If creation is successful, the browser will be redirected to the 'index' page.
   * @return string|\yii\web\Response
   */
  public function actionCreate($quotation_id = null, $type = null)
  {
    $model = new Invoice();
    $model->date = date('Y-m-d');
    $model->due_date = date('Y-m-d', strtotime('+7 days'));
    $model->code = $this->generateCode();
    $model->serial_code = $this->generateSerialCode();
    $model->type = 'general';
    $items = [];

    if ($quotation_id) {
      $quotation = \app\models\Quotation::findOne($quotation_id);
      if ($quotation) {
        $model->customer_id = $quotation->customer_id;
        $model->remark = $quotation->remark;
        $model->delivery_fee = $quotation->delivery_fee;
        $model->extra_charge = $quotation->extra_charge;
        $model->discount_amount = $quotation->discount_amount;
        $model->sub_total = $quotation->sub_total;
        $model->grand_total = $quotation->grand_total;
        $model->quotation_id = $quotation->id;

        foreach ($quotation->items as $qItem) {
          $item = new InvoiceItem();
          $item->product_id = $qItem->product_id;
          $item->product_name = $qItem->product_name;
          $item->sku = $qItem->sku;
          $item->unit = $qItem->unit;
          $item->quantity = $qItem->quantity;
          $item->description = $qItem->description;
          $item->discount_type = $qItem->discount_type;
          $item->discount = $qItem->discount;
          $item->full_price = $qItem->full_price;
          $item->cost = $qItem->cost;
          $item->price = $qItem->price;
          $items[] = $item;
        }
      }
    }

    if ($this->request->isPost) {
      if ($model->load($this->request->post())) {
        $transaction = Yii::$app->db->beginTransaction();
        try {
          $model->paid_amount = 0;
          $model->balance_amount = $model->grand_total;
          $model->status = Invoice::STATUS_ACTIVE;
          $model->delivery_status = Invoice::DELIVERY_STATUS_NOT_STARTED;
          if (!$model->save()) {
            throw new Exception('Failed to save Invoice header.');
          }

          $items = $this->request->post('InvoiceItem', []);
          if (empty($items)) {
            throw new Exception('Please select at least one item.');
          }
          $costTotal = 0;
          foreach ($items as $itemData) {
            $item = new InvoiceItem();
            $item->invoice_id = $model->id;
            if ($item->load($itemData, '')) {
              // Handle product matching or creation
              $product = $this->getOrCreateProduct(
                $itemData['product_id'] ?? null,
                $itemData['product_name'] ?? '',
                $itemData['sku'] ?? '',
                $itemData['full_price'] ?? 0,
                $itemData['cost'] ?? 0,
                $itemData['description'] ?? ''
              );

              if (!$product) {
                throw new Exception('Failed to create or find product.');
              }

              $item->product_id = $product->id;
              $item->product_name = $product->name;
              $item->sku = $product->sku;

              $costTotal += $item->cost * $item->quantity;
              if (!$item->save()) {
                $errors = implode(
                  '<br>',
                  \yii\helpers\ArrayHelper::getColumn($item->getErrors(), 0),
                );
                throw new Exception('Failed to save Invoice item: ' . $errors);
              }
            }
          }
          $model->cost_total = $costTotal;
          if (!$model->save()) {
            throw new Exception('Failed to save Invoice cost.');
          }

          $transaction->commit();

          // update quotation status if applicable
          if ($model->quotation_id) {
            $quotation = \app\models\Quotation::findOne($model->quotation_id);
            if ($quotation) {
              $quotation->status = \app\models\Quotation::STATUS_ACCEPTED;
              $quotation->save(false, ['status']);
            }
          }

          try {
            Yii::$app->utils::insertActivityLog([
              'params' => array_merge(Yii::$app->request->post(), [
                'id' => $model->id,
              ]),
            ]);
          } catch (\Throwable $e) {
            // do not block request on logging failure
          }
          Yii::$app->session->setFlash(
            'success',
            Yii::t('app', 'invoice_created_successfully'),
          );
          if ($this->request->post('_modal')) {
            return $this->redirect(['delivery/index']);
          }
          return $this->redirect(['view', 'id' => $model->id]);
        } catch (Exception $e) {
          $transaction->rollBack();
          Yii::$app->session->setFlash('error', $e->getMessage());
          print_r($e->getMessage());
          exit();
        }
      }
    }
    if ($type == 'modal') {
      return $this->renderAjax('create', [
        'model' => $model,
        'customers' => $this->getCustomers(),
        'preparedBys' => $this->getPreparedBys(),
        'deliveryPersons' => $this->getDeliveryPersons(),
        'products' => $this->getProducts(),
      ]);
    }
    return $this->render('create', [
      'model' => $model,
      'items' => $items,
      'customers' => $this->getCustomers(),
      'preparedBys' => $this->getPreparedBys(),
      'deliveryPersons' => $this->getDeliveryPersons(),
      'products' => $this->getProducts(),
    ]);
  }


  public function actionUpdate($id, $type = null)
  {
    $model = $this->findModel($id);

    if (
      $model->status == Invoice::STATUS_CANCELLED ||
      $model->status == Invoice::STATUS_PAID
    ) {
      Yii::$app->session->setFlash(
        'error',
        Yii::t('app', 'invoice_cannot_update_cancelled_or_paid'),
      );
      return $this->redirect(['view', 'id' => $model->id]);
    }

    if ($this->request->isPost && $model->load($this->request->post())) {
      $transaction = Yii::$app->db->beginTransaction();
      try {
        $model->paid_amount = 0;
        $model->balance_amount = $model->grand_total;
        if (!$model->save()) {
          throw new Exception('Failed to update Invoice header.');
        }

        InvoiceItem::deleteAll(['invoice_id' => $model->id]);
        $items = $this->request->post('InvoiceItem', []);
        if (empty($items)) {
          throw new Exception('Please select at least one item.');
        }
        $costTotal = 0;
        foreach ($items as $itemData) {
          $item = new InvoiceItem();
          $item->invoice_id = $model->id;
          if ($item->load($itemData, '')) {
            $product = $this->getOrCreateProduct(
              $itemData['product_id'] ?? null,
              $itemData['product_name'] ?? '',
              $itemData['sku'] ?? '',
              $itemData['full_price'] ?? 0,
              $itemData['cost'] ?? 0,
              $itemData['description'] ?? ''
            );

            if (!$product) {
              throw new Exception('Failed to create or find product.');
            }

            $item->product_id = $product->id;
            $item->product_name = $product->name;
            $item->sku = $product->sku;

            $costTotal += $item->cost * $item->quantity;
            if (!$item->save()) {
              $errors = implode(
                '<br>',
                \yii\helpers\ArrayHelper::getColumn($item->getErrors(), 0),
              );
              throw new Exception('Failed to save Invoice item: ' . $errors);
            }
          }
        }
        $model->cost_total = $costTotal;
        if (!$model->save()) {
          throw new Exception('Failed to save Invoice cost.');
        }

        $transaction->commit();
        try {
          Yii::$app->utils::insertActivityLog([
            'params' => array_merge(Yii::$app->request->post(), [
              'id' => $model->id,
            ]),
          ]);
        } catch (\Throwable $e) {
          // do not block request on logging failure
        }
        Yii::$app->session->setFlash(
          'success',
          Yii::t('app', 'invoice_updated_successfully'),
        );
        if ($this->request->post('_modal')) {
          return $this->redirect(['delivery/index']);
        }
        return $this->redirect(['view', 'id' => $model->id]);
      } catch (Exception $e) {
        $transaction->rollBack();
        Yii::$app->session->setFlash('error', $e->getMessage());
      }
    }

    if ($type == 'modal') {
      return $this->renderAjax('update', [
        'model' => $model,
        'customers' => $this->getCustomers(),
        'preparedBys' => $this->getPreparedBys(),
        'deliveryPersons' => $this->getDeliveryPersons(),
        'products' => $this->getProducts(),
      ]);
    }
    return $this->render('update', [
      'model' => $model,
      'customers' => $this->getCustomers(),
      'preparedBys' => $this->getPreparedBys(),
      'deliveryPersons' => $this->getDeliveryPersons(),
      'products' => $this->getProducts(),
    ]);
  }

  /**
   * Deletes an existing Invoice model.
   * If deletion is successful, the browser will be redirected to the 'index' page.
   * @param int $id ID
   * @return \yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionDelete($id)
  {
    $model = $this->findModel($id);
    $transaction = Yii::$app->db->beginTransaction();
    try {
      $model->status = Invoice::STATUS_DELETED;
      $model->save(false, ['status']);
      $transaction->commit();
      try {
        Yii::$app->utils::insertActivityLog([
          'params' => ['id' => $model->id],
        ]);
      } catch (\Throwable $e) {
        // do not block request on logging failure
      }
      Yii::$app->session->setFlash('success', Yii::t('app', 'invoice_deleted_successfully'));
    } catch (Exception $e) {
      $transaction->rollBack();
      Yii::$app->session->setFlash('error', Yii::t('app', 'failed_delete_invoice'));
    }

    return $this->redirect(['index']);
  }

  /**
   * Duplicates a Invoice into a new, unsaved record.
   * @param int $id ID
   * @return string
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionDuplicate($id)
  {
    $model = $this->findModel($id);

    $duplicate = new Invoice();
    $duplicate->customer_id = $model->customer_id;
    $duplicate->delivery_person_id = $model->delivery_person_id;
    $duplicate->prepared_by_id = $model->prepared_by_id;
    $duplicate->date = date('Y-m-d');
    $duplicate->due_date = date('Y-m-d', strtotime('+7 days'));
    $duplicate->code = $this->generateCode();
    $duplicate->serial_code = $this->generateSerialCode();
    $duplicate->remark = $model->remark;
    $duplicate->delivery_fee = $model->delivery_fee;
    $duplicate->extra_charge = $model->extra_charge;
    $duplicate->discount_amount = $model->discount_amount;
    $duplicate->cost_total = $model->cost_total;
    $duplicate->sub_total = $model->sub_total;
    $duplicate->grand_total = $model->grand_total;
    $duplicate->paid_amount = 0;
    $duplicate->balance_amount = $model->grand_total;
    $duplicate->status = Invoice::STATUS_ACTIVE;
    $duplicate->delivery_status = Invoice::DELIVERY_STATUS_NOT_STARTED;

    $items = [];
    foreach ($model->items as $item) {
      $duplicateItem = new InvoiceItem();
      $duplicateItem->attributes = $item->attributes;
      $duplicateItem->id = null;
      $duplicateItem->invoice_id = null;
      $items[] = $duplicateItem;
    }

    return $this->render('create', [
      'model' => $duplicate,
      'customers' => $this->getCustomers(),
      'preparedBys' => $this->getPreparedBys(),
      'deliveryPersons' => $this->getDeliveryPersons(),
      'products' => $this->getProducts(),
      'items' => $items,
      'isDuplicate' => true,
    ]);
  }

  /**
   * Cancels an existing Invoice model.
   * @param int $id ID
   * @return \yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionCancel($id)
  {
    $model = $this->findModel($id);

    if ($model->status == Invoice::STATUS_CANCELLED) {
      Yii::$app->session->setFlash('info', Yii::t('app', 'invoice_already_cancelled'));
      return $this->redirect(['view', 'id' => $model->id]);
    }

    $model->status = Invoice::STATUS_CANCELLED;
    if ($model->save(false)) {
      try {
        Yii::$app->utils::insertActivityLog([
          'params' => ['id' => $model->id],
        ]);
      } catch (\Throwable $e) {
        // do not block request on logging failure
      }
      Yii::$app->session->setFlash(
        'success',
        Yii::t('app', 'invoice_cancelled_successfully'),
      );
      return $this->redirect(['view', 'id' => $model->id]);
    }

    Yii::$app->session->setFlash('error', Yii::t('app', 'failed_cancel_invoice'));
    return $this->redirect(['view', 'id' => $model->id]);
  }

  /**
   * Gather shared payload for the invoice view.
   *
   * @param Invoice $invoice
   * @param InvoicePayment|null $paymentModel
   * @return array
   */
  protected function prepareInvoiceViewData(
    Invoice $invoice,
    InvoicePayment $paymentModel = null,
  ) {
    $outlet = \app\models\Outlet::find()->one();
    $activities = $this->loadInvoiceActivities($invoice->id);

    if ($paymentModel === null) {
      $paymentModel = new InvoicePayment(['date' => date('Y-m-d')]);
    }
    $paymentModel->invoice_id = $invoice->id;
    if ($paymentModel->amount === null) {
      $paymentModel->amount = (float) $invoice->balance_amount;
    }
    if (!$paymentModel->date) {
      $paymentModel->date = date('Y-m-d');
    }

    $payments = InvoicePayment::find()
      ->where(['invoice_id' => $invoice->id])
      ->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC])
      ->all();

    return [
      'model' => $invoice,
      'outlet' => $outlet,
      'activities' => $activities,
      'payments' => $payments,
      'paymentModel' => $paymentModel,
      'paymentMethods' => $this->getPaymentMethodList(),
    ];
  }

  protected function loadInvoiceActivities($invoiceId)
  {
    $query = ActivityLog::find()
      ->where([
        'or',
        [
          'and',
          ['controller' => 'invoice'],
          [
            'in',
            'action',
            ['create', 'update', 'delete', 'cancel', 'payment', 'duplicate'],
          ],
        ],
        [
          'and',
          ['controller' => 'quotation'],
          ['in', 'action', ['convert-to-invoice']],
        ],
      ])
      ->andWhere([
        'or',
        ['like', 'params', '"id":' . $invoiceId],
        ['like', 'params', '"id":"' . $invoiceId . '"'],
        ['like', 'params', '"invoice_id":' . $invoiceId],
        ['like', 'params', '"invoice_id":"' . $invoiceId . '"'],
      ]);

    return $query
      ->orderBy(['created_at' => SORT_DESC])
      ->limit(50)
      ->all();
  }

  protected function getPaymentMethodList()
  {
    return ArrayHelper::map(
      PaymentMethod::find()
        ->orderBy(['name' => SORT_ASC])
        ->all(),
      'id',
      'name',
    );
  }

  protected function generatePaymentCode(Invoice $invoice)
  {
    $count = (int) InvoicePayment::find()
      ->where(['invoice_id' => $invoice->id])
      ->count();
    return $invoice->code . '-PAY-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
  }

  /**
   * Finds the Invoice model based on its primary key value.
   * If the model is not found, a 404 HTTP exception will be thrown.
   * @param int $id ID
   * @return Invoice the loaded model
   * @throws NotFoundHttpException if the model cannot be found
   */
  protected function findModel($id)
  {
    if (($model = Invoice::findOne(['id' => $id])) !== null) {
      return $model;
    }

    throw new NotFoundHttpException('The requested page does not exist.');
  }

  protected function getCustomers()
  {
    return ArrayHelper::map(Customer::find()->andWhere(['!=', 'status', Customer::STATUS_DELETED])->all(), 'id', 'name');
  }

  protected function getDeliveryPersons()
  {
    return ArrayHelper::map(
      User::find()->where(['role_id' => 3, 'status' => User::STATUS_ACTIVE])->all(),
      'id',
      static function (User $user) {
        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        return $fullName !== '' ? $fullName : $user->username;
      },
    );
  }

  protected function getPreparedBys()
  {
    return ArrayHelper::map(
      User::find()->where(['role_id' => 4, 'status' => User::STATUS_ACTIVE])->all(),
      'id',
      static function (User $user) {
        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        return $fullName !== '' ? $fullName : $user->username;
      },
    );
  }

  protected function getOrCreateProduct($productId, $productName, $sku = '', $price = 0, $cost = 0, $description = '')
  {
    if (!empty($productId)) {
      return Product::findOne($productId);
    }

    $productName = trim((string) $productName);
    if ($productName === '') {
      return null;
    }

    $product = Product::find()
      ->where(['=', 'name', $productName])
      ->andWhere(['!=', 'status', Product::STATUS_DELETED])
      ->one();

    if ($product) {
      return $product;
    }

    $price = (float) $price;
    $cost = (float) $cost;
    if ($price <= 0) {
      $price = 0.01;
    }
    if ($cost <= 0) {
      $cost = $price;
    }

    $product = new Product();
    $product->name = $productName;
    $product->sku = $sku ?: 'SKU-' . strtoupper(Yii::$app->security->generateRandomString(6));
    $product->price = $price;
    $product->cost = $cost;
    $product->description = $description;
    $product->status = Product::STATUS_ACTIVE;
    // Product model validation requires created_at before save.
    $product->created_at = date('Y-m-d H:i:s');

    return $product->save() ? $product : null;
  }

  protected function getProducts()
  {
    $rows = Product::find()->andWhere(['!=', 'status', Product::STATUS_DELETED])->all();
    $map = [];
    foreach ($rows as $p) {
      $map[$p->name] = [
        'id'    => $p->id,
        'name'  => $p->name,
        'sku'   => $p->sku,
        'image' => $p->getImagePath(),
        'price' => (float) $p->price,
        'cost'  => (float) $p->cost,
      ];
    }
    return $map;
  }

  protected function generateCode()
  {
    $last = Invoice::find()
      ->orderBy(['id' => SORT_DESC])
      ->one();
    $num = $last ? (int) substr($last->code, 4) + 1 : 1;
    // Reset every 30
    $num = (($num - 1) % 30) + 1;
    return 'INV-' . str_pad($num, 5, '0', STR_PAD_LEFT);
  }

  protected function generateSerialCode()
  {
    return date('Ymd') .
      '-' .
      strtoupper(Yii::$app->security->generateRandomString(4));
  }

  protected function generateInvoiceCode()
  {
    $last = Invoice::find()
      ->orderBy(['id' => SORT_DESC])
      ->one();
    $num = 1;
    if ($last && preg_match('/^INV-(\d+)$/', $last->code, $matches)) {
      $num = (int) $matches[1] + 1;
      // Reset every 30
      $num = (($num - 1) % 30) + 1;
    }
    return 'INV-' . str_pad($num, 5, '0', STR_PAD_LEFT);
  }

  protected function generateInvoiceSerialCode()
  {
    return date('Ymd') .
      '-' .
      strtoupper(Yii::$app->security->generateRandomString(4));
  }

  public function actionGetProduct($id)
  {
    $product = Product::findOne($id);
    if ($product) {
      return $this->asJson([
        'success' => true,
        'data' => [
          'id' => $product->id,
          'name' => $product->name,
          'sku' => $product->sku,
          'serial' => '-',
          'price' => $product->price,
          'cost' => $product->cost,
          'description' => $product->description,
        ],
      ]);
    }
    return $this->asJson(['success' => false]);
  }

  public function actionProductSearch($q = null)
  {
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    $out = ['results' => ['id' => '', 'text' => '']];
    if (!is_null($q)) {
      $query = Product::find()
        ->where(['like', 'name', $q])
        ->orWhere(['like', 'sku', $q])
        ->andWhere(['!=', 'status', Product::STATUS_DELETED])
        ->limit(20)
        ->all();

      $results = [];
      foreach ($query as $row) {
        $results[] = [
          'id' => $row->id,
          'text' => $row->name . ' (' . $row->sku . ')',
          'data' => [
            'id' => $row->id,
            'name' => $row->name,
            'sku' => $row->sku,
            'price' => $row->price,
            'cost' => $row->cost,
            'description' => $row->description,
          ],
        ];
      }
      $out['results'] = $results;
    }
    return $out;
  }

  public function actionProductNameSearch($q = null)
  {
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    $out = ['results' => []];

    if (!is_null($q)) {
      $q = trim($q);

      // Search for matching products by name
      $products = Product::find()
        ->where(['like', 'name', $q])
        ->andWhere(['!=', 'status', Product::STATUS_DELETED])
        ->limit(20)
        ->all();

      $results = [];
      foreach ($products as $product) {
        $results[] = [
          'id' => $product->id,
          'text' => $product->name . ' (' . $product->sku . ')',
          'data' => [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => $product->price,
            'cost' => $product->cost,
            'description' => $product->description,
            'existing' => true,
          ],
        ];
      }

      // If no exact match, allow creating new product
      $exactMatch = Product::find()
        ->where(['=', 'name', $q])
        ->andWhere(['!=', 'status', Product::STATUS_DELETED])
        ->exists();

      if (!$exactMatch && !empty($q)) {
        $results[] = [
          'id' => 'new_' . md5($q),
          'text' => '+ Create New: ' . \yii\helpers\Html::encode($q),
          'data' => [
            'id' => null,
            'name' => $q,
            'sku' => '',
            'price' => 0,
            'cost' => 0,
            'description' => '',
            'existing' => false,
          ],
        ];
      }

      $out['results'] = $results;
    }

    return $out;
  }
}
