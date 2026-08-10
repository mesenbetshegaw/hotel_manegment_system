<?php

namespace App\Controllers;

use App\Models\GuestModel;
use App\Models\BookingModel;

class Guests extends BaseController
{
    public function index()
    {
        $model = new GuestModel();
        
        // Search functionality
        $search = $this->request->getGet('search');
        if ($search) {
            $data['guests'] = $model->like('first_name', $search)
                                    ->orLike('last_name', $search)
                                    ->orLike('email', $search)
                                    ->orLike('phone', $search)
                                    ->orderBy('created_at', 'DESC')
                                    ->findAll();
        } else {
            $data['guests'] = $model->orderBy('created_at', 'DESC')->findAll();
        }
        
        $data['search'] = $search;
        
        return view('guests/index', $data);
    }

    public function create()
    {
        return view('guests/create');
    }

    public function save()
    {
        $model = new GuestModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'permit_empty|valid_email',
            'phone' => 'permit_empty',
            'id_proof_number' => 'permit_empty'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'id_proof_type' => $this->request->getPost('id_proof_type'),
            'id_proof_number' => $this->request->getPost('id_proof_number'),
            'nationality' => $this->request->getPost('nationality')
        ];
        
        if ($model->save($data)) {
            return redirect()->to('/guests')->with('success', 'Guest added successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to add guest');
        }
    }

    public function edit($id)
    {
        $model = new GuestModel();
        $data['guest'] = $model->find($id);
        
        if (!$data['guest']) {
            return redirect()->to('/guests')->with('error', 'Guest not found');
        }
        
        return view('guests/edit', $data);
    }

    public function update($id)
    {
        $model = new GuestModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => "permit_empty|valid_email",
            'phone' => 'permit_empty',
            'id_proof_number' => 'permit_empty'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'id_proof_type' => $this->request->getPost('id_proof_type'),
            'id_proof_number' => $this->request->getPost('id_proof_number'),
            'nationality' => $this->request->getPost('nationality')
        ];
        
        if ($model->update($id, $data)) {
            return redirect()->to('/guests')->with('success', 'Guest updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update guest');
        }
    }

    public function delete($id)
    {
        $model = new GuestModel();
        $bookingModel = new BookingModel();
        
        // Check if guest has bookings
        $guestBookings = $bookingModel->where('guest_id', $id)->countAllResults();
        
        if ($guestBookings > 0) {
            return redirect()->to('/guests')->with('error', 'Cannot delete guest with booking history');
        }
        
        if ($model->delete($id)) {
            return redirect()->to('/guests')->with('success', 'Guest deleted successfully');
        } else {
            return redirect()->to('/guests')->with('error', 'Failed to delete guest');
        }
    }

    public function view($id)
    {
        $model = new GuestModel();
        $bookingModel = new BookingModel();
        
        $data['guest'] = $model->find($id);
        
        if (!$data['guest']) {
            return redirect()->to('/guests')->with('error', 'Guest not found');
        }
        
        // Get guest booking history
        $data['bookings'] = $bookingModel->select('bookings.*, rooms.room_number, rooms.room_type')
                                         ->join('rooms', 'rooms.id = bookings.room_id')
                                         ->where('guest_id', $id)
                                         ->orderBy('created_at', 'DESC')
                                         ->findAll();
        
        return view('guests/view', $data);
    }

    public function search()
    {
        $model = new GuestModel();
        $term = $this->request->getGet('term');
        
        $guests = $model->like('first_name', $term)
                        ->orLike('last_name', $term)
                        ->orLike('email', $term)
                        ->orLike('phone', $term)
                        ->findAll(10);
        
        $results = [];
        foreach ($guests as $guest) {
            $results[] = [
                'id' => $guest['id'],
                'text' => $guest['first_name'] . ' ' . $guest['last_name'] . ' (' . $guest['email'] . ')',
                'guest' => $guest
            ];
        }
        
        return $this->response->setJSON($results);
    }
}