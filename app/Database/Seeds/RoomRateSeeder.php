<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoomRateSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['room_capacity' => 'Single', 'room_type' => 'Regular', 'rate_per_day' => 100.00],
            ['room_capacity' => 'Single', 'room_type' => 'De Luxe', 'rate_per_day' => 300.00],
            ['room_capacity' => 'Single', 'room_type' => 'Suite',   'rate_per_day' => 500.00],
            ['room_capacity' => 'Double', 'room_type' => 'Regular', 'rate_per_day' => 200.00],
            ['room_capacity' => 'Double', 'room_type' => 'De Luxe', 'rate_per_day' => 500.00],
            ['room_capacity' => 'Double', 'room_type' => 'Suite',   'rate_per_day' => 800.00],
            ['room_capacity' => 'Family', 'room_type' => 'Regular', 'rate_per_day' => 500.00],
            ['room_capacity' => 'Family', 'room_type' => 'De Luxe', 'rate_per_day' => 750.00],
            ['room_capacity' => 'Family', 'room_type' => 'Suite',   'rate_per_day' => 1000.00],
        ];

        // Using Query Builder
        $this->db->table('room_rates')->ignore(true)->insertBatch($data);
    }
}
