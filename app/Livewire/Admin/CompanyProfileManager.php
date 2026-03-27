<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\CompanyProfile;

class CompanyProfileManager extends Component
{
    use WithFileUploads;

    public $logo;
    public $logo_base64;
    
    public $name;
    public $trn;
    public $registration_number;
    public $currency = 'AED';
    public $industry;
    public $established_date;
    public $phone;
    public $email;
    public $website;
    public $address_line1;
    public $address_line2;
    public $city;
    public $po_box;
    public $language = 'en';
    public $description;

    public function mount()
    {
        $profile = CompanyProfile::first();
        if ($profile) {
            $this->name = $profile->name;
            $this->logo_base64 = $profile->logo;
            $this->trn = $profile->trn;
            $this->registration_number = $profile->registration_number;
            $this->currency = $profile->currency;
            $this->industry = $profile->industry;
            $this->established_date = $profile->established_date ? $profile->established_date->format('Y-m-d') : null;
            $this->phone = $profile->phone;
            $this->email = $profile->email;
            $this->website = $profile->website;
            $this->address_line1 = $profile->address_line1;
            $this->address_line2 = $profile->address_line2;
            $this->city = $profile->city;
            $this->po_box = $profile->po_box;
            $this->language = $profile->language;
            $this->description = $profile->description;
        }
    }

    public function updatedLogo()
    {
        $this->validate([
            'logo' => 'image|max:1024', // 1MB Max
        ]);

        $filePath = $this->logo->getRealPath();
        $mime = $this->logo->getMimeType();

        // Ensure GD functions exist
        if (!function_exists('imagecreatefromjpeg')) {
            // Fallback: just encode the raw file if GD is missing (though user asked for JPG)
            $this->logo_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($filePath));
            return;
        }

        try {
            if ($mime == 'image/png') {
                $image = imagecreatefrompng($filePath);
            } elseif ($mime == 'image/jpeg' || $mime == 'image/jpg') {
                $image = imagecreatefromjpeg($filePath);
            } elseif ($mime == 'image/gif') {
                $image = imagecreatefromgif($filePath);
            } elseif ($mime == 'image/webp') {
                $image = imagecreatefromwebp($filePath);
            } else {
                $this->logo_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($filePath));
                return;
            }

            ob_start();
            imagejpeg($image, null, 85); // 85% quality JPG
            $data = ob_get_clean();
            imagedestroy($image);

            $this->logo_base64 = 'data:image/jpeg;base64,' . base64_encode($data);
        } catch (\Exception $e) {
            // Error handling fallback
            $this->logo_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($filePath));
        }
    }

    public function saveProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
        ]);

        $profile = CompanyProfile::first() ?? new CompanyProfile();
        
        $profile->fill([
            'logo' => $this->logo_base64,
            'name' => $this->name,
            'trn' => $this->trn,
            'registration_number' => $this->registration_number,
            'currency' => $this->currency,
            'industry' => $this->industry,
            'established_date' => $this->established_date,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'address_line1' => $this->address_line1,
            'address_line2' => $this->address_line2,
            'city' => $this->city,
            'po_box' => $this->po_box,
            'language' => $this->language,
            'description' => $this->description,
        ]);

        $profile->save();

        $this->dispatch('swal', [
            'title' => 'Success',
            'text' => 'Company profile updated successfully!',
            'icon' => 'success'
        ]);
        
        // Refresh the page to update all global instances
        return redirect()->route('admin.company-profile');
    }

    public function resetProfile()
    {
        $this->mount(); // Reload from DB
    }

    public function render()
    {
        return view('livewire.admin.company-profile-manager')->layout('components.layouts.app');
    }
}
