<x-layouts.app>
    <x-slot:title>Services | {{ config('app.name') }}</x-slot:title>

    <div class="services-container">
        @livewire('admin.service-list')
    </div>

    @livewire('admin.manage-service')

    <!-- Custom Styles for Services Page -->
    <style>
        .services-container { padding: 8px 0; }
        
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .page-header h1 { font-size: 2rem; font-weight: 600; color: #1f3a60; }
        
        .new-service-btn { 
            background: white; border: 1px solid #2f6ed4; color: #2f6ed4; 
            padding: 12px 28px; border-radius: 40px; font-weight: 600; font-size: 0.95rem; 
            cursor: pointer; box-shadow: 0 6px 14px rgba(0,40,80,0.08); 
            transition: 0.2s; display: flex; align-items: center; gap: 10px; 
        }
        .new-service-btn:hover { background: #eef5ff; transform: scale(1.02); }

        .services-card { 
            background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(16px); 
            border-radius: 48px; padding: 28px 32px; border: 1px solid rgba(255,255,255,0.8); 
            box-shadow: 0 20px 40px -20px rgba(0,30,60,0.2); margin-bottom: 30px; 
        }

        .table-wrapper { 
            overflow-x: auto; border-radius: 28px; border: 1px solid #e2e8f0; 
            background: white; box-shadow: 0 6px 14px rgba(0,0,0,0.02); 
        }
    </style>
</x-layouts.app>
