<form wire:submit.prevent="login">
    <div class="modal-sub">Access your Portal</div>

    <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" wire:model.defer="email" placeholder="Username" id="emailInput">
        @error('email') <span class="text-red-400 text-xs mt-1 ml-4">{{ $message }}</span> @enderror
    </div>
    <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" wire:model.defer="password" placeholder="Password" id="passwordInput">
        @error('password') <span class="text-red-400 text-xs mt-1 ml-4">{{ $message }}</span> @enderror
    </div>

    <div class="modal-actions">
        <button type="submit" class="modal-btn primary" id="loginSubmit">
            <i class="fas fa-arrow-right-to-bracket" wire:loading.remove></i> 
            <i class="fas fa-spinner fa-spin" wire:loading></i>
            Log in
        </button>
        <button type="button" class="modal-btn secondary" onclick="closeModal()">Cancel</button>
    </div>
    
    <div wire:loading class="text-center mt-2 text-sm text-blue-300">
        Authenticating...
    </div>

    <p style="text-align: center; margin-top: 1.5rem; opacity: 0.5; font-size: 0.9rem;">
        <i class="fas fa-shield"></i>Secure Login
    </p>
</form>
