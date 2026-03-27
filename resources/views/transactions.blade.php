<x-layouts.app>
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 style="font-size: 2rem; font-weight: 700; color: #1f3a60;">Transactions</h1>
            <p style="color: #5b7290; margin-top: 4px;">Sales · Transaction History</p>
        </div>
    </div>

    @livewire('admin.transaction-list')

    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding: 0 4px;
        }
        .new-transaction-btn {
            background: white;
            border: 1px solid #2f6ed4;
            color: #2f6ed4;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(0,40,80,0.08);
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .new-transaction-btn:hover {
            background: #eef5ff;
            transform: scale(1.02);
        }
    </style>
</x-layouts.app>
