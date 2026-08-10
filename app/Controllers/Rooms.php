<?php

namespace App\Controllers;

use App\Models\RoomModel;

class Rooms extends BaseController
{
    public function index()
    {
        $model = new RoomModel();
        $data['rooms'] = $model->orderBy('room_number', 'ASC')->findAll();
        return view('rooms/index', $data);
    }

    public function create()
    {
        return view('rooms/create');
    }

    public function save()
    {
        $model = new RoomModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'room_number' => 'required|is_unique[rooms.room_number]',
            'room_type' => 'required',
            'price' => 'required|numeric',
            'capacity' => 'required|numeric',
            'floor' => 'permit_empty|numeric'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $data = [
            'room_number' => $this->request->getPost('room_number'),
            'room_type' => $this->request->getPost('room_type'),
            'price' => $this->request->getPost('price'),
            'capacity' => $this->request->getPost('capacity'),
            'description' => $this->request->getPost('description'),
            'amenities' => $this->request->getPost('amenities'),
            'floor' => $this->request->getPost('floor'),
            'status' => 'available'
        ];
        
        if ($model->save($data)) {
            return redirect()->to('/rooms')->with('success', 'Room added successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to add room');
        }
    }

    public function edit($id)
    {
        $model = new RoomModel();
        $data['room'] = $model->find($id);
        
        if (!$data['room']) {
            return redirect()->to('/rooms')->with('error', 'Room not found');
        }
        
        return view('rooms/edit', $data);
    }

    public function update($id)
    {
        $model = new RoomModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'room_number' => "required|is_unique[rooms.room_number,id,{$id}]",
            'room_type' => 'required',
            'price' => 'required|numeric',
            'capacity' => 'required|numeric',
            'status' => 'required',
            'floor' => 'permit_empty|numeric'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $data = [
            'room_number' => $this->request->getPost('room_number'),
            'room_type' => $this->request->getPost('room_type'),
            'price' => $this->request->getPost('price'),
            'capacity' => $this->request->getPost('capacity'),
            'description' => $this->request->getPost('description'),
            'amenities' => $this->request->getPost('amenities'),
            'floor' => $this->request->getPost('floor'),
            'status' => $this->request->getPost('status')
        ];
        
        if ($model->update($id, $data)) {
            return redirect()->to('/rooms')->with('success', 'Room updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update room');
        }
    }

    public function delete($id)
    {
        $model = new RoomModel();
        
        // Check if room has active bookings
        $bookingModel = new \App\Models\BookingModel();
        $activeBookings = $bookingModel->where('room_id', $id)
                                       ->where('booking_status', 'confirmed')
                                       ->where('check_out_date >=', date('Y-m-d'))
                                       ->countAllResults();
        
        if ($activeBookings > 0) {
            return redirect()->to('/rooms')->with('error', 'Cannot delete room with active bookings');
        }
        
        if ($model->delete($id)) {
            return redirect()->to('/rooms')->with('success', 'Room deleted successfully');
        } else {
            return redirect()->to('/rooms')->with('error', 'Failed to delete room');
        }
    }

    public function view($id)
    {
        $model = new RoomModel();
        $bookingModel = new \App\Models\BookingModel();
        
        $data['room'] = $model->find($id);
        
        if (!$data['room']) {
            return redirect()->to('/rooms')->with('error', 'Room not found');
        }
        
        // Get room booking history
        $data['bookings'] = $bookingModel->where('room_id', $id)
                                         ->orderBy('created_at', 'DESC')
                                         ->findAll(20);
        
        return view('rooms/view', $data);
    }

    public function getAvailableRooms()
    {
        $model = new RoomModel();
        $check_in = $this->request->getGet('check_in');
        $check_out = $this->request->getGet('check_out');
        
        if ($check_in && $check_out) {
            $rooms = $model->getAvailableRooms($check_in, $check_out);
        } else {
            $rooms = $model->where('status', 'available')->findAll();
        }
        
        return $this->response->setJSON($rooms);
    }
}