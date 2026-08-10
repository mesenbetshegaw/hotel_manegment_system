<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\RoomModel;
use App\Models\GuestModel;
use App\Models\PaymentModel;

class Bookings extends BaseController
{
    public function index()
    {
        $model = new BookingModel();
        
        // Get filter parameters
        $status = $this->request->getGet('status');
        $from_date = $this->request->getGet('from_date');
        $to_date = $this->request->getGet('to_date');
        
        $builder = $model->select('bookings.*, guests.first_name, guests.last_name, guests.email, guests.phone, rooms.room_number, rooms.room_type')
                        ->join('guests', 'guests.id = bookings.guest_id')
                        ->join('rooms', 'rooms.id = bookings.room_id');
        
        if ($status) {
            $builder->where('bookings.booking_status', $status);
        }
        
        if ($from_date) {
            $builder->where('bookings.check_in_date >=', $from_date);
        }
        
        if ($to_date) {
            $builder->where('bookings.check_out_date <=', $to_date);
        }
        
        $data['bookings'] = $builder->orderBy('bookings.created_at', 'DESC')->findAll();
        $data['status'] = $status;
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        
        return view('bookings/index', $data);
    }

    public function create()
    {
        $roomModel = new RoomModel();
        $guestModel = new GuestModel();
        
        $data['rooms'] = $roomModel->where('status', 'available')->findAll();
        $data['guests'] = $guestModel->findAll();
        
        // If guest_id is passed in URL
        $guest_id = $this->request->getGet('guest_id');
        if ($guest_id) {
            $data['selected_guest'] = $guestModel->find($guest_id);
        }
        
        return view('bookings/create', $data);
    }

    public function save()
    {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'guest_id' => 'required|numeric',
            'room_id' => 'required|numeric',
            'check_in_date' => 'required|valid_date[Y-m-d]',
            'check_out_date' => 'required|valid_date[Y-m-d]',
            'adults' => 'required|numeric|greater_than[0]',
            'children' => 'permit_empty|numeric'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        // Check room availability
        $check_in = $this->request->getPost('check_in_date');
        $check_out = $this->request->getPost('check_out_date');
        $room_id = $this->request->getPost('room_id');
        
        $bookingModel = new BookingModel();
        $conflictingBookings = $bookingModel->where('room_id', $room_id)
                                           ->where('booking_status !=', 'cancelled')
                                           ->groupStart()
                                               ->where('check_in_date <=', $check_out)
                                               ->where('check_out_date >=', $check_in)
                                           ->groupEnd()
                                           ->countAllResults();
        
        if ($conflictingBookings > 0) {
            return redirect()->back()->withInput()->with('error', 'Room is not available for selected dates');
        }
        
        // Generate unique booking number
        $booking_number = 'BKG' . date('Ymd') . rand(1000, 9999);
        
        // Calculate total price
        $room = $roomModel->find($room_id);
        $check_in_date = new \DateTime($check_in);
        $check_out_date = new \DateTime($check_out);
        $nights = $check_out_date->diff($check_in_date)->days;
        $total_price = $room['price'] * $nights;
        
        $data = [
            'booking_number' => $booking_number,
            'guest_id' => $this->request->getPost('guest_id'),
            'room_id' => $room_id,
            'check_in_date' => $check_in,
            'check_out_date' => $check_out,
            'adults' => $this->request->getPost('adults'),
            'children' => $this->request->getPost('children') ?: 0,
            'total_price' => $total_price,
            'special_requests' => $this->request->getPost('special_requests'),
            'booking_status' => 'confirmed',
            'payment_status' => 'pending',
            'created_by' => session()->get('id')
        ];
        
        if ($bookingModel->save($data)) {
            // Update room status
            $roomModel->update($room_id, ['status' => 'occupied']);
            
            return redirect()->to('/bookings')->with('success', 'Booking created successfully. Booking #: ' . $booking_number);
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to create booking');
        }
    }

    public function edit($id)
    {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        $guestModel = new GuestModel();
        
        $data['booking'] = $bookingModel->find($id);
        
        if (!$data['booking']) {
            return redirect()->to('/bookings')->with('error', 'Booking not found');
        }
        
        $data['rooms'] = $roomModel->findAll();
        $data['guests'] = $guestModel->findAll();
        
        return view('bookings/edit', $data);
    }

