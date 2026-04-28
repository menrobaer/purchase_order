<?php

use yii\db\Migration;

class m260426_000000_add_delivery_invoice_days_to_outlet_table extends Migration
{
  public function safeUp()
  {
    $this->addColumn(
      '{{%outlet}}',
      'delivery_invoice_days',
      $this->integer()->notNull()->defaultValue(2)->after('terms_service'),
    );
  }

  public function safeDown()
  {
    $this->dropColumn('{{%outlet}}', 'delivery_invoice_days');
  }
}
