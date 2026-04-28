<?php

namespace app\controllers;

use app\models\Customer;
use app\models\CustomerSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\VerbFilter;

/**
 * CustomerController implements the CRUD actions for Customer model.
 */
class CustomerController extends Controller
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
            'ajax-request' => ['POST'],
          ],
        ],
      ]
    );
  }

  /**
   * Handles lightweight AJAX operations for customer module.
   *
   * Current supported mode:
   * - quick-create-customer: create customer from invoice popover
   *
   * @return array
   */
  public function actionAjaxRequest()
  {
    Yii::$app->response->format = Response::FORMAT_JSON;

    if (!Yii::$app->request->isAjax || !Yii::$app->request->isPost) {
      return [
        'success' => false,
        'message' => 'Invalid request.',
      ];
    }

    $mode = (string) Yii::$app->request->post('mode', '');
    if ($mode !== 'quick-create-customer') {
      return [
        'success' => false,
        'message' => 'Invalid request mode.',
      ];
    }

    $model = new Customer();
    $model->name = trim((string) Yii::$app->request->post('name', ''));
    $model->phone = trim((string) Yii::$app->request->post('phone', ''));
    $model->address = trim((string) Yii::$app->request->post('address', ''));

    if ($model->save()) {
      try {
        Yii::$app->utils::insertActivityLog([
          'controller' => 'customer',
          'action' => 'ajax-request',
          'method' => 'POST',
          'params' => [
            'mode' => $mode,
            'id' => $model->id,
          ],
        ]);
      } catch (\Throwable $e) {
        // do not block request on logging failure
      }

      return [
        'success' => true,
        'message' => 'Customer created successfully.',
        'customer' => [
          'id' => $model->id,
          'name' => $model->name,
        ],
      ];
    }

    $firstError = '';
    if (!empty($model->firstErrors)) {
      $firstError = reset($model->firstErrors);
    }

    return [
      'success' => false,
      'message' => $firstError ?: 'Failed to create customer.',
      'errors' => $model->errors,
    ];
  }

  /**
   * Lists all Customer models.
   *
   * @return string
   */
  public function actionIndex()
  {
    $searchModel = new CustomerSearch();
    if (empty($this->request->queryParams)) {
      $searchModel->status = 1;
    }
    $dataProvider = $searchModel->search($this->request->queryParams);

    return $this->render('index', [
      'searchModel' => $searchModel,
      'dataProvider' => $dataProvider,
    ]);
  }

  /**
   * Creates a new Customer model.
   * @return string|\yii\web\Response
   */
  public function actionCreate()
  {
    $model = new Customer();

    if ($model->load(Yii::$app->request->post())) {
      if ($model->save()) {
        try {
          Yii::$app->utils::insertActivityLog([
            'params' => array_merge(Yii::$app->request->post(), [
              'id' => $model->id,
            ]),
          ]);
        } catch (\Throwable $e) {
          // do not block request on logging failure
        }
        Yii::$app->session->setFlash('success', 'Customer Saved Successfully');
        return $this->redirect(Yii::$app->request->referrer);
      } else {
        Yii::$app->session->setFlash('warning', 'Failed to save customer.');
      }
    }

    return $this->renderAjax('_form', [
      'model' => $model,
    ]);
  }

  /**
   * Updates an existing Customer model.
   * @param int $id ID
   * @return string|\yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionUpdate($id)
  {
    $model = $this->findModel($id);

    if ($model->load(Yii::$app->request->post())) {
      if ($model->save()) {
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
          'Customer Updated Successfully',
        );
        return $this->redirect(Yii::$app->request->referrer);
      } else {
        Yii::$app->session->setFlash('warning', 'Failed to update customer.');
      }
    }

    return $this->renderAjax('_form', [
      'model' => $model,
    ]);
  }

  /**
   * Deletes an existing Customer model.
   * @param int $id ID
   * @return \yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionDelete($id)
  {
    $model = $this->findModel($id);
    try {
      Yii::$app->utils::insertActivityLog([
        'params' => array_merge(Yii::$app->request->post(), [
          'id' => $model->id,
        ]),
      ]);
    } catch (\Throwable $e) {
      // do not block request on logging failure
    }
    $model->status = Customer::STATUS_DELETED;
    $model->save(false);

    if (Yii::$app->request->isAjax) {
      return $this->asJson([
        'success' => true,
        'message' => 'Customer deleted successfully.',
      ]);
    }

    Yii::$app->session->setFlash('success', 'Customer Deleted Successfully');
    return $this->redirect(['index']);
  }

  protected function findModel($id)
  {
    if (($model = Customer::findOne(['id' => $id])) !== null) {
      return $model;
    }

    throw new NotFoundHttpException('The requested page does not exist.');
  }
}
