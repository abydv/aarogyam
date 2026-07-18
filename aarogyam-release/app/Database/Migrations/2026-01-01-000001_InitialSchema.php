<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitialSchema extends Migration
{
    public function up()
    {
        // users
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 190, 'unique' => true],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'patient'],
            'gender'     => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'dob'        => ['type' => 'DATE', 'null' => true],
            'address'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        // services
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 160, 'unique' => true],
            'title_en'    => ['type' => 'VARCHAR', 'constraint' => 200],
            'title_hi'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'short_en'    => ['type' => 'TEXT', 'null' => true],
            'short_hi'    => ['type' => 'TEXT', 'null' => true],
            'body_en'     => ['type' => 'TEXT', 'null' => true],
            'body_hi'     => ['type' => 'TEXT', 'null' => true],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'price'       => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'duration_min'=> ['type' => 'INTEGER', 'default' => 60],
            'category'    => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'panchkarma'],
            'is_active'   => ['type' => 'INTEGER', 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('services');

        // doctors
        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'auto_increment' => true],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 160, 'unique' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'specialty'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'qualification'=> ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'experience'   => ['type' => 'INTEGER', 'default' => 0],
            'bio_en'       => ['type' => 'TEXT', 'null' => true],
            'bio_hi'       => ['type' => 'TEXT', 'null' => true],
            'photo'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'    => ['type' => 'INTEGER', 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('doctors');

        // blogs
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 200, 'unique' => true],
            'title_en'   => ['type' => 'VARCHAR', 'constraint' => 250],
            'title_hi'   => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'excerpt_en' => ['type' => 'TEXT', 'null' => true],
            'excerpt_hi' => ['type' => 'TEXT', 'null' => true],
            'body_en'    => ['type' => 'TEXT', 'null' => true],
            'body_hi'    => ['type' => 'TEXT', 'null' => true],
            'image'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'author'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'tags'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'published'  => ['type' => 'INTEGER', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('blogs');

        // testimonials
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'city'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'message_en' => ['type' => 'TEXT'],
            'message_hi' => ['type' => 'TEXT', 'null' => true],
            'rating'     => ['type' => 'INTEGER', 'default' => 5],
            'photo'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'  => ['type' => 'INTEGER', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('testimonials');

        // appointments
        $this->forge->addField([
            'id'                => ['type' => 'INTEGER', 'auto_increment' => true],
            'user_id'           => ['type' => 'INTEGER', 'null' => true],
            'service_id'        => ['type' => 'INTEGER', 'null' => true],
            'doctor_id'         => ['type' => 'INTEGER', 'null' => true],
            'name'              => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'             => ['type' => 'VARCHAR', 'constraint' => 190],
            'phone'             => ['type' => 'VARCHAR', 'constraint' => 20],
            'appointment_date'  => ['type' => 'DATE'],
            'appointment_time'  => ['type' => 'VARCHAR', 'constraint' => 10],
            'notes'             => ['type' => 'TEXT', 'null' => true],
            'status'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'payment_status'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'unpaid'],
            'razorpay_order_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'razorpay_payment_id'=> ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('appointments');

        // treatment_history
        $this->forge->addField([
            'id'             => ['type' => 'INTEGER', 'auto_increment' => true],
            'user_id'        => ['type' => 'INTEGER'],
            'appointment_id' => ['type' => 'INTEGER', 'null' => true],
            'doctor_id'      => ['type' => 'INTEGER', 'null' => true],
            'diagnosis'      => ['type' => 'TEXT', 'null' => true],
            'prescription'   => ['type' => 'TEXT', 'null' => true],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'visit_date'     => ['type' => 'DATE'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('treatment_history');

        // contact_messages
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 190],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'message'    => ['type' => 'TEXT'],
            'is_read'    => ['type' => 'INTEGER', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('contact_messages');
    }

    public function down()
    {
        $this->forge->dropTable('contact_messages', true);
        $this->forge->dropTable('treatment_history', true);
        $this->forge->dropTable('appointments', true);
        $this->forge->dropTable('testimonials', true);
        $this->forge->dropTable('blogs', true);
        $this->forge->dropTable('doctors', true);
        $this->forge->dropTable('services', true);
        $this->forge->dropTable('users', true);
    }
}
