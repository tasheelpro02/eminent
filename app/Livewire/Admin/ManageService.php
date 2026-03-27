<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use Livewire\Component;

class ManageService extends Component
{
    public $isOpen = false;
    public $serviceId = null;
    
    public $code = '';
    public $category = '';
    public $name = '';
    public $gov_fee = 0;
    public $trans_fee = 0;
    public $service_fee = 0;
    public $other_charges = 0;

    protected $listeners = ['openModal', 'editService'];

    protected $rules = [
        'code' => 'required|string',
        'category' => 'required|string',
        'name' => 'required|string',
        'gov_fee' => 'numeric|min:0',
        'trans_fee' => 'numeric|min:0',
        'service_fee' => 'numeric|min:0',
        'other_charges' => 'numeric|min:0',
    ];

    public function updatedName($value)
    {
        $this->name = ucwords(strtolower($value));
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['serviceId', 'code', 'category', 'name', 'gov_fee', 'trans_fee', 'service_fee', 'other_charges']);
        $this->isOpen = true;
    }

    public function editService(Service $service)
    {
        $this->resetValidation();
        $this->serviceId = $service->id;
        $this->code = $service->code;
        $this->category = $service->category;
        $this->name = $service->name;
        $this->gov_fee = $service->gov_fee;
        $this->trans_fee = $service->trans_fee;
        $this->service_fee = $service->service_fee;
        $this->other_charges = $service->other_charges;
        $this->isOpen = true;
    }

    public function save()
    {
        $this->validate();

        // Unique check
        $existing = Service::where('code', $this->code)
            ->when($this->serviceId, fn($q) => $q->where('id', '!=', $this->serviceId))
            ->first();

        if ($existing) {
            $this->addError('code', 'This service code is already in use.');
            return;
        }

        $data = [
            'code' => $this->code,
            'category' => $this->category,
            'name' => $this->name,
            'gov_fee' => $this->gov_fee ?: 0,
            'trans_fee' => $this->trans_fee ?: 0,
            'service_fee' => $this->service_fee ?: 0,
            'other_charges' => $this->other_charges ?: 0,
        ];

        if ($this->serviceId) {
            Service::find($this->serviceId)->update($data);
            $message = 'Service updated successfully!';
        } else {
            Service::create($data);
            $message = 'Service created successfully!';
        }

        $this->isOpen = false;
        $this->dispatch('service-saved');
        $this->dispatch('swal:alert', icon: 'success', title: 'Success', text: $message);
    }

    public function getTotalProperty()
    {
        return (float)($this->gov_fee ?: 0) + (float)($this->trans_fee ?: 0) + (float)($this->service_fee ?: 0) + (float)($this->other_charges ?: 0);
    }

    public function render()
    {
        return view('livewire.admin.manage-service');
    }
}
