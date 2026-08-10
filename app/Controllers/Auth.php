<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        
        $data = $model->where('username', $username)->first();
        
        if ($data) {
            $pass = $data['password'];
            $verify_pass = password_verify($password, $pass);
            
            if ($verify_pass) {
                $ses_data = [
                    'id'        => $data['id'],
                    'username'  => $data['username'],
                    'email'     => $data['email'],
                    'full_name' => $data['full_name'],
                    'role'      => $data['role'],
                    'logged_in' => true
                ];
                $session->set($ses_data);
                
                return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . $data['full_name']);
            } else {
                return redirect()->to('/login')->with('error', 'Invalid password');
            }
        } else {
            return redirect()->to('/login')->with('error', 'Username not found');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login')->with('success', 'You have been logged out');
    }
}