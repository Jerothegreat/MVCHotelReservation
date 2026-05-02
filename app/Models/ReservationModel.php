<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table            = 'reservations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'customer_name',
        'contact_number',
        'from_date',
        'to_date',
        'room_type',
        'room_capacity',
        'payment_type',
        'no_of_days',
        'rate_per_day',
        'subtotal',
        'adjust_label',
        'adjust_value',
        'total_bill',
        'reserved_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // No updated_at in current schema
}
