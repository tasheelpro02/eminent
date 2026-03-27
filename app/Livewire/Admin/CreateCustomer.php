<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Models\Customer;

class CreateCustomer extends Component
{
    use WithFileUploads;

    public $showModal = false;
    public $mode = 'create'; // create, edit, view
    public $customerId;

    // Form fields
    public $company_en;
    public $company_ar;
    public $license_number;
    public $mohre_number;
    public $immigration_card_number;
    public $email;
    public $mobile_number;
    public $owner;
    public $eid_number;
    public $address;
    public $emirates = 'Dubai';
    public $category = '1';
    public $is_pro = false;

    // Attachments
    public $attachments = [];
    public $newAttachmentName;
    public $newAttachmentFile;

    public function updatedCompanyEn($value)
    {
        $this->company_en = strtoupper($value);
    }

    public function updatedOwner($value)
    {
        $this->owner = ucwords(strtolower($value));
    }

    public function mount()
    {
        $this->resetAttachments();
    }

    #[On('openCreateCustomerModal')]
    public function openCreateModal()
    {
        $this->reset();
        $this->mode = 'create';
        $this->resetAttachments();
        $this->showModal = true;
    }

    #[On('editCustomer')]
    public function editCustomer($id)
    {
        $this->loadCustomer($id, 'edit');
    }

    #[On('viewCustomer')]
    public function viewCustomer($id)
    {
        $this->loadCustomer($id, 'view');
    }

    public function loadCustomer($id, $mode)
    {
        $this->reset();
        $customer = Customer::findOrFail($id);
        $this->customerId = $customer->id;
        $this->mode = $mode;

        $this->company_en = $customer->company_en;
        $this->company_ar = $customer->company_ar;
        $this->license_number = $customer->license_number;
        $this->mohre_number = $customer->mohre_number;
        $this->immigration_card_number = $customer->immigration_card_number;
        $this->email = $customer->email;
        $this->mobile_number = $customer->mobile_number;
        $this->owner = $customer->owner;
        $this->eid_number = $customer->eid_number;
        $this->address = $customer->address;
        $this->emirates = $customer->emirates;
        $this->category = $customer->category;
        $this->is_pro = $customer->is_pro;
        $this->attachments = $customer->attachments ?? [];

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset();
        $this->resetAttachments();
    }

    public function updatedIsPro()
    {
        if ($this->mode === 'create') {
            $this->resetAttachments();
        }
    }

    public function resetAttachments()
    {
        if ($this->is_pro) {
            $this->attachments = [
                ['name' => 'Emirates ID Copy', 'icon' => 'fa-id-card', 'file' => null, 'base64' => null],
            ];
        } else {
            $this->attachments = [
                ['name' => 'License copy', 'icon' => 'fa-file-signature', 'file' => null, 'base64' => null],
                ['name' => 'Immigration Card', 'icon' => 'fa-id-card', 'file' => null, 'base64' => null],
                ['name' => 'Owner EID', 'icon' => 'fa-id-card', 'file' => null, 'base64' => null],
                ['name' => 'Ejari', 'icon' => 'fa-file-contract', 'file' => null, 'base64' => null],
            ];
        }
    }

    public function addAttachment()
    {
        $this->validate([
            'newAttachmentName' => 'required',
            'newAttachmentFile' => 'required|image|max:2048', // 2MB Max
        ]);

        $base64 = $this->fileToBase64($this->newAttachmentFile);

        $this->attachments[] = [
            'name' => $this->newAttachmentName,
            'icon' => 'fa-file',
            'base64' => $base64
        ];

        $this->newAttachmentName = '';
        $this->newAttachmentFile = null;
        $this->dispatch('close-attach-modal');
    }

    public function removeAttachment($index)
    {
        if ($this->mode === 'view') return;
        
        unset($this->attachments[$index]);
        $this->attachments = array_values($this->attachments);
    }

    private function fileToBase64($file)
    {
        if (!$file) return null;
        $data = file_get_contents($file->getRealPath());
        $type = $file->getMimeType();
        return 'data:' . $type . ';base64,' . base64_encode($data);
    }

    public function save()
    {
        if ($this->mode === 'view') return;

        $rules = [
            'company_en' => 'required',
            'license_number' => 'required|unique:customers,license_number,' . $this->customerId,
            'mohre_number' => 'required|unique:customers,mohre_number,' . $this->customerId,
            'immigration_card_number' => 'required|unique:customers,immigration_card_number,' . $this->customerId,
            'email' => 'required|email|unique:customers,email,' . $this->customerId,
            'mobile_number' => 'required|unique:customers,mobile_number,' . $this->customerId,
            'eid_number' => 'required|digits:15|unique:customers,eid_number,' . $this->customerId,
        ];

        try {
            $this->validate($rules);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('showErrorPopup', ['errors' => $e->validator->errors()->all()]);
            throw $e;
        }


        // Handle attachment file uploads for existing slots
        foreach ($this->attachments as $index => $att) {
            if (isset($att['file']) && is_object($att['file'])) {
                $this->attachments[$index]['base64'] = $this->fileToBase64($att['file']);
                unset($this->attachments[$index]['file']);
            }
        }

        $data = [
            'company_en' => $this->company_en,
            'company_ar' => $this->company_ar,
            'license_number' => $this->license_number,
            'mohre_number' => $this->mohre_number,
            'immigration_card_number' => $this->immigration_card_number,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'owner' => $this->owner,
            'eid_number' => $this->eid_number,
            'address' => $this->address,
            'emirates' => $this->emirates,
            'category' => $this->category,
            'is_pro' => $this->is_pro,
            'attachments' => $this->attachments,
        ];

        if ($this->mode === 'edit' && $this->customerId) {
            Customer::find($this->customerId)->update($data);
            $message = 'Customer updated successfully!';
        } else {
            Customer::create($data);
            $message = 'Customer created successfully!';
        }

        $this->dispatch('notify', ['message' => $message, 'type' => 'success']);
        $this->dispatch('customerSaved');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.create-customer');
    }
}
