<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DocumentManager extends Component
{
    use WithFileUploads;

    public $name = '';
    public $details = '';
    public $file;
    public $search = '';

    protected $rules = [
        'name' => 'required|min:3',
        'file' => 'required|image|max:5120', // 5MB max
    ];

    public function saveDocument()
    {
        $this->validate();

        try {
            $base64 = base64_encode(file_get_contents($this->file->getRealPath()));
            $mime = $this->file->getMimeType();
            $dataUrl = 'data:' . $mime . ';base64,' . $base64;

            Document::create([
                'name' => $this->name,
                'details' => $this->details,
                'file_base64' => $dataUrl,
                'file_name' => $this->file->getClientOriginalName(),
                'file_type' => $mime,
                'user_id' => Auth::id(),
            ]);

            $this->reset(['name', 'details', 'file']);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Document uploaded successfully!']);
        } catch (\Exception $e) {
            Log::error('Document upload failed', ['error' => $e->getMessage()]);
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Failed to upload document.']);
        }
    }

    public function deleteDocument($id)
    {
        $document = Document::findOrFail($id);
        
        // Optional: Check ownership or permissions
        // if ($document->user_id !== Auth::id() && !Auth::user()->hasRole('Admin')) { abort(403); }

        $document->delete();
        $this->dispatch('notify', ['type' => 'info', 'message' => 'Document deleted.']);
    }

    public function render()
    {
        $documents = Document::query()
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('details', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->get();

        return view('livewire.admin.document-manager', [
            'documents' => $documents
        ])->layout('components.layouts.app');
    }
}
