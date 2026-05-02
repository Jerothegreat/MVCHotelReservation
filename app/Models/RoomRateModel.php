<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomRateModel extends Model
{
    protected $table            = 'room_rates';
    protected $primaryKey       = ['room_capacity', 'room_type'];
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['room_capacity', 'room_type', 'rate_per_day'];
}
