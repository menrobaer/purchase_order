<?php

use yii\db\Migration;

/**
 * Creates prepared_by table and links invoice.prepared_by_id.
 */
class m260427_000100_create_prepared_by_table_and_add_to_invoice extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $tableOptions = null;
    if ($this->db->driverName === 'mysql') {
      $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
    }

    $this->createTable('{{%prepared_by}}', [
      'id' => $this->primaryKey(),
      'name' => $this->string()->notNull(),
      'phone' => $this->string(),
      'address' => $this->text(),
      'status' => $this->smallInteger()->defaultValue(1),
      'created_at' => $this->dateTime()->notNull(),
      'updated_at' => $this->dateTime(),
    ], $tableOptions);

    $this->addColumn('{{%invoice}}', 'prepared_by_id', $this->integer()->after('delivery_person_id'));
    $this->createIndex('idx-invoice-prepared_by_id', '{{%invoice}}', 'prepared_by_id');
    $this->addForeignKey(
      'fk-invoice-prepared_by_id',
      '{{%invoice}}',
      'prepared_by_id',
      '{{%prepared_by}}',
      'id',
      'SET NULL',
      'CASCADE'
    );
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropForeignKey('fk-invoice-prepared_by_id', '{{%invoice}}');
    $this->dropIndex('idx-invoice-prepared_by_id', '{{%invoice}}');
    $this->dropColumn('{{%invoice}}', 'prepared_by_id');

    $this->dropTable('{{%prepared_by}}');
  }
}
