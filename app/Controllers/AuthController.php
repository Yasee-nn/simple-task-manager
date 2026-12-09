<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    public function register()
    {
        return view('auth/register');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function store()
    {
        try {

            $data = $this->request->getPost();

            if (!$data || empty($data)) {
                return redirect()->back()
                    ->with('error', 'No fields can be left empty.');
            }

            $data = [
                'name' => strtolower(trim($this->request->getPost('name'))),
                'email' => strtolower(trim($this->request->getPost('email'))),
                'password' => $this->request->getPost('password'),
            ];

            $rules = [
                'name' => 'required|alpha_space|min_length[3]|max_length[100]',
                'email' => 'required|valid_email|max_length[100]',
                'password' => 'required|min_length[8]|max_length[100]'
            ];

            if (!$this->validateData($data, $rules)) {
                return redirect()->back()
                    ->with('errors', $this->validator->getErrors());
            }

            $data['password'] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );

            $model = new UserModel();

            if ($model->where('email', $data['email'])->first()) {
                return redirect()->back()
                    ->with('error', 'Email already exists.');
            }

            $model->insert($data);

            return redirect()->back()
                ->with('message', 'Registration successful.');
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());
            return redirect()->back()
                ->with('error', 'Somthing went wrong!');
        }
    }

    public function authenticate()
    {
        try {

            $data = $this->request->getPost();

            if (!$data || empty($data)) {
                return redirect()->back()
                    ->with('error', 'No fields can be left empty.');
            }

            $data = [
                'email' => strtolower(trim($this->request->getPost('email'))),
                'password' => $this->request->getPost('password'),
            ];

            $rules = [
                'email' => 'required|valid_email|max_length[100]',
                'password' => 'required|min_length[8]|max_length[100]'
            ];

            if (!$this->validateData($data, $rules)) {
                return redirect()->back()
                    ->with('errors', $this->validator->getErrors());
            }

            $model = new UserModel();

            $user = $model->where('email', $data['email'])->first();

            if (!$user) {
                return redirect()->back()
                    ->with('error', 'User not found.');
            }

            if (!password_verify($data['password'], $user['password'])) {
                return redirect()->back()
                    ->with('error', 'Incorrect password.');
            }

            session()->regenerate();

            session()->set([
                "user_id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email'],
                "logged_in" => true
            ]);

            return redirect()->to('/')
                ->with('message', 'Logged in successfully.');
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());
            return redirect()->back()
                ->with('error', 'Somthing went wrong!');
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
