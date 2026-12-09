<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AddtaskController extends BaseController
{
    public function index()
    {
        if (!session()->has('user_id') && session()->get('logged_in') == !true) {
            return redirect()->to('/login');
        }

        return view('addtask');
    }
}
