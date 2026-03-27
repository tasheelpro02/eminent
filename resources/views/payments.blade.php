<x-layouts.app>
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 style="font-size: 2rem; font-weight: 700; color: #1f3a60;">Payments</h1>
            <p style="color: #5b7290; margin-top: 4px;">Accounting · Payment History</p>
        </div>
    </div>

    @livewire('admin.payment-list')

    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding: 0 4px;
        }
    </style>
</x-layouts.app>
