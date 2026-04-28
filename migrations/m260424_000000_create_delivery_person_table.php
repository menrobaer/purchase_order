<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%delivery_person}}`.
 */
class m260424_000000_create_delivery_person_table extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $this->createTable('{{%delivery_person}}', [
      'id' => $this->primaryKey(),
      'name' => $this->string(255)->notNull(),
      'phone' => $this->string(20),
      'address' => $this->text(),
      'status' => $this->smallInteger()->defaultValue(1),
      'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
      'updated_at' => $this->timestamp()->null()->defaultValue(null)->append('ON UPDATE CURRENT_TIMESTAMP'),
      'user_id' => $this->smallInteger(),
    ]);

    $this->createIndex('idx-delivery_person-status', '{{%delivery_person}}', 'status');
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropTable('{{%delivery_person}}');
  }
}
