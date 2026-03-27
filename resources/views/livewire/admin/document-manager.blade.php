<div>
<style>
    .doc-container {
      padding: 8px 2px 28px;
    }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
      flex-wrap: wrap;
      gap: 15px;
    }
    .page-header h1 {
      font-size: 2rem;
      font-weight: 600;
      color: #1f3a60;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    /* Upload card */
    .upload-card {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(16px);
      border-radius: 48px;
      padding: 28px 32px;
      border: 1px solid rgba(255,255,255,0.8);
      box-shadow: 0 20px 40px -20px rgba(0,30,60,0.2);
      margin-bottom: 30px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }
    .input-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .input-group label {
      font-weight: 600;
      font-size: 0.85rem;
      color: #1f4870;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .input-group label i {
      width: 20px;
      color: #2f6ed4;
    }
    input, textarea {
      background: white;
      border: 1px solid #dee4ed;
      border-radius: 28px;
      padding: 12px 18px;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      color: #111e2e;
      transition: all 0.2s;
      outline: none;
    }
    input:focus, textarea:focus {
      border-color: #2f6ed4;
      box-shadow: 0 0 0 3px rgba(47,110,212,0.15);
    }
    textarea {
      resize: vertical;
      min-height: 80px;
    }
    .file-zone {
      border: 2px dashed #2f6ed4;
      border-radius: 32px;
      padding: 20px;
      text-align: center;
      background: rgba(255,255,255,0.5);
      cursor: pointer;
      transition: 0.2s;
      position: relative;
    }
    .file-zone:hover {
      background: rgba(255,255,255,0.8);
      border-color: #1e6df2;
    }
    .file-zone i {
      font-size: 2rem;
      color: #2f6ed4;
      margin-bottom: 8px;
    }
    .file-zone p {
      font-size: 0.8rem;
      color: #4b6f8f;
    }
    .btn-primary {
      background: #1e6df2;
      border: none;
      color: white;
      font-weight: 600;
      padding: 12px 28px;
      border-radius: 40px;
      cursor: pointer;
      transition: 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }
    .btn-primary:hover {
      background: #0f58d4;
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(30,109,242,0.3);
    }
    .action-buttons {
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
      margin-top: 1rem;
    }

    /* Documents grid */
    .documents-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-top: 1rem;
    }
    .doc-card {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(16px);
      border-radius: 28px;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.8);
      transition: transform 0.2s, box-shadow 0.2s;
      position: relative;
    }
    .doc-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 30px -12px rgba(0,0,0,0.15);
    }
    .doc-thumb {
      width: 100%;
      height: 180px;
      background: #f0f4fa;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      cursor: pointer;
    }
    .doc-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .doc-info {
      padding: 1rem;
    }
    .doc-name {
      font-weight: 700;
      font-size: 1rem;
      color: #1f3a60;
      margin-bottom: 0.25rem;
      word-break: break-word;
    }
    .doc-details {
      font-size: 0.75rem;
      color: #4b6f8f;
      margin: 0.5rem 0;
      line-height: 1.4;
    }
    .doc-meta {
      font-size: 0.65rem;
      color: #8fabbd;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 0.5rem;
      border-top: 1px solid rgba(0,0,0,0.05);
      padding-top: 0.5rem;
    }
    .search-filter {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .search-box {
      background: white;
      border-radius: 40px;
      padding: 6px 16px;
      display: flex;
      align-items: center;
      gap: 8px;
      border: 1px solid #dee4ed;
    }
    .search-box i { color: #6a7f9f; }
    .search-box input {
      border: none;
      background: transparent;
      padding: 8px 0;
      width: 250px;
      outline: none;
    }

    /* Modal for Preview */
    .preview-modal {
        position: fixed;
        inset: 0;
        z-index: 2000;
        background: rgba(0,0,0,0.8);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }
    .preview-content {
        max-width: 90%;
        max-height: 90%;
        position: relative;
    }
    .preview-content img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 12px;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
    }
    .close-preview {
        position: absolute;
        top: -40px;
        right: -40px;
        color: white;
        font-size: 2rem;
        cursor: pointer;
        padding: 10px;
    }
</style>

<div class="doc-container" x-data="{ previewUrl: null }">
    <div class="page-header">
        <h1><i class="fas fa-folder-open text-blue-600"></i> Document Manager</h1>
    </div>

    <!-- Upload Card -->
    @can('create-Documents')
    <div class="upload-card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 700; color: #1e3b5e;">
            <i class="fas fa-upload mr-2 text-blue-500"></i> Upload New Document
        </h3>
        <form wire:submit.prevent="saveDocument">
            <div class="form-grid">
                <div class="input-group">
                    <label><i class="fas fa-tag"></i> Document Name *</label>
                    <input type="text" wire:model="name" placeholder="e.g., Company Contract, Invoice #123" required>
                    @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="input-group">
                    <label><i class="fas fa-align-left"></i> Details / Description</label>
                    <textarea wire:model="details" rows="2" placeholder="Additional notes, purpose, etc."></textarea>
                    @error('details') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="input-group md:col-span-2">
                    <label><i class="fas fa-image"></i> JPG/PNG File *</label>
                    <div class="file-zone" onclick="document.getElementById('docFile').click()">
                        <div wire:loading wire:target="file" class="absolute inset-0 bg-white/80 rounded-[32px] flex items-center justify-center z-10">
                            <i class="fas fa-spinner fa-spin text-2xl text-blue-500"></i>
                        </div>
                        
                        <i class="fas fa-cloud-upload-alt"></i>
                        @if($file)
                            <p class="text-blue-600 font-semibold">Selected: {{ $file->getClientOriginalName() }}</p>
                        @else
                            <p>Click to select or drag & drop JPG/PNG image</p>
                        @endif
                        <input type="file" id="docFile" wire:model="file" accept="image/jpeg,image/png" style="display: none;">
                    </div>
                    @error('file') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="action-buttons">
                <button type="submit" class="btn-primary" wire:loading.attr="disabled" wire:target="saveDocument">
                    <span wire:loading.remove wire:target="saveDocument"><i class="fas fa-save"></i> Upload Document</span>
                    <span wire:loading wire:target="saveDocument"><i class="fas fa-sync fa-spin"></i> Saving...</span>
                </button>
            </div>
        </form>
    </div>
    @endcan

    <!-- Document List with Search -->
    <div class="search-filter">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" wire:model.live="search" placeholder="Search by name or details...">
        </div>
        <span style="font-size: 0.85rem; color: #64748b; font-weight: 500;">
            {{ $documents->count() }} {{ \Illuminate\Support\Str::plural('document', $documents->count()) }} found
        </span>
    </div>

    <div class="documents-grid">
        @forelse($documents as $doc)
            <div class="doc-card" wire:key="doc-{{ $doc->id }}">
                <div class="doc-thumb" @click="previewUrl = '{{ $doc->file_base64 }}'">
                    <img src="{{ $doc->file_base64 }}" alt="{{ $doc->name }}">
                </div>
                <div class="doc-info">
                    <div class="doc-name">{{ $doc->name }}</div>
                    <div class="doc-details">{{ $doc->details ?: 'No description' }}</div>
                    <div class="doc-meta">
                        <span><i class="fas fa-calendar-alt mr-1"></i> {{ $doc->created_at->format('d M Y') }}</span>
                        <div class="flex gap-3">
                            <a href="{{ $doc->file_base64 }}" download="{{ $doc->file_name }}" class="text-blue-500 hover:text-blue-700 transition" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                            @can('delete-Documents')
                            <button class="text-red-500 hover:text-red-700 transition" wire:click="deleteDocument({{ $doc->id }})" 
                                    onclick="confirm('Are you sure you want to delete this document?') || event.stopImmediatePropagation()" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center text-gray-400 italic">
                <i class="fas fa-folder-open text-5xl mb-4 block opacity-20"></i>
                No documents found.
            </div>
        @endforelse
    </div>

    <!-- Full Page Preview Modal -->
    <template x-if="previewUrl">
        <div class="preview-modal" @click.self="previewUrl = null">
            <div class="preview-content">
                <button class="close-preview" @click="previewUrl = null">&times;</button>
                <img :src="previewUrl" alt="Preview">
            </div>
        </div>
    </template>
</div>
