<?php

use yii\db\Migration;

/**
 * Converts invoice delivery/prepared assignment columns to reference user IDs.
 */
class m260427_002000_convert_invoice_assignment_to_user_ids extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    // Drop old FK to prepared_by table if it exists.
    try {
      $this->dropForeignKey('fk-invoice-prepared_by_id', '{{%invoice}}');
    } catch (\Throwable $e) {
      // Ignore if foreign key does not exist.
    }

    // Map delivery_person_id from delivery_person.id -> delivery_person.user_id.
    $this->execute("\n      UPDATE {{%invoice}} i\n      LEFT JOIN {{%delivery_person}} dp ON dp.id = i.delivery_person_id\n      SET i.delivery_person_id = dp.user_id\n      WHERE i.delivery_person_id IS NOT NULL\n    ");

    // Any rows without linked user become unassigned.
    $this->execute("\n      UPDATE {{%invoice}}\n      SET delivery_person_id = NULL\n      WHERE delivery_person_id IS NOT NULL\n        AND delivery_person_id NOT IN (SELECT id FROM {{%user}})\n    ");

    // Map prepared_by_id from prepared_by.id -> prepared_by.user_id.
    $this->execute("\n      UPDATE {{%invoice}} i\n      LEFT JOIN {{%prepared_by}} pb ON pb.id = i.prepared_by_id\n      SET i.prepared_by_id = pb.user_id\n      WHERE i.prepared_by_id IS NOT NULL\n    ");

    // Any rows without linked user become unassigned.
    $this->execute("\n      UPDATE {{%invoice}}\n      SET prepared_by_id = NULL\n      WHERE prepared_by_id IS NOT NULL\n        AND prepared_by_id NOT IN (SELECT id FROM {{%user}})\n    ");

    $this->createIndex('idx-invoice-delivery_person_id', '{{%invoice}}', 'delivery_person_id');
    $this->addForeignKey(
      'fk-invoice-delivery_person_id-user',
      '{{%invoice}}',
      'delivery_person_id',
      '{{%user}}',
      'id',
      'SET NULL',
      'CASCADE'
    );

    $this->addForeignKey(
      'fk-invoice-prepared_by_id-user',
      '{{%invoice}}',
      'prepared_by_id',
      '{{%user}}',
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
    $this->dropForeignKey('fk-invoice-delivery_person_id-user', '{{%invoice}}');
    $this->dropForeignKey('fk-invoice-prepared_by_id-user', '{{%invoice}}');
    $this->dropIndex('idx-invoice-delivery_person_id', '{{%invoice}}');

    // Restore old foreign key shape for prepared_by table.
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
}
