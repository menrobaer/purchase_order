<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "outlet".
 *
 * @property int $id
 * @property string|null $image
 * @property string $name
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $website
 * @property string|null $email
 * @property string|null $terms
 * @property string|null $terms_service
 * @property int $delivery_invoice_days
 * @property int|null $status
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class Outlet extends \yii\db\ActiveRecord
{
  /**
   * {@inheritdoc}
   */
  public static function tableName()
  {
    return 'outlet';
  }

  public $imageFile, $signatureFile;

  /**
   * {@inheritdoc}
   */
  public function rules()
  {
    return [
      [['name'], 'required'],
      [['address', 'terms', 'terms_service'], 'string'],
      [['status', 'created_by', 'updated_by', 'delivery_invoice_days'], 'integer'],
      [['delivery_invoice_days'], 'default', 'value' => 2],
      [['delivery_invoice_days'], 'integer', 'min' => 1],
      [['created_at', 'updated_at'], 'safe'],
      [['image', 'signature'], 'string', 'max' => 255],
      [['name', 'phone'], 'string', 'max' => 50],
      [['website', 'email'], 'string', 'max' => 100],
      [
        ['imageFile'],
        'image',
        'skipOnEmpty' => true,
        'extensions' => 'jpg, jpeg, gif, png, webp',
        'maxSize' => 1024 * 1024 * 2,
      ],
      [
        ['signatureFile'],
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
      'image' => Yii::t('app', 'logo'),
      'signature' => Yii::t('app', 'signature'),
      'imageFile' => Yii::t('app', 'logo_image'),
      'signatureFile' => Yii::t('app', 'signature_image'),
      'name' => Yii::t('app', 'name'),
      'address' => Yii::t('app', 'address'),
      'phone' => Yii::t('app', 'phone'),
      'website' => Yii::t('app', 'website'),
      'email' => Yii::t('app', 'email'),
      'terms' => Yii::t('app', 'terms_and_conditions'),
      'delivery_invoice_days' => Yii::t('app', 'delivery_invoice_days'),
      'status' => Yii::t('app', 'status'),
      'created_at' => Yii::t('app', 'created_at'),
      'created_by' => Yii::t('app', 'created_by'),
      'updated_at' => Yii::t('app', 'updated_at'),
      'updated_by' => Yii::t('app', 'updated_by'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function beforeSave($insert)
  {
    if (parent::beforeSave($insert)) {
      if ($this->isNewRecord) {
        $this->created_at = date('Y-m-d H:i:s');
        $this->created_by = Yii::$app->user->id ?? null;
      } else {
        $this->updated_at = date('Y-m-d H:i:s');
        $this->updated_by = Yii::$app->user->id ?? null;
      }
      return true;
    }
    return false;
  }

  public function getImagePath()
  {
    if (!$this->image || !file_exists($this->image)) {
      return null;
    }
    return Yii::getAlias('@web') . '/' . $this->image;
  }

  public function uploadImage()
  {
    if ($this->validate(['imageFile']) && $this->imageFile) {
      $filePath = 'uploads/outlets';
      $directory = Yii::getAlias("@webroot/{$filePath}");
      if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
      }
      $randomString = Yii::$app->security->generateRandomString(16);
      $fileName =
        $this->imageFile->baseName .
        '-' .
        $randomString .
        '.' .
        $this->imageFile->extension;
      $path = $directory . '/' . $fileName;

      if ($this->imageFile->saveAs($path)) {
        return $filePath . '/' . $fileName;
      }
    }
    return false;
  }

  public function getSignaturePath()
  {
    if (!$this->signature || !file_exists($this->signature)) {
      return null;
    }
    return Yii::getAlias('@web') . '/' . $this->signature;
  }

  public function uploadSignature()
  {
    if ($this->validate(['signatureFile']) && $this->signatureFile) {
      $filePath = 'uploads/outlets/signatures';
      $directory = Yii::getAlias("@webroot/{$filePath}");
      if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
      }
      $randomString = Yii::$app->security->generateRandomString(16);
      $fileName =
        $this->signatureFile->baseName .
        '-' .
        $randomString .
        '.' .
        $this->signatureFile->extension;
      $path = $directory . '/' . $fileName;

      if ($this->signatureFile->saveAs($path)) {
        return $filePath . '/' . $fileName;
      }
    }
    return false;
  }
}
