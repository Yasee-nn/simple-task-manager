<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            [
                'title' => 'learn python',
                'desc' => 'learn python basic to advance.',
                'status' => 'pending'

            ],
            [
                'title' => 'learn dart',
                'desc' => 'learn dart basic to advance.',
                'status' => 'finished'

            ],
            [
                'title' => 'learn java',
                'desc' => 'learn java basic to advance.',
                'status' => 'finished'

            ],
            [
                'title' => 'learn rust',
                'desc' => 'learn rust basic to advance.',
                'status' => 'finished'

            ]

        ];

        if (!session()->has('user_id') && session()->get('logged_in') == !true) {
            return redirect()->to('/login');
        }

        return view('home', ['tasks' => $data]);
    }
}
