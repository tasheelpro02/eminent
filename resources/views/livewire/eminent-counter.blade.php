<div class="p-6 bg-white rounded-lg shadow-md max-w-sm mx-auto">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Counter Component</h2>
    <div class="flex items-center space-x-4">
        <span class="text-4xl font-bold text-blue-600">{{ $count }}</span>
        <button wire:click="increment" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Increment
        </button>
    </div>
    <p class="mt-4 text-sm text-gray-500 italic">This is a Livewire component working with Tailwind CSS.</p>
</div>
