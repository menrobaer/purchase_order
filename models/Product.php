<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property string|null $image
 * @property string $name
 * @property string $sku
 * @property string $description
 * @property float $cost
 * @property float $price
 * @property int $status
 * @property int $available
 * @property string $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class Product extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'product';
  }

  /**
   * {@inheritdoc}
   */
  const STATUS_ACTIVE = 1,
    STATUS_INACTIVE = 0,
    STATUS_DELETED = 10;
  public $imageFile;

  public function init()
  {
    parent::init();
    $this->status = self::STATUS_ACTIVE;
  }

  public function rules()
  {
    return [
      [['name', 'created_at', 'price'], 'required'],
      [
        [
          'status',
          'created_by',
          'updated_by',
          'available',
        ],
        'integer',
      ],
      [['description'], 'string'],
      [['cost', 'price'], 'number', 'min' => 0.01],
      [['created_at', 'updated_at'], 'safe'],
      [['image'], 'string', 'max' => 255],
      [['name'], 'string', 'max' => 100],
      [['sku'], 'string', 'max' => 50],
      [
        ['imageFile'],
        'image',
        'skipOnEmpty' => true,
        'extensions' => 'jpg, jpeg, gif, png, webp',
        'maxSize' => 1024 * 1024 * 2,
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function attributeLabels()
  {
    return [
      'id' => Yii::t('app', 'id'),
      'image' => Yii::t('app', 'image'),
      'name' => Yii::t('app', 'name'),
      'sku' => Yii::t('app', 'sku'),
      'serial' => Yii::t('app', 'serial'),
      'description' => Yii::t('app', 'description'),
      'cost' => Yii::t('app', 'cost'),
      'price' => Yii::t('app', 'price'),
      'status' => Yii::t('app', 'status'),
      'available' => Yii::t('app', 'available'),
      'created_at' => Yii::t('app', 'created_at'),
      'created_by' => Yii::t('app', 'created_by'),
      'updated_at' => Yii::t('app', 'updated_at'),
      'updated_by' => Yii::t('app', 'updated_by'),
    ];
  }

  public function beforeSave($insert)
  {
    if (parent::beforeSave($insert)) {
      if ($this->isNewRecord) {
        $length = 5;
        $result = false;
        $sku = '';
        do {
          $sku = substr(
            str_shuffle(
              str_repeat(
                $x = '0123456789ABCDEFGHIJKLMNPQRSTUVWXYZ',
                ceil($length / strlen($x)),
              ),
            ),
            1,
            $length,
          );
          $has = self::findOne(['sku' => $sku]);
          if (empty($has)) {
            $result = true;
          }
        } while (!$result);
        $this->sku = $sku;
        $this->cost = $this->price ?: 0;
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

  public function getStatusBadge()
  {
    if ($this->status == 1) {
      return '<span class="badge bg-info">' . Yii::t('app', 'active') . '</span>';
    } else {
      return '<span class="badge bg-danger">' . Yii::t('app', 'inactive') . '</span>';
    }
  }

  public function getBrand()
  {
    return $this->hasOne(ProductBrand::class, ['id' => 'brand_id']);
  }

  public function getCategory()
  {
    return $this->hasOne(ProductCategory::class, ['id' => 'category_id']);
  }

  public function getModel()
  {
    return $this->hasOne(ProductModel::class, ['id' => 'model_id']);
  }

  /**
   * @return \yii\db\ActiveQuery
   */
  public function getInventories()
  {
    return $this->hasMany(Inventory::class, ['product_id' => 'id'])->orderBy([
      'created_at' => SORT_DESC,
    ]);
  }

  public function getVariations()
  {
    return $this->hasMany(ProductVariation::class, ['product_id' => 'id']);
  }

  public function getTotalCostValue()
  {
    $totalCost = 0;
    foreach ($this->variations as $variation) {
      $totalCost += $variation->cost;
    }
    return $totalCost;
  }

  public function getImagePath()
  {
    $placeholder = Yii::getAlias('@web') . Yii::$app->params['notFoundImage'];
    if (
      !$this->image ||
      !file_exists(Yii::getAlias('@webroot/' . $this->image))
    ) {
      return $placeholder;
    }
    return Yii::getAlias('@web') . '/' . $this->image;
  }

  public function uploadImage()
  {
    if ($this->validate() && $this->imageFile) {
      $filePath = 'uploads/products';
      $directory = Yii::getAlias("@webroot/{$filePath}");
      if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
      }
      $randomString = Yii::$app->security->generateRandomString(16);
      $path =
        $directory .
        '/' .
        $this->imageFile->baseName .
        '-' .
        $randomString .
        '.' .
        $this->imageFile->extension;
      if ($this->imageFile->saveAs($path)) {
        return $filePath .
          '/' .
          $this->imageFile->baseName .
          '-' .
          $randomString .
          '.' .
          $this->imageFile->extension;
      }
    }
    return false;
  }
}
