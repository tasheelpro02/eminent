<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use Livewire\Component;
use Livewire\WithPagination;

class ServiceList extends Component
{
    use WithPagination;

    public $search = '';
    public $category = 'ALL';
    public $sortBy = 'code';
    public $sortDirection = 'asc';

    protected $queryString = ['search', 'category', 'sortBy', 'sortDirection'];

    protected $listeners = ['service-saved' => '$refresh'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedCategory()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function deleteService(Service $service)
    {
        $service->delete();
        $this->dispatch('service-deleted');
    }

    public function render()
    {
        $query = Service::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->category !== 'ALL') {
            $query->where('category', $this->category);
        }

        return view('livewire.admin.service-list', [
            'services' => $query->orderBy($this->sortBy, $this->sortDirection)->paginate(10),
            'totalCount' => Service::count(),
            'filteredCount' => $query->count(),
        ]);
    }
}
