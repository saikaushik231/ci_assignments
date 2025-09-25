<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TaskController extends BaseController
{
    public function index()
    {
        $taskModel = new \App\Models\TaskModel();
        $data['tasks'] = $taskModel->findAll();
        return view('tasks', $data);
    }

    public function new()
    {
        return view('new');
    }
    public function create()
    {
        $taskModel = new \App\Models\TaskModel();

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $taskModel->insert($data);

        return redirect()->to('/tasks');
    }
    public function edit($id): string
    
    {
        $taskModel = new \App\Models\TaskModel();
        $task = $taskModel->find($id);
        if (!$task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task not found");
        }
        return view('edit', ['task' => $task]);
    }
    public function update($id): ResponseInterface
    {
        $taskModel = new \App\Models\TaskModel();

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $taskModel->update($id, $data);

        return redirect()->to('/tasks');
    }
    public function delete($id): ResponseInterface
    {
        $taskModel = new \App\Models\TaskModel();
        
        $taskModel->delete($id);                      
        return redirect()->to('/tasks');
    }
}