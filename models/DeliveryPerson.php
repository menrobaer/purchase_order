<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "delivery_person".
 *
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $address
 * @property int $status
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $user_id
 */
class DeliveryPerson extends \yii\db\ActiveRecord
{
  const STATUS_ACTIVE   = 1;
  const STATUS_INACTIVE = 0;
  const STATUS_DELETED  = 10;

  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'delivery_person';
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
      'id'         => Yii::t('app', 'id'),
      'name'       => Yii::t('app', 'name'),
      'phone'      => Yii::t('app', 'phone'),
      'address'    => Yii::t('app', 'address'),
      'status'     => Yii::t('app', 'status'),
      'created_at' => Yii::t('app', 'created_at'),
      'updated_at' => Yii::t('app', 'updated_at'),
      'user_id'    => Yii::t('app', 'user'),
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

  public function isUsed()
  {
    return Invoice::find()->where(['delivery_person_id' => $this->id])->exists();
  }

  public static function getStatusList()
  {
    return [
      self::STATUS_ACTIVE   => Yii::t('app', 'active'),
      self::STATUS_INACTIVE => Yii::t('app', 'inactive'),
    ];
  }

  public function getStatusLabel()
  {
    return self::getStatusList()[$this->status] ?? Yii::t('app', 'status_unknown');
  }

  public function getStatusBadge()
  {
    if ($this->status == self::STATUS_ACTIVE) {
      return '<span class="badge bg-info">' . Yii::t('app', 'active') . '</span>';
    }
    return '<span class="badge bg-danger">' . Yii::t('app', 'inactive') . '</span>';
  }
}
