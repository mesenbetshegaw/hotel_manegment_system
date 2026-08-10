<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class Services extends BaseController
{
    public function index()
    {
        $model = new ServiceModel();
        $data['services'] = $model->orderBy('category', 'ASC')->findAll();
        return view('services/index', $data);
    }

    public function create()
    {
        return view('services/create');
    }

    public function save()
    {
        $model = new ServiceModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'service_name' => 'required',
            'price' => 'required|numeric|greater_than[0]',
            'category' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $data = [
            'service_name' => $this->request->getPost('service_name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'category' => $this->request->getPost('category')
        ];
        
        if ($model->save($data)) {
            return redirect()->to('/services')->with('success', 'Service added successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to add service');
        }
    }

    public function edit($id)
    {
        $model = new ServiceModel();
        $data['service'] = $model->find($id);
        
        if (!$data['service']) {
            return redirect()->to('/services')->with('error', 'Service not found');
        }
        
        return view('services/edit', $data);
    }

    public function update($id)
    {
        $model = new ServiceModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'service_name' => 'required',
            'price' => 'required|numeric|greater_than[0]',
            'category' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $data = [
            'service_name' => $this->request->getPost('service_name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'category' => $this->request->getPost('category')
        ];
        
        if ($model->update($id, $data)) {
            return redirect()->to('/services')->with('success', 'Service updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update service');
        }
    }

    public function delete($id)
    {
        $model = new ServiceModel();
        
        // Check if service is used in bookings
        $bookingServiceModel = new \App\Models\BookingServiceModel();
        $usageCount = $bookingServiceModel->where('service_id', $id)->countAllResults();
        
        if ($usageCount > 0) {
            return redirect()->to('/services')->with('error', 'Cannot delete service that has been used in bookings');
        }
        
        if ($model->delete($id)) {
            return redirect()->to('/services')->with('success', 'Service deleted successfully');
        } else {
            return redirect()->to('/services')->with('error', 'Failed to delete service');
        }
    }
}