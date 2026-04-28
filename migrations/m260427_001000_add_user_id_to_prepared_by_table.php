<?php

use yii\db\Migration;

/**
 * Adds user link to prepared_by for portal login mapping.
 */
class m260427_001000_add_user_id_to_prepared_by_table extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $this->addColumn('{{%prepared_by}}', 'user_id', $this->integer()->null()->after('status'));
    $this->createIndex('idx-prepared_by-user_id', '{{%prepared_by}}', 'user_id');
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
    $this->dropIndex('idx-prepared_by-user_id', '{{%prepared_by}}');
    $this->dropColumn('{{%prepared_by}}', 'user_id');
  }
}
