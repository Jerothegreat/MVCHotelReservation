<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Libraries\ReservationService;

class Admin extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $model = new ReservationModel();
        
        // Match Legacy List State
        $search = $this->request->getGet('search') ?? '';
        $paymentType = $this->request->getGet('payment_type') ?? '';
        $roomType = $this->request->getGet('room_type') ?? '';
        $fromDate = $this->request->getGet('from_date') ?? '';
        $toDate = $this->request->getGet('to_date') ?? '';
        $perPage = (int)($this->request->getGet('per_page') ?? 10);
        $page = (int)($this->request->getGet('page') ?? 1);

        if ($search) {
            $model->groupStart()
                  ->like('customer_name', $search)
                  ->orLike('contact_number', $search)
                  ->orLike('CAST(id AS CHAR)', $search)
                  ->groupEnd();
        }

        if ($paymentType) {
            $model->where('payment_type', $paymentType);
        }
        if ($roomType) {
            $model->where('room_type', $roomType);
        }
        if ($fromDate) {
            $model->where('from_date >=', $fromDate);
        }
        if ($toDate) {
            $model->where('to_date <=', $toDate);
        }

        $totalReservations = $model->countAllResults(false);
        $reservations = $model->orderBy('id', 'DESC')->paginate($perPage, 'default', $page);
        
        $editId = $this->request->getGet('edit');
        $editReservation = null;
        if ($editId) {
            $editReservation = (new ReservationModel())->find($editId);
        }

        $hasActiveFilters = ($search !== '' || $paymentType !== '' || $roomType !== '' || $fromDate !== '' || $toDate !== '');

        $data = [
            'activePage'        => 'admin',
            'pageTitle'         => "Admin | Jero &amp; Vonn's Six Star Hotel",
            'reservations'      => $reservations,
            'pager'             => $model->pager,
            'editReservation'   => $editReservation,
            'totalReservations' => $totalReservations,
            'hasActiveFilters'  => $hasActiveFilters,
            
            // List State for persistent filters
            'listState' => [
                'search'       => $search,
                'payment_type' => $paymentType,
                'room_type'    => $roomType,
                'from_date'    => $fromDate,
                'to_date'      => $toDate,
                'per_page'     => $perPage,
                'page'         => $page
            ],
            
            // Options
            'roomTypeOptions'   => ['Suite', 'De Luxe', 'Regular'],
            'capacityOptions'   => ['Family', 'Double', 'Single'],
            'paymentOptions'    => ['Cash', 'Cheque', 'Credit Card'],
            'perPageOptions'    => [10, 20, 50],
        ];

        return view('admin', $data);
    }

    public function update($id)
    {
        $rules = [
            'customer_name'  => 'required|min_length[3]',
            'contact_number' => 'required|regex_match[/^[0-9+()\-\s]{7,20}$/]',
            'from_date'      => 'required|valid_date',
            'to_date'        => 'required|valid_date',
            'room_type'      => 'required|in_list[Suite,De Luxe,Regular]',
            'room_capacity'  => 'required|in_list[Family,Double,Single]',
            'payment_type'   => 'required|in_list[Cash,Cheque,Credit Card]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $formData = $this->request->getPost();
        
        // Recalculate billing
        $service = new ReservationService();
        $billingResult = $service->calculateBilling([
            'from_date'     => $formData['from_date'],
            'to_date'       => $formData['to_date'],
            'room_type'     => $formData['room_type'],
            'room_capacity' => $formData['room_capacity'],
            'payment_type'  => $formData['payment_type'],
        ]);

        $model = new ReservationModel();
        $updateData = array_merge([
            'customer_name'  => $formData['customer_name'],
            'contact_number' => $formData['contact_number'],
            'from_date'      => $formData['from_date'],
            'to_date'        => $formData['to_date'],
            'room_type'      => $formData['room_type'],
            'room_capacity'  => $formData['room_capacity'],
            'payment_type'   => $formData['payment_type'],
        ], $billingResult);

        $model->update($id, $updateData);

        // Build redirect query to maintain filters
        $query = http_build_query([
            'search'       => $formData['search'] ?? '',
            'payment_type' => $formData['payment_type_filter'] ?? '', // renamed to avoid conflict with radio
            'room_type'    => $formData['room_type_filter'] ?? '',
            'from_date'    => $formData['from_date_filter'] ?? '',
            'to_date'      => $formData['to_date_filter'] ?? '',
            'per_page'     => $formData['per_page'] ?? 10,
            'page'         => $formData['page'] ?? 1,
        ]);

        return redirect()->to(base_url('admin?' . $query))->with('message', 'Reservation updated successfully.');
    }

    public function delete($id)
    {
        $model = new ReservationModel();
        $model->delete($id);
        
        return redirect()->to(base_url('admin'))->with('message', 'Reservation deleted successfully.');
    }
}
