<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Libraries\ReservationService;

class Reservation extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $data = [
            'activePage' => 'reservation',
            'pageTitle'  => "Reservation | Jero &amp; Vonn's Royal Chambers",
            'errors'     => [],
            'formData'   => $this->getEmptyFormData(),
            'billing'    => null,
            'showBilling'=> false,
        ];

        return view('reservation', $data);
    }

    public function submit()
    {
        $rules = [
            'customer_name'  => 'required|min_length[3]',
            'contact_number' => 'required|regex_match[/^[0-9+()\-\s]{7,20}$/]',
            'check_in'       => 'required|valid_date',
            'check_out'      => 'required|valid_date',
            'room_type'      => 'required|in_list[Suite,De Luxe,Regular]',
            'room_capacity'  => 'required|in_list[Family,Double,Single]',
            'payment_type'   => 'required|in_list[Cash,Cheque,Credit Card]',
        ];

        $formData = $this->request->getPost();

        if (! $this->validate($rules)) {
            return view('reservation', [
                'activePage' => 'reservation',
                'pageTitle'  => "Reservation | Jero &amp; Vonn's Royal Chambers",
                'errors'     => $this->validator->getErrors(),
                'formData'   => $formData,
                'billing'    => null,
                'showBilling'=> false,
            ]);
        }

        // Business Logic: Dates
        $checkIn = $formData['check_in'];
        $checkOut = $formData['check_out'];
        $today = date('Y-m-d');

        if ($checkIn < $today) {
            return $this->showError('Check-in date cannot be in the past.', $formData);
        }
        if ($checkOut <= $checkIn) {
            return $this->showError('Check-out date must be at least 1 day after check-in.', $formData);
        }

        // Billing Calculation
        $service = new ReservationService();
        $calcData = [
            'from_date'     => $checkIn,
            'to_date'       => $checkOut,
            'room_type'     => $formData['room_type'],
            'room_capacity' => $formData['room_capacity'],
            'payment_type'  => $formData['payment_type'],
        ];
        
        $billingResult = $service->calculateBilling($calcData);

        // Save to Database
        $model = new ReservationModel();
        $saveData = array_merge([
            'customer_name'  => $formData['customer_name'],
            'contact_number' => $formData['contact_number'],
            'from_date'      => $checkIn,
            'to_date'        => $checkOut,
            'room_type'      => $formData['room_type'],
            'room_capacity'  => $formData['room_capacity'],
            'payment_type'   => $formData['payment_type'],
            'reserved_at'    => date('Y-m-d H:i:s'),
        ], $billingResult);

        $model->save($saveData);

        return view('reservation', [
            'activePage' => 'reservation',
            'pageTitle'  => "Reservation | Jero &amp; Vonn's Royal Chambers",
            'errors'     => [],
            'formData'   => $formData,
            'billing'    => $saveData,
            'showBilling'=> true,
        ]);
    }

    private function getEmptyFormData()
    {
        return [
            'customer_name'  => '',
            'contact_number' => '',
            'check_in'       => '',
            'check_out'      => '',
            'room_type'      => '',
            'room_capacity'  => '',
            'payment_type'   => '',
        ];
    }

    private function showError($message, $formData)
    {
        return view('reservation', [
            'activePage' => 'reservation',
            'pageTitle'  => "Reservation | Jero &amp; Vonn's Royal Chambers",
            'errors'     => [$message],
            'formData'   => $formData,
            'billing'    => null,
            'showBilling'=> false,
        ]);
    }
}
