<x-layouts.app>
    <x-slot:title>Customers | {{ config('app.name') }}</x-slot:title>

    <div class="list-container">
        <div class="list-header">
            <h1>Customer List</h1>
            @can('create-Customers')
            <button class="new-customer-btn" onclick="Livewire.dispatch('openCreateCustomerModal')">
                <i class="fas fa-user-plus"></i> New Customer
            </button>
            @endcan
        </div>

        @livewire('admin.customer-list')

    </div>

    <!-- Custom Styles for Customers Page -->
    <style>
        .list-container { padding: 8px 0; }
        .list-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .list-header h1 { font-size: 2rem; font-weight: 600; color: #1f3a60; }
        
        .new-customer-btn { 
            background: white; border: 1px solid #2f6ed4; color: #2f6ed4; 
            padding: 12px 28px; border-radius: 40px; font-weight: 600; font-size: 0.95rem; 
            cursor: pointer; box-shadow: 0 6px 14px rgba(0,40,80,0.08); 
            transition: 0.2s; display: flex; align-items: center; gap: 10px; 
        }
        .new-customer-btn:hover { background: #eef5ff; transform: scale(1.02); }

        .search-total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; gap: 20px; flex-wrap: wrap; }
        
        .search-wrapper-large { 
            flex: 2; min-width: 280px; background: rgba(255,255,255,0.8); 
            backdrop-filter: blur(8px); border-radius: 60px; padding: 10px 22px; 
            display: flex; align-items: center; border: 1px solid rgba(0,0,0,0.06); 
            box-shadow: 0 8px 18px -12px rgba(0,0,0,0.1); 
        }
        .search-wrapper-large i { color: #6a7f9f; font-size: 1.2rem; margin-right: 14px; }
        .search-wrapper-large input { border: none; background: transparent; outline: none; width: 100%; font-size: 1rem; color: #1e3b5c; }

        .total-card { 
            background: white; border-radius: 40px; padding: 12px 36px; 
            box-shadow: 0 12px 28px -15px rgba(0,40,80,0.2); border: 1px solid rgba(255,255,255,0.9); 
            display: flex; align-items: center; gap: 18px; 
        }
        .total-card i { font-size: 2.2rem; color: #2f6ed4; background: #e3f0ff; padding: 12px; border-radius: 50%; }
        .total-info h4 { font-size: 0.9rem; font-weight: 500; color: #5a6f8c; margin: 0; }
        .total-info .count { font-size: 2rem; font-weight: 700; color: #1f3a60; line-height: 1.2; }

        .table-card { 
            background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(16px); 
            border-radius: 48px; padding: 24px 28px; border: 1px solid rgba(255,255,255,0.8); 
            box-shadow: 0 20px 40px -20px rgba(0,30,60,0.2); overflow-x: auto; 
        }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 16px; color: #5a7395; font-weight: 600; font-size: 0.9rem; border-bottom: 1px solid rgba(0,0,0,0.05); }
        td { padding: 18px 16px; border-bottom: 1px solid rgba(0,0,0,0.03); color: #1e3b5c; }
        
        .action-btn { 
            background: none; border: 1px solid #c5d5e8; padding: 8px 16px; 
            border-radius: 30px; font-size: 0.85rem; margin: 0 4px; 
            cursor: pointer; transition: 0.2s; color: #2c4b74; font-weight: 500;
        }
        .action-btn:hover { background: white; border-color: #2f6ed4; color: #2f6ed4; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        
        .category-badge { background: #e3f0ff; color: #2f6ed4; padding: 4px 14px; border-radius: 40px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .no-results { text-align: center; padding: 60px; color: #8a9bb8; font-style: italic; }
    </style>
</x-layouts.app>
