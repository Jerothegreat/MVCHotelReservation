<?php

namespace App\Libraries;

use App\Models\RoomRateModel;

class ReservationService
{
    public function calculateBilling(array $data): array
    {
        $roomRateModel = new RoomRateModel();
        
        // Fetch rate from DB
        $rateRow = $roomRateModel->where([
            'room_capacity' => $data['room_capacity'],
            'room_type'     => $data['room_type']
        ])->first();

        $ratePerDay = $rateRow ? (float)$rateRow['rate_per_day'] : 0.0;
        
        $fromDate = new \DateTime($data['from_date']);
        $toDate = new \DateTime($data['to_date']);
        $days = (int)$fromDate->diff($toDate)->format('%a');
        
        $subtotal = $ratePerDay * $days;
        $adjustLabel = 'Discount';
        $adjustValue = 0.00;

        if ($data['payment_type'] === 'Cash') {
            if ($days >= 6) {
                $adjustValue = $subtotal * 0.15;
            } elseif ($days >= 3) {
                $adjustValue = $subtotal * 0.10;
            }
            $total = $subtotal - $adjustValue;
        } elseif ($data['payment_type'] === 'Cheque') {
            $adjustLabel = 'Additional Charge';
            $adjustValue = $subtotal * 0.05;
            $total = $subtotal + $adjustValue;
        } else {
            // Credit Card
            $adjustLabel = 'Additional Charge';
            $adjustValue = $subtotal * 0.10;
            $total = $subtotal + $adjustValue;
        }

        return [
            'days'         => $days,
            'rate_per_day' => $ratePerDay,
            'subtotal'     => $subtotal,
            'adjust_label' => $adjustLabel,
            'adjust_value' => $adjustValue,
            'total_bill'   => $total,
        ];
    }
}
