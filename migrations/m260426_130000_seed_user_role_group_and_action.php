<?php

use yii\db\Migration;

/**
 * Seeds user_role_group and user_role_action to match the project sidebar.
 */
class m260426_130000_seed_user_role_group_and_action extends Migration
{
  public function safeUp()
  {
    // Clear existing data (permissions reference action ids, so clear those too)
    $this->delete('{{%user_role_permission}}');
    $this->delete('{{%user_role_action}}');
    $this->delete('{{%user_role_group}}');

    // ----------------------------------------------------------------
    // Groups (matching sidebar sections)
    // ----------------------------------------------------------------
    $this->batchInsert('{{%user_role_group}}', ['id', 'name'], [
      [1, 'Dashboard'],
      [2, 'Delivery'],
      [3, 'Invoice & Quotation'],
      [4, 'Products & Services'],
      [5, 'Customers'],
      [6, 'Delivery Persons'],
      [7, 'Reports'],
      [8, 'Settings'],
    ]);

    // ----------------------------------------------------------------
    // Actions (controller + comma-separated action ids)
    // ----------------------------------------------------------------
    $this->batchInsert(
      '{{%user_role_action}}',
      ['id', 'group_id', 'name', 'controller', 'action', 'status'],
      [
        // --- Group 1: Dashboard ---
        [1, 1, 'Dashboard', 'site', 'index', 1],

        // --- Group 2: Delivery ---
        [2, 2, 'Delivery Board', 'delivery', 'index,update-status', 1],

        // --- Group 3: Invoice & Quotation ---
        [3, 3, 'Invoice', 'invoice', 'index,view,print-a5,add-payment,create,update,delete,duplicate,cancel,get-product,product-search,product-name-search', 1],
        [4, 3, 'Invoice (Instant)', 'invoice-instant', 'index,view,print-a5,add-payment,create,update,delete,duplicate,cancel,get-product,product-search', 1],
        [5, 3, 'Quotation', 'quotation', 'index,view,create,update,delete,duplicate,cancel,convert-to-invoice,get-product,product-search', 1],
        [6, 3, 'Purchase Order', 'purchase-order', 'index,view,add-payment,create,update,delete,duplicate,cancel,get-product,product-search', 1],
        [7, 3, 'Expense', 'expense', 'index,view,create,update,delete,duplicate,cancel', 1],

        // --- Group 4: Products & Services ---
        [8, 4, 'Products', 'product', 'index,view,create,update,delete,delete-variation', 1],
        [9, 4, 'Product Categories', 'product-category', 'index,create,update,delete', 1],
        [10, 4, 'Product Brands', 'product-brand', 'index,create,update,delete,import-csv', 1],
        [11, 4, 'Product Models', 'product-model', 'index,create,update,delete', 1],
        [12, 4, 'Services', 'service', 'index,view,create,update,add-payment,delete', 1],
        [13, 4, 'Suppliers', 'supplier', 'index,create,update,delete', 1],

        // --- Group 5: Customers ---
        [14, 5, 'Customers', 'customer', 'index,create,update,delete', 1],

        // --- Group 6: Delivery Persons ---
        [15, 6, 'Delivery Persons', 'delivery-person', 'index,create,update,delete', 1],

        // --- Group 7: Reports ---
        [16, 7, 'Reports', 'report', 'financial,customer-revenue,inventory,sales,service', 1],

        // --- Group 8: Settings ---
        [17, 8, 'Users', 'user', 'index,create,update,delete,profile', 1],
        [18, 8, 'User Permissions', 'user-permission', 'index,create,update,delete', 1],
        [19, 8, 'Outlet', 'outlet', 'index,update', 1],
      ],
    );
  }

  public function safeDown()
  {
    $this->delete('{{%user_role_permission}}');
    $this->delete('{{%user_role_action}}');
    $this->delete('{{%user_role_group}}');
  }
}