    public function update($id)
    {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'guest_id' => 'required|numeric',
            'room_id' => 'required|numeric',
            'check_in_date' => 'required|valid_date[Y-m-d]',
            'check_out_date' => 'required|valid_date[Y-m-d]',
            'adults' => 'required|numeric|greater_than[0]',
            'booking_status' => 'required',
            'payment_status' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $old_booking = $bookingModel->find($id);
        
        // Calculate new total price if dates or room changed
        $room_id = $this->request->getPost('room_id');
        $check_in = $this->request->getPost('check_in_date');
        $check_out = $this->request->getPost('check_out_date');
        
        $room = $roomModel->find($room_id);
        $check_in_date = new \DateTime($check_in);
        $check_out_date = new \DateTime($check_out);
        $nights = $check_out_date->diff($check_in_date)->days;
        $total_price = $room['price'] * $nights;
        
        $data = [
            'guest_id' => $this->request->getPost('guest_id'),
            'room_id' => $room_id,
            'check_in_date' => $check_in,
            'check_out_date' => $check_out,
            'adults' => $this->request->getPost('adults'),
            'children' => $this->request->getPost('children') ?: 0,
            'total_price' => $total_price,
            'special_requests' => $this->request->getPost('special_requests'),
            'booking_status' => $this->request->getPost('booking_status'),
            'payment_status' => $this->request->getPost('payment_status')
        ];
        
        if ($bookingModel->update($id, $data)) {
            // Update room status if changed
            if ($old_booking['room_id'] != $room_id) {
                // Make old room available
                $roomModel->update($old_booking['room_id'], ['status' => 'available']);
                // Make new room occupied if booking is confirmed
                if ($data['booking_status'] == 'confirmed') {
                    $roomModel->update($room_id, ['status' => 'occupied']);
                }
            } else {
                // Update room status based on booking status
                if ($data['booking_status'] == 'confirmed') {
                    $roomModel->update($room_id, ['status' => 'occupied']);
                } elseif ($data['booking_status'] == 'cancelled' || $data['booking_status'] == 'completed') {
                    $roomModel->update($room_id, ['status' => 'available']);
                }
            }
            
            return redirect()->to('/bookings')->with('success', 'Booking updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update booking');
        }
    }

    public function delete($id)
    {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        
        $booking = $bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->to('/bookings')->with('error', 'Booking not found');
        }
        
        // Make room available
        $roomModel->update($booking['room_id'], ['status' => 'available']);
        
        if ($bookingModel->delete($id)) {
            return redirect()->to('/bookings')->with('success', 'Booking deleted successfully');
        } else {
            return redirect()->to('/bookings')->with('error', 'Failed to delete booking');
        }
    }

    public function view($id)
    {
        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();
        
        $data['booking'] = $bookingModel->getBookingDetails($id);
        
        if (!$data['booking']) {
            return redirect()->to('/bookings')->with('error', 'Booking not found');
        }
        
        // Get payments for this booking
        $data['payments'] = $paymentModel->where('booking_id', $id)->findAll();
        
        // Calculate total paid
        $data['total_paid'] = $paymentModel->where('booking_id', $id)
                                           ->selectSum('amount')
                                           ->get()
                                           ->getRowArray()['amount'] ?? 0;
        
        // Calculate balance
        $data['balance'] = $data['booking']['total_price'] - $data['total_paid'];
        
        return view('bookings/view', $data);
    }

    public function checkAvailability()
    {
        $check_in = $this->request->getPost('check_in');
        $check_out = $this->request->getPost('check_out');
        $room_id = $this->request->getPost('room_id');
        
        $bookingModel = new BookingModel();
        
        $query = $bookingModel->where('booking_status !=', 'cancelled')
                              ->groupStart()
                                  ->where('check_in_date <=', $check_out)
                                  ->where('check_out_date >=', $check_in)
                              ->groupEnd();
        
        if ($room_id) {
            $query->where('room_id', $room_id);
            $is_available = $query->countAllResults() == 0;
            return $this->response->setJSON(['available' => $is_available]);
        } else {
            // Get all unavailable rooms
            $unavailable_rooms = $query->findColumn('room_id') ?: [];
            return $this->response->setJSON(['unavailable_rooms' => $unavailable_rooms]);
        }
    }

    public function invoice($id)
    {
        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();
        
        $data['booking'] = $bookingModel->getBookingDetails($id);
        
        if (!$data['booking']) {
            return redirect()->to('/bookings')->with('error', 'Booking not found');
        }
        
        $data['payments'] = $paymentModel->where('booking_id', $id)->findAll();
        $data['total_paid'] = $paymentModel->where('booking_id', $id)
                                           ->selectSum('amount')
                                           ->get()
                                           ->getRowArray()['amount'] ?? 0;
        
        return view('bookings/invoice', $data);
    }

    public function calendar()
    {
        $bookingModel = new BookingModel();
        
        $bookings = $bookingModel->select('bookings.*, guests.first_name, guests.last_name, rooms.room_number')
                                 ->join('guests', 'guests.id = bookings.guest_id')
                                 ->join('rooms', 'rooms.id = bookings.room_id')
                                 ->where('booking_status !=', 'cancelled')
                                 ->findAll();
        
        $events = [];
        foreach ($bookings as $booking) {
            $events[] = [
                'title' => $booking['room_number'] . ' - ' . $booking['first_name'] . ' ' . $booking['last_name'],
                'start' => $booking['check_in_date'],
                'end' => date('Y-m-d', strtotime($booking['check_out_date'] . ' +1 day')),
                'url' => '/bookings/view/' . $booking['id'],
                'backgroundColor' => $this->getStatusColor($booking['booking_status'])
            ];
        }
        
        $data['events'] = json_encode($events);
        return view('bookings/calendar', $data);
    }

    private function getStatusColor($status)
    {
        switch ($status) {
            case 'confirmed':
                return '#28a745';
            case 'pending':
                return '#ffc107';
            case 'cancelled':
                return '#dc3545';
            case 'completed':
                return '#17a2b8';
            default:
                return '#6c757d';
        }
    }
}