<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Task;
use Livewire\Attributes\On;

class ManageTask extends Component
{
    public $showModal = false;
    public $mode = 'create'; // create, edit, view
    public $taskId;

    // Form fields
    public $customer_name;
    public $service;
    public $task_date;
    public $due_date;
    public $status = 'Not Started';
    public $remarks;

    public function mount()
    {
        $this->task_date = now()->format('Y-m-d');
        $this->due_date = now()->addDays(7)->format('Y-m-d');
    }

    #[On('openManageTaskModal')]
    public function openCreateModal()
    {
        $this->reset();
        $this->mode = 'create';
        $this->task_date = now()->format('Y-m-d');
        $this->due_date = now()->addDays(7)->format('Y-m-d');
        $this->status = 'Not Started';
        $this->remarks = null;
        $this->showModal = true;
    }

    #[On('editTask')]
    public function editTask($id)
    {
        $this->loadTask($id, 'edit');
    }

    #[On('viewTask')]
    public function viewTask($id)
    {
        $this->loadTask($id, 'view');
    }

    public function loadTask($id, $mode)
    {
        $this->reset();
        $task = Task::findOrFail($id);
        $this->taskId = $task->id;
        $this->mode = $mode;

        $this->customer_name = $task->customer_name;
        $this->service = $task->service;
        $this->task_date = $task->task_date->format('Y-m-d');
        $this->due_date = $task->due_date->format('Y-m-d');
        $this->status = $task->status;
        $this->remarks = $task->remarks;

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset();
    }

    public function save()
    {
        if ($this->mode === 'view') return;

        $rules = [
            'customer_name' => 'required',
            'service' => 'required',
            'task_date' => 'required|date',
            'due_date' => 'required|date',
            'status' => 'required',
        ];

        $this->validate($rules);

        $data = [
            'customer_name' => $this->customer_name,
            'service' => $this->service,
            'task_date' => $this->task_date,
            'due_date' => $this->due_date,
            'status' => $this->status,
            'remarks' => $this->remarks,
        ];


        if ($this->mode === 'edit' && $this->taskId) {
            Task::find($this->taskId)->update($data);
            $message = 'Task updated successfully!';
        } else {
            Task::create($data);
            $message = 'Task created successfully!';
        }

        $this->dispatch('notify', ['message' => $message, 'type' => 'success']);
        $this->dispatch('taskSaved');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.manage-task');
    }
}
