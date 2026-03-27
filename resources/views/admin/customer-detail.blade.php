<x-layouts.app>
    <x-slot:title>{{ $customer->company_en }} | Customer Detail</x-slot:title>

    @livewire('admin.customer-detail', ['customer' => $customer])
</x-layouts.app>
