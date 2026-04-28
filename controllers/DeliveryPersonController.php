<?php

namespace app\controllers;

use app\models\DeliveryPerson;
use app\models\DeliveryPersonSearch;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * DeliveryPersonController implements the CRUD actions for DeliveryPerson model.
 */
class DeliveryPersonController extends Controller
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
            ],
          ],
        ],
        'verbs' => [
          'class' => VerbFilter::class,
          'actions' => [
            'delete' => ['POST'],
          ],
        ],
      ],
    );
  }

  /**
   * Lists all DeliveryPerson models.
   * @return string
   */
  public function actionIndex()
  {
    $searchModel = new DeliveryPersonSearch();
    if (empty($this->request->queryParams)) {
      $searchModel->status = DeliveryPerson::STATUS_ACTIVE;
    }
    $dataProvider = $searchModel->search($this->request->queryParams);

    return $this->render('index', [
      'searchModel' => $searchModel,
      'dataProvider' => $dataProvider,
    ]);
  }

  /**
   * Creates a new DeliveryPerson model (modal).
   * @return string|\yii\web\Response
   */
  public function actionCreate()
  {
    $model = new DeliveryPerson();

    if ($model->load(Yii::$app->request->post())) {
      if ($model->save()) {
        try {
          Yii::$app->utils::insertActivityLog([
            'params' => array_merge(Yii::$app->request->post(), [
              'id' => $model->id,
            ]),
          ]);
        } catch (\Throwable $e) {
        }
        Yii::$app->session->setFlash('success', Yii::t('app', 'delivery_person_saved'));
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
      } else {
        Yii::$app->session->setFlash('warning', Yii::t('app', 'delivery_person_save_failed'));
      }
    }

    return $this->renderAjax('_form', [
      'model' => $model,
    ]);
  }

  /**
   * Updates an existing DeliveryPerson model (modal).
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
        }
        Yii::$app->session->setFlash('success', Yii::t('app', 'delivery_person_updated'));
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
      } else {
        Yii::$app->session->setFlash('warning', Yii::t('app', 'delivery_person_update_failed'));
      }
    }

    return $this->renderAjax('_form', [
      'model' => $model,
    ]);
  }

  /**
   * Soft-deletes a DeliveryPerson model.
   * @param int $id ID
   * @return \yii\web\Response
   * @throws NotFoundHttpException if the model cannot be found
   */
  public function actionDelete($id)
  {
    $model = $this->findModel($id);
    try {
      Yii::$app->utils::insertActivityLog([
        'params' => ['id' => $model->id],
      ]);
    } catch (\Throwable $e) {
    }
    $model->status = DeliveryPerson::STATUS_DELETED;
    $model->save(false);

    if (Yii::$app->request->isAjax) {
      return $this->asJson(['success' => true]);
    }

    Yii::$app->session->setFlash('success', Yii::t('app', 'delivery_person_deleted'));
    return $this->redirect(['index']);
  }

  protected function findModel($id)
  {
    if (($model = DeliveryPerson::findOne(['id' => $id])) !== null) {
      return $model;
    }

    throw new NotFoundHttpException('The requested page does not exist.');
  }
}
