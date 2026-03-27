<x-layouts.app>
    <x-slot:title>Tasks | {{ config('app.name') }}</x-slot:title>

    <div class="tasks-container">
        @livewire('admin.task-list')
    </div>

    @livewire('admin.manage-task')

    <!-- Custom Styles for Tasks Page -->
    <style>
        .tasks-container { padding: 8px 0; }
        .tasks-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .create-btn { background: white; border: 1px solid #cddff5; padding: 12px 28px; border-radius: 40px; font-size: 1rem; font-weight: 600; color: #1f3a60; box-shadow: 0 6px 14px rgba(0,40,80,0.08); cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 10px; }
        .create-btn:hover { background: #eef5ff; border-color: #2f6ed4; box-shadow: 0 12px 24px -12px #1e4e8f; }
        .pending-card { background: white; border-radius: 28px; padding: 14px 30px; box-shadow: 0 10px 25px -12px rgba(0,0,0,0.1); border: 1px solid rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px; }
        .pending-card i { font-size: 2.2rem; color: #f39c12; background: #fef5e7; padding: 12px; border-radius: 50%; }
        .pending-info h4 { font-size: 0.9rem; font-weight: 500; color: #5a6f8c; margin: 0; }
        .pending-info .count { font-size: 2rem; font-weight: 700; color: #c26f1e; line-height: 1.2; }
        
        .task-table-wrapper { background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(12px); border-radius: 36px; padding: 20px 22px; border: 1px solid rgba(255,255,255,0.8); box-shadow: 0 15px 35px -15px rgba(0,30,60,0.1); overflow-x: auto; }
        
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th { text-align: left; padding: 16px 12px; color: #4e6580; font-weight: 600; font-size: 0.85rem; border-bottom: 1px solid rgba(0,0,0,0.08); }
        td { padding: 14px 12px; border-bottom: 1px solid rgba(0,0,0,0.04); color: #1e3b5c; }
        
        .status-badge { background: #e3f0ff; color: #1f5090; padding: 5px 14px; border-radius: 40px; font-size: 0.8rem; font-weight: 500; display: inline-block; }
        .status-badge.processing { background: #fff1dd; color: #b65800; }
        .status-badge.pending { background: #fee7d4; color: #b65800; }
        .status-badge.cancelled { background: #f1dfe3; color: #a13d4f; }
        .status-badge.completed { background: #dff0df; color: #1f7840; }
        .status-badge.not-started { background: #eaeef5; color: #4f658d; }
        
        .action-btn { background: none; border: 1px solid #c5d5e8; padding: 8px 16px; border-radius: 30px; font-size: 0.8rem; margin: 0 4px; cursor: pointer; transition: 0.2s; color: #2c4b74; font-weight: 500; }
        .action-btn:hover { background: white; border-color: #2f6ed4; color: #2f6ed4; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    </style>
</x-layouts.app>
