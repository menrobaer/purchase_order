<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "invoice".
 *
 * @property int $id
 * @property string|null $type
 * @property int $quotation_id
 * @property string $code
 * @property string $serial_code
 * @property int $customer_id
 * @property int|null $delivery_person_id
 * @property int|null $prepared_by_id
 * @property string $phone
 * @property string $address
 * @property string $date
 * @property string $due_date
 * @property string $remark
 * @property float $delivery_fee
 * @property float $extra_charge
 * @property float $discount_amount
 * @property float $cost_total
 * @property float $sub_total
 * @property float $grand_total
 * @property float $paid_amount
 * @property float $balance_amount
 * @property int $status
 * @property int $delivery_status
 * @property string $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class Invoice extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'invoice';
  }

  const STATUS_ACTIVE = 1,
    STATUS_PAID = 2,
    STATUS_PROCESS = 3,
    STATUS_CANCELLED = 0,
    STATUS_DELETED = 10;

  const DELIVERY_STATUS_NOT_STARTED = 1,
    DELIVERY_STATUS_IN_DELIVERY = 2,
    DELIVERY_STATUS_FINISHED = 3,
    DELIVERY_STATUS_READY_FOR_DELIVERY = 4;

  /**
   * {@inheritdoc}
   */
  public function behaviors()
  {
    return [
      [
        'class' => TimestampBehavior::class,
        'value' => new Expression('NOW()'),
      ],
      [
        'class' => BlameableBehavior::class,
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['code', 'serial_code', 'customer_id', 'date', 'delivery_person_id', 'prepared_by_id'], 'required'],
      [
        ['quotation_id', 'customer_id', 'delivery_person_id', 'prepared_by_id', 'status', 'delivery_status', 'created_by', 'updated_by'],
        'integer',
      ],
      ['delivery_status', 'default', 'value' => self::DELIVERY_STATUS_NOT_STARTED],
      [['date', 'due_date', 'created_at', 'updated_at'], 'safe'],
      [['remark'], 'string'],
      [
        [
          'delivery_fee',
          'extra_charge',
          'discount_amount',
          'cost_total',
          'sub_total',
          'grand_total',
          'paid_amount',
          'balance_amount',
        ],
        'number',
      ],
      [['type'], 'string', 'max' => 20],
      [['code', 'serial_code', 'phone', 'address'], 'string', 'max' => 50],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id'                 => Yii::t('app', 'id'),
      'type'               => Yii::t('app', 'type'),
      'quotation_id'       => Yii::t('app', 'quotation'),
      'code'               => Yii::t('app', 'code'),
      'serial_code'        => Yii::t('app', 'serial_code'),
      'customer_id'        => Yii::t('app', 'customer'),
      'delivery_person_id' => Yii::t('app', 'delivery_person'),
      'prepared_by_id'     => Yii::t('app', 'prepared_by'),
      'date'               => Yii::t('app', 'date'),
      'due_date'           => Yii::t('app', 'due_date'),
      'remark'             => Yii::t('app', 'remark'),
      'delivery_fee'       => Yii::t('app', 'delivery_fee'),
      'extra_charge'       => Yii::t('app', 'extra_charge'),
      'discount_amount'    => Yii::t('app', 'discount_amount'),
      'cost_total'         => Yii::t('app', 'cost_total'),
      'sub_total'          => Yii::t('app', 'sub_total'),
      'grand_total'        => Yii::t('app', 'grand_total'),
      'paid_amount'        => Yii::t('app', 'paid_amount'),
      'balance_amount'     => Yii::t('app', 'balance_amount'),
      'status'             => Yii::t('app', 'status'),
      'delivery_status'    => Yii::t('app', 'delivery_status'),
      'created_at'         => Yii::t('app', 'created_at'),
      'created_by'         => Yii::t('app', 'created_by'),
      'updated_at'         => Yii::t('app', 'updated_at'),
      'updated_by'         => Yii::t('app', 'updated_by'),
      'phone'              => Yii::t('app', 'phone'),
      'address'            => Yii::t('app', 'address'),
    ];
  }

  public static function getDeliveryStatusList()
  {
    return [
      self::DELIVERY_STATUS_NOT_STARTED       => Yii::t('app', 'in_preparing'),
      self::DELIVERY_STATUS_READY_FOR_DELIVERY => Yii::t('app', 'ready_for_delivery'),
      self::DELIVERY_STATUS_IN_DELIVERY       => Yii::t('app', 'in_delivery'),
      self::DELIVERY_STATUS_FINISHED          => Yii::t('app', 'completed'),
    ];
  }

  public function getDeliveryStatusLabel()
  {
    return self::getDeliveryStatusList()[$this->delivery_status] ?? Yii::t('app', 'status_unknown');
  }

  public static function getStatusList()
  {
    return [
      self::STATUS_ACTIVE    => Yii::t('app', 'status_active'),
      self::STATUS_PAID      => Yii::t('app', 'status_paid'),
      self::STATUS_PROCESS   => Yii::t('app', 'status_process'),
      self::STATUS_CANCELLED => Yii::t('app', 'status_cancelled'),
    ];
  }

  public function getStatusLabel()
  {
    return self::getStatusList()[$this->status] ?? Yii::t('app', 'status_unknown');
  }

  public function getStatusBadge()
  {
    if (
      $this->due_date < date('Y-m-d') &&
      ($this->status == self::STATUS_ACTIVE ||
        $this->status == self::STATUS_PROCESS)
    ) {
      return '<span class="badge bg-danger-subtle text-danger">' . Yii::t('app', 'status_expired') . '</span>';
    }
    switch ($this->status) {
      case self::STATUS_ACTIVE:
        return '<span class="badge bg-success-subtle text-success">' . Yii::t('app', 'status_active') . '</span>';
      case self::STATUS_PAID:
        return '<span class="badge bg-primary-subtle text-primary">' . Yii::t('app', 'status_paid') . '</span>';
      case self::STATUS_PROCESS:
        return '<span class="badge bg-warning-subtle text-warning">' . Yii::t('app', 'status_process') . '</span>';
      case self::STATUS_CANCELLED:
        return '<span class="badge bg-secondary-subtle text-secondary">' . Yii::t('app', 'status_cancelled') . '</span>';
      default:
        return '<span class="badge bg-secondary-subtle text-secondary">' . Yii::t('app', 'status_unknown') . '</span>';
    }
  }

  /**
   * @return \yii\db\ActiveQuery
   */
  public function getCustomer()
  {
    return $this->hasOne(Customer::class, ['id' => 'customer_id']);
  }

  /**
   * @return \yii\db\ActiveQuery
   */
  public function getDeliveryPerson()
  {
    return $this->hasOne(User::class, ['id' => 'delivery_person_id']);
  }

  /**
   * @return \yii\db\ActiveQuery
   */
  public function getPreparedBy()
  {
    return $this->hasOne(User::class, ['id' => 'prepared_by_id']);
  }

  /**
   * @return \yii\db\ActiveQuery
   */
  public function getItems()
  {
    return $this->hasMany(InvoiceItem::class, ['invoice_id' => 'id']);
  }
}
