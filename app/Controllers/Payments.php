<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\BookingModel;

class Payments extends BaseController
{
    public function index()
    {
        $model = new PaymentModel();
        
        // Get filter parameters
        $from_date = $this->request->getGet('from_date');
        $to_date = $this->request->getGet('to_date');
        
        $builder = $model->select('payments.*, bookings.booking_number, guests.first_name, guests.last_name')
                        ->join('bookings', 'bookings.id = payments.booking_id')
                        ->join('guests', 'guests.id = bookings.guest_id');
        
        if ($from_date) {
            $builder->where('payments.payment_date >=', $from_date);
        }
        
        if ($to_date) {
            $builder->where('payments.payment_date <=', $to_date);
        }
        
        $data['payments'] = $builder->orderBy('payments.payment_date', 'DESC')->findAll();
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        
        // Calculate totals
        $total_query = $model->selectSum('amount');
        if ($from_date) {
            $total_query->where('payment_date >=', $from_date);
        }
        if ($to_date) {
            $total_query->where('payment_date <=', $to_date);
        }
        $data['total_amount'] = $total_query->get()->getRowArray()['amount'] ?? 0;
        
        return view('payments/index', $data);
    }

    public function create($booking_id)
    {
        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();
        
        $data['booking'] = $bookingModel->getBookingDetails($booking_id);
        
        if (!$data['booking']) {
            return redirect()->to('/payments')->with('error', 'Booking not found');
        }
        
        // Calculate total paid
        $data['total_paid'] = $paymentModel->where('booking_id', $booking_id)
                                           ->selectSum('amount')
                                           ->get()
                                           ->getRowArray()['amount'] ?? 0;
        
        // Calculate balance
        $data['balance'] = $data['booking']['total_price'] - $data['total_paid'];
        
        return view('payments/create', $data);
    }

    public function save()
    {
        $model = new PaymentModel();
        $bookingModel = new BookingModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'booking_id' => 'required|numeric',
            'amount' => 'required|numeric|greater_than[0]',
            'payment_date' => 'required|valid_date[Y-m-d]',
            'payment_method' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $booking_id = $this->request->getPost('booking_id');
        $amount = $this->request->getPost('amount');
        
        // Calculate total paid so far
        $total_paid = $model->where('booking_id', $booking_id)
                            ->selectSum('amount')
                            ->get()
                            ->getRowArray()['amount'] ?? 0;
        
        // Get booking total
        $booking = $bookingModel->find($booking_id);
        
        // Check if payment exceeds total
        if (($total_paid + $amount) > $booking['total_price']) {
            return redirect()->back()->withInput()->with('error', 'Payment amount exceeds booking total');
        }
        
        $data = [
            'booking_id' => $booking_id,
            'amount' => $amount,
            'payment_date' => $this->request->getPost('payment_date'),
            'payment_method' => $this->request->getPost('payment_method'),
            'transaction_id' => $this->request->getPost('transaction_id'),
            'payment_status' => 'completed',
            'notes' => $this->request->getPost('notes')
        ];
        
        if ($model->save($data)) {
            // Update booking payment status
            $new_total_paid = $total_paid + $amount;
            if ($new_total_paid >= $booking['total_price']) {
                $bookingModel->update($booking_id, ['payment_status' => 'paid']);
            } else {
                $bookingModel->update($booking_id, ['payment_status' => 'partial']);
            }
            
            return redirect()->to('/payments')->with('success', 'Payment recorded successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to record payment');
        }
    }

    public function receipt($id)
    {
        $model = new PaymentModel();
        
        $data['payment'] = $model->select('payments.*, bookings.booking_number, guests.first_name, guests.last_name, guests.email, guests.phone, rooms.room_number, rooms.room_type, bookings.check_in_date, bookings.check_out_date, bookings.total_price')
                                 ->join('bookings', 'bookings.id = payments.booking_id')
                                 ->join('guests', 'guests.id = bookings.guest_id')
                                 ->join('rooms', 'rooms.id = bookings.room_id')
                                 ->where('payments.id', $id)
                                 ->first();
        
        if (!$data['payment']) {
            return redirect()->to('/payments')->with('error', 'Payment not found');
        }
        
        return view('payments/receipt', $data);
    }

    public function view($id)
    {
        $model = new PaymentModel();
        
        $data['payment'] = $model->select('payments.*, bookings.booking_number, guests.first_name, guests.last_name, guests.email, guests.phone, rooms.room_number')
                                 ->join('bookings', 'bookings.id = payments.booking_id')
                                 ->join('guests', 'guests.id = bookings.guest_id')
                                 ->join('rooms', 'rooms.id = bookings.room_id')
                                 ->where('payments.id', $id)
                                 ->first();
        
        if (!$data['payment']) {
            return redirect()->to('/payments')->with('error', 'Payment not found');
        }
        
        return view('payments/view', $data);
    }
}