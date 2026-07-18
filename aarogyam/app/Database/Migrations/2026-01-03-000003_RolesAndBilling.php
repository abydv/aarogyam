<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RolesAndBilling extends Migration
{
    public function up()
    {
        // bills
        $this->forge->addField([
            'id'             => ['type' => 'INTEGER', 'auto_increment' => true],
            'appointment_id' => ['type' => 'INTEGER'],
            'user_id'        => ['type' => 'INTEGER', 'null' => true],
            'invoice_number' => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'issued_date'    => ['type' => 'DATE'],
            'bill_to_name'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'bill_to_email'  => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'bill_to_phone'  => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'bill_to_address'=> ['type' => 'TEXT', 'null' => true],
            'bill_to_gstin'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'items_json'     => ['type' => 'TEXT'],  // [{name, qty, price, amount}]
            'subtotal'       => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'discount'       => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'coupon_code'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'tax_percent'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'tax_amount'     => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'total'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'terms'          => ['type' => 'TEXT', 'null' => true],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'unpaid'], // unpaid|paid|cancelled
            'payment_method' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'payment_ref'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bills');
    }

    public function down()
    {
        $this->forge->dropTable('bills', true);
    }
}
