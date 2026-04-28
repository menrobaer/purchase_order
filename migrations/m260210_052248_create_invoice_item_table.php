<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%invoice_item}}`.
 */
class m260210_052248_create_invoice_item_table extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $tableOptions = null;
    if ($this->db->driverName === 'mysql') {
      $tableOptions =
        'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
    }

    $this->createTable(
      '{{%invoice_item}}',
      [
        'id' => $this->primaryKey(),
        'invoice_id' => $this->integer(),
        'product_id' => $this->integer(),
        'product_name' => $this->string(100),
        'sku' => $this->string(50),
        'serial' => $this->string(50),
        'unit' => $this->string(20),
        'quantity' => $this->integer()->defaultValue(1),
        'description' => $this->text(),
        'discount_type' => $this->string(10),
        'discount' => $this->decimal(10, 2)->defaultValue(0),
        'full_price' => $this->decimal(10, 2)->defaultValue(0),
        'cost' => $this->decimal(10, 2)->defaultValue(0),
        'price' => $this->decimal(10, 2)->defaultValue(0),
      ],
      $tableOptions,
    );
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropTable('{{%invoice_item}}');
  }
}
