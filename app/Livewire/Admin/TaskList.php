<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Task;
use Livewire\WithPagination;

class TaskList extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $listeners = ['taskSaved' => '$refresh'];

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteTask($id)
    {
        Task::find($id)->delete();
        $this->dispatch('notify', ['message' => 'Task deleted successfully', 'type' => 'success']);
    }

    public function render()
    {
        $query = Task::orderBy($this->sortField, $this->sortDirection);


        if ($this->search) {
            $query->where(function($q) {
                $q->where('customer_name', 'like', '%' . $this->search . '%')
                  ->orWhere('service', 'like', '%' . $this->search . '%')
                  ->orWhere('status', 'like', '%' . $this->search . '%');
            });
        }

        $pendingCount = Task::whereIn('status', ['Pending', 'Processing', 'Not Started'])->count();

        return view('livewire.admin.task-list', [
            'tasks' => $query->paginate(10),
            'pendingCount' => $pendingCount
        ]);
    }
}
