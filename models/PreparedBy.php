<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "prepared_by".
 *
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $address
 * @property int $status
 * @property int|null $user_id
 * @property string $created_at
 * @property string|null $updated_at
 */
class PreparedBy extends \yii\db\ActiveRecord
{
  const STATUS_ACTIVE = 1;
  const STATUS_INACTIVE = 0;
  const STATUS_DELETED = 10;

  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'prepared_by';
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['name'], 'required'],
      [['status', 'user_id'], 'integer'],
      [['status'], 'default', 'value' => self::STATUS_ACTIVE],
      [['address'], 'string'],
      [['name', 'phone'], 'string', 'max' => 255],
      [['phone'], 'match', 'pattern' => '/^[0-9\-\+\s\(\)]+$/', 'message' => Yii::t('app', 'phone_invalid')],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id' => Yii::t('app', 'id'),
      'name' => Yii::t('app', 'name'),
      'phone' => Yii::t('app', 'phone'),
      'address' => Yii::t('app', 'address'),
      'status' => Yii::t('app', 'status'),
      'user_id' => Yii::t('app', 'user'),
      'created_at' => Yii::t('app', 'created_at'),
      'updated_at' => Yii::t('app', 'updated_at'),
    ];
  }

  public function beforeSave($insert)
  {
    if (parent::beforeSave($insert)) {
      if ($this->isNewRecord) {
        $this->created_at = date('Y-m-d H:i:s');
      } else {
        $this->updated_at = date('Y-m-d H:i:s');
      }
      return true;
    }
    return false;
  }
}
