<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ExtendedFeatures extends Migration
{
    public function up()
    {
        // settings (key-value CMS)
        $this->forge->addField([
            'id'   => ['type' => 'INTEGER', 'auto_increment' => true],
            'key'  => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'value'=> ['type' => 'TEXT', 'null' => true],
            'type' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'text'],
            'label'=> ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'section'=>['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'general'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');

        // banners
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'title_en'   => ['type' => 'VARCHAR', 'constraint' => 200],
            'title_hi'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'subtitle_en'=> ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'subtitle_hi'=> ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'image'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'cta_text_en'=> ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'cta_text_hi'=> ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'cta_link'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'sort_order' => ['type' => 'INTEGER', 'default' => 0],
            'is_active'  => ['type' => 'INTEGER', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('banners');

        // working hours (one row per weekday 0-6, Sun-Sat)
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'day_of_week' => ['type' => 'INTEGER'],
            'start_time'  => ['type' => 'VARCHAR', 'constraint' => 5],
            'end_time'    => ['type' => 'VARCHAR', 'constraint' => 5],
            'slot_minutes'=> ['type' => 'INTEGER', 'default' => 60],
            'max_per_slot'=> ['type' => 'INTEGER', 'default' => 1],
            'is_closed'   => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('working_hours');

        // holidays / days off
        $this->forge->addField([
            'id'      => ['type' => 'INTEGER', 'auto_increment' => true],
            'date'    => ['type' => 'DATE'],
            'reason'  => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('holidays');

        // coupons
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'type'       => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'percent'], // percent | flat
            'value'      => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'min_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'max_discount'=>['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'valid_from' => ['type' => 'DATE', 'null' => true],
            'valid_to'   => ['type' => 'DATE', 'null' => true],
            'max_uses'   => ['type' => 'INTEGER', 'null' => true],
            'uses_count' => ['type' => 'INTEGER', 'default' => 0],
            'service_id' => ['type' => 'INTEGER', 'null' => true],
            'is_active'  => ['type' => 'INTEGER', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('coupons');

        // appointment_services (junction for multi-service)
        $this->forge->addField([
            'id'             => ['type' => 'INTEGER', 'auto_increment' => true],
            'appointment_id' => ['type' => 'INTEGER'],
            'service_id'     => ['type' => 'INTEGER'],
            'price'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('appointment_services');

        // payments log (proper accounting)
        $this->forge->addField([
            'id'                => ['type' => 'INTEGER', 'auto_increment' => true],
            'appointment_id'    => ['type' => 'INTEGER'],
            'user_id'           => ['type' => 'INTEGER', 'null' => true],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'currency'          => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'INR'],
            'method'            => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'razorpay'],
            'razorpay_order_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'razorpay_payment_id'=>['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'status'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'created'], // created|success|failed|refunded
            'raw_response'      => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('payments');

        // alter appointments — add subtotal, discount, coupon
        $this->forge->addColumn('appointments', [
            'subtotal'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0, 'after' => 'amount'],
            'discount'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0, 'after' => 'subtotal'],
            'coupon_code' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true, 'after' => 'discount'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('appointment_services', true);
        $this->forge->dropTable('coupons', true);
        $this->forge->dropTable('holidays', true);
        $this->forge->dropTable('working_hours', true);
        $this->forge->dropTable('banners', true);
        $this->forge->dropTable('settings', true);
        $this->forge->dropColumn('appointments', ['subtotal','discount','coupon_code']);
    }
}
