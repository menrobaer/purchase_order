<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * DeliveryPersonSearch represents the model behind the search form of `app\models\DeliveryPerson`.
 */
class DeliveryPersonSearch extends DeliveryPerson
{
  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['id', 'status', 'user_id'], 'integer'],
      [['name', 'phone', 'address', 'created_at', 'updated_at'], 'safe'],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function scenarios()
  {
    return Model::scenarios();
  }

  /**
   * Creates data provider instance with search query applied.
   *
   * @param array $params
   * @return ActiveDataProvider
   */
  public function search($params)
  {
    $query = DeliveryPerson::find()
      ->andWhere(['!=', 'status', DeliveryPerson::STATUS_DELETED]);

    $dataProvider = new ActiveDataProvider([
      'query' => $query,
      'pagination' => ['pageSize' => 20],
      'sort' => ['defaultOrder' => ['name' => SORT_ASC]],
    ]);

    $this->load($params);

    if (!$this->validate()) {
      return $dataProvider;
    }

    $query->andFilterWhere([
      'id'     => $this->id,
      'status' => $this->status,
    ]);

    $query
      ->andFilterWhere(['like', 'name', $this->name])
      ->andFilterWhere(['like', 'phone', $this->phone])
      ->andFilterWhere(['like', 'address', $this->address]);

    return $dataProvider;
  }
}
