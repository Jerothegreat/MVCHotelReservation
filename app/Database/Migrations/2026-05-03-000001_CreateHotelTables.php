<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHotelTables extends Migration
{
    public function up()
    {
        // Room Rates Table
        $this->forge->addField([
            'room_capacity' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'room_type' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'rate_per_day' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
        ]);
        $this->forge->addKey(['room_capacity', 'room_type'], true);
        $this->forge->createTable('room_rates', true);

        // Reservations Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'customer_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '120',
            ],
            'contact_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '40',
            ],
            'from_date' => [
                'type' => 'DATE',
            ],
            'to_date' => [
                'type' => 'DATE',
            ],
            'room_type' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'room_capacity' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'payment_type' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'no_of_days' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'rate_per_day' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'subtotal' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'adjust_label' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
            ],
            'adjust_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'total_bill' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'reserved_at' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('reservations', true);
    }

    public function down()
    {
        $this->forge->dropTable('reservations', true);
        $this->forge->dropTable('room_rates', true);
    }
}
