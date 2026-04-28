<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customer".
 *
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $address
 * @property int $status
 * @property string $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class Customer extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'customer';
  }

  /**
   * {@inheritdoc}
   */
  const STATUS_ACTIVE = 1,
    STATUS_INACTIVE = 0,
    STATUS_DELETED = 10;

  public function init()
  {
    parent::init();
    $this->status = self::STATUS_ACTIVE;
  }

  public function rules()
  {
    return [
      [['name'], 'required'],
      [['status', 'created_by', 'updated_by'], 'integer'],
      [['created_at', 'updated_at'], 'safe'],
      [['name', 'phone'], 'string', 'max' => 50],
      [['address'], 'string', 'max' => 255],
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
      'created_at' => Yii::t('app', 'created_at'),
      'created_by' => Yii::t('app', 'created_by'),
      'updated_at' => Yii::t('app', 'updated_at'),
      'updated_by' => Yii::t('app', 'updated_by'),
    ];
  }

  public function isUsed()
  {
    return false;
    return Invoice::find()->where(['customer_id' => $this->id])->exists();
  }

  public function beforeSave($insert)
  {
    if (parent::beforeSave($insert)) {
      if ($this->isNewRecord) {
        $this->created_at = date('Y-m-d H:i:s');
        $this->created_by = Yii::$app->user->identity->id;
      } else {
        $this->updated_at = date('Y-m-d H:i:s');
        $this->updated_by = Yii::$app->user->identity->id;
      }
      return true;
    } else {
      return false;
    }
  }

  public static function getStatusList()
  {
    return [
      self::STATUS_ACTIVE => Yii::t('app', 'active'),
      self::STATUS_INACTIVE => Yii::t('app', 'inactive'),
      self::STATUS_DELETED => Yii::t('app', 'deleted'),
    ];
  }

  public function getStatusLabel()
  {
    return self::getStatusList()[$this->status] ?? Yii::t('app', 'unknown');
  }

  public function getStatusBadge()
  {
    if ($this->status == self::STATUS_ACTIVE) {
      return '<span class="badge bg-info">' . Yii::t('app', 'active') . '</span>';
    } elseif ($this->status == self::STATUS_INACTIVE) {
      return '<span class="badge bg-danger">' . Yii::t('app', 'inactive') . '</span>';
    } elseif ($this->status == self::STATUS_DELETED) {
      return '<span class="badge bg-secondary">' . Yii::t('app', 'deleted') . '</span>';
    } else {
      return '<span class="badge bg-warning">' . Yii::t('app', 'unknown') . '</span>';
    }
  }
}
