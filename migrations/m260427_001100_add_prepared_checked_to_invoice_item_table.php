<?php

use yii\db\Migration;

/**
 * Adds per-item prepared checkbox state.
 */
class m260427_001100_add_prepared_checked_to_invoice_item_table extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $this->addColumn('{{%invoice_item}}', 'prepared_checked', $this->boolean()->notNull()->defaultValue(0)->after('quantity'));
    $this->createIndex('idx-invoice_item-prepared_checked', '{{%invoice_item}}', 'prepared_checked');
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropIndex('idx-invoice_item-prepared_checked', '{{%invoice_item}}');
    $this->dropColumn('{{%invoice_item}}', 'prepared_checked');
  }
}
