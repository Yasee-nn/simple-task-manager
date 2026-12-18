<?php

namespace App\Controllers;

use App\Models\TasksModel;

class HomeController extends BaseController
{
    public function index()
    {
        $model = new TasksModel();

        $data = $model->where('user_id', session()->get('user_id'))->orderBy('created_At','desc')->findAll();

        return view('home', ['tasks' => $data]);
    }
}
