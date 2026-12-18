<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TasksModel;
use CodeIgniter\HTTP\ResponseInterface;

class TaskController extends BaseController
{
    public function index()
    {
        return view('addtask');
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
                'title' => strtolower(trim($this->request->getPost('title'))),
                'desc' => strtolower(trim($this->request->getPost('desc'))),
            ];

            $rules = [
                'title' => 'required',
                'desc' => 'required'
            ];

            if (!$this->validateData($data, $rules)) {
                return redirect()->back()
                    ->with('errors', $this->validator->getErrors());
            }

            $model = new TasksModel();

            $data = ['user_id' => session()->get('user_id'), ...$data];

            $model->insert($data);

            return redirect()->to('/');
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());
            return redirect()->back()
                ->with('error', 'Somthing went wrong!');
        }
    }
    /** @param int $id */
    public function update($id)
    {
        try {

            $model = new TasksModel();

            $inputs = $this->request->getPost();

            $task = $model->where('user_id', session()->get('user_id'))->find($id);

            if (!$task) {
                return redirect()->back()
                    ->with('error', 'Task not found.');
            }

            $data = [];
            $rules = [];

            foreach ($inputs as $field => $value) {
                if ($task[$field] !== $value) {
                    $data[$field] = strtolower(trim($value));
                }
            }

            $rulesSet = [
                'title' => 'permit_empty',
                'desc' => 'permit_empty',
                'status' => 'permit_empty|in_list[pending,completed,incompleted]',
            ];

            foreach ($data as $field => $value) {
                $rules[$field] = $rulesSet[$field];
            }

            if (!$this->validateData($data, $rules)) {
                return redirect()->back()
                    ->with('errors', $this->validator->getErrors());
            }

            $model->where('user_id', session()->get('user_id'))->update($id, $data);

            return redirect()->to('/');
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());
            return redirect()->back()
                ->with('error', 'Somthing went wrong!');
        }
    }

    /** @param int $id */
    public function delete($id)
    {
        try {

            $model = new TasksModel();

            $model->where('id', $id)->where('user_id', session()->get('user_id'))->delete();

            return redirect()->back();
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());
            return redirect()->back()
                ->with('error', 'Somthing went wrong!');
        }
    }
}
