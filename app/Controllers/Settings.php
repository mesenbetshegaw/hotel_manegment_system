<?php

namespace App\Controllers;

use App\Models\UserModel;

class Settings extends BaseController
{
    public function profile()
    {
        $model = new UserModel();
        $userId = session()->get('id');
        
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $data['user'] = $model->find($userId);
        
        if (!$data['user']) {
            return redirect()->to('/dashboard')->with('error', 'User not found');
        }
        
        return view('settings/profile', $data);
    }

    public function updateProfile()
    {
        $model = new UserModel();
        $id = session()->get('id');
        
        if (!$id) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'full_name' => 'required',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'username' => "required|min_length[3]|is_unique[users.username,id,{$id}]"
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'username' => $this->request->getPost('username')
        ];
        
        if ($model->update($id, $data)) {
            // Update session data
            session()->set('full_name', $data['full_name']);
            session()->set('email', $data['email']);
            session()->set('username', $data['username']);
            
            return redirect()->to('/settings/profile')->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update profile');
        }
    }

    public function changePassword()
    {
        $userId = session()->get('id');
        
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        return view('settings/change_password');
    }

    public function updatePassword()
    {
        $model = new UserModel();
        $id = session()->get('id');
        
        if (!$id) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $user = $model->find($id);
        
        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'User not found');
        }
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $current_password = $this->request->getPost('current_password');
        
        // Ensure we have a string password from the database
        $stored_password = is_array($user) ? ($user['password'] ?? '') : '';
        
        if (!password_verify((string)$current_password, (string)$stored_password)) {
            return redirect()->back()->with('error', 'Current password is incorrect');
        }
        
        $new_password = password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT);
        
        if ($model->update($id, ['password' => $new_password])) {
            return redirect()->to('/settings/profile')->with('success', 'Password changed successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to change password');
        }
    }
}