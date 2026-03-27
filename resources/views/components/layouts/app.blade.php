<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Eminent Documents Clearing') }}</title>

    <!-- Font Awesome 6 (free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Chart.js 3 -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <!-- Tailwind CSS (CDN fallback for development) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f5fe;
            color: #1e2f4a;
            display: flex;
            height: 100vh;
            overflow: hidden;
            position: relative;
        }

        #particle-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            opacity: 0.35;
        }

        .app-container {
            display: flex;
            width: 100%;
            height: 100%;
            position: relative;
            z-index: 10;
            backdrop-filter: blur(2px);
        }

        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(18px) saturate(180%);
            -webkit-backdrop-filter: blur(18px) saturate(180%);
            border-right: 1px solid rgba(0, 30, 60, 0.1);
            color: #1e3b5c;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 25px -8px rgba(0, 0, 0, 0.05);
            z-index: 20;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .sidebar-header h2 {
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: -0.5px;
            background: linear-gradient(145deg, #113355, #2f5b8a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 4px;
        }

        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.6;
            color: #2f4468;
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 18px;
            border-radius: 16px;
            color: #1f3a60;
            transition: 0.2s ease;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.95rem;
            margin-bottom: 4px;
            backdrop-filter: blur(5px);
            border: 1px solid transparent;
            text-decoration: none;
        }

        .menu-item i {
            width: 22px;
            font-size: 1.2rem;
            color: #3f6190;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(0, 50, 100, 0.15);
            color: #0b233c;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.95);
            border-left: 4px solid #2f6ed4;
            box-shadow: 0 5px 15px rgba(0,60,130,0.1);
        }

        .menu-item .arrow {
            margin-left: auto;
            transition: transform 0.3s;
            font-size: 0.8rem;
        }

        .menu-item .arrow.rotated {
            transform: rotate(90deg);
        }

        .submenu-container {
            overflow: hidden;
            transition: max-height 0.3s ease;
            max-height: 0;
        }

        .submenu-container.open {
            max-height: 400px;
        }

        .submenu {
            margin-left: 32px;
            padding-left: 12px;
            border-left: 1px dashed rgba(0,0,0,0.15);
        }

        .submenu .menu-item {
            padding: 8px 16px;
            font-size: 0.88rem;
        }

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: transparent;
        }

        .top-bar {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            margin: 18px 28px 8px 28px;
            border-radius: 60px;
            padding: 10px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px -12px rgba(0,0,0,0.1);
        }

        .search-wrapper {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.8);
            border-radius: 40px;
            padding: 6px 16px;
            border: 1px solid rgba(0,0,0,0.06);
            width: 300px;
        }

        .search-wrapper i {
            color: #6a7f9f;
            font-size: 1rem;
            margin-right: 10px;
        }

        .search-wrapper input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.95rem;
            width: 100%;
            color: #1e3b5c;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(255,255,255,0.6);
            padding: 6px 20px 6px 12px;
            border-radius: 40px;
            border: 1px solid rgba(255,255,255,0.8);
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .user-info span {
            font-weight: 600;
            color: #1d3b5c;
        }

        .logout-btn {
            background: rgba(255,255,255,0.5);
            border: 1px solid rgba(0,0,0,0.1);
            padding: 8px 24px;
            border-radius: 40px;
            color: #1f3a60;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: white;
            border-color: #80b0ff;
        }

        .dashboard-grid {
            padding: 12px 28px 28px;
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
        }

        .chart-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px) saturate(200%);
            -webkit-backdrop-filter: blur(20px) saturate(200%);
            border-radius: 36px;
            padding: 24px 26px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 20px 40px -20px rgba(0, 30, 60, 0.15);
            transition: 0.2s;
        }

        .chart-card:hover {
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 30px 55px -18px #3f6ab0;
        }

        .half-width { flex: 1 1 calc(50% - 12px); min-width: 320px; }
        .three-quarter { flex: 3 1 calc(75% - 12px); min-width: 350px; }
        .one-quarter { flex: 1 1 calc(25% - 12px); min-width: 220px; }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-header h3 {
            font-weight: 600;
            font-size: 1.3rem;
            color: #1f3a60;
        }

        .badge {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(8px);
            padding: 5px 16px;
            border-radius: 40px;
            font-size: 0.8rem;
            border: 1px solid rgba(0,0,0,0.05);
            color: #2b4d7a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
            color: #1e3b58;
        }

        th {
            text-align: left;
            padding: 14px 8px 8px 8px;
            color: #4e6580;
            font-weight: 600;
            font-size: 0.8rem;
            border-bottom: 1px solid rgba(0,0,0,0.08);
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid rgba(0,0,0,0.04);
        }

        .status-badge {
            background: rgba(250, 250, 250, 0.8);
            backdrop-filter: blur(4px);
            color: #2f4f77;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .status-badge.in-progress { background: #e5f0ff; color: #1f5090; }
        .status-badge.pending { background: #fff1dd; color: #a55500; }
        .balance-high { font-weight: 700; color: #194a7a; }

        canvas {
            max-height: 250px !important;
            height: 240px !important;
            width: 100% !important;
        }

        .main::-webkit-scrollbar { width: 6px; }
        .main::-webkit-scrollbar-track { background: transparent; }
        .main::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 20px; }
    </style>
    @livewireStyles
    <style>
        /* Global Loading Bar */
        .global-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #2f6ed4, #80b0ff, #2f6ed4);
            background-size: 200% 100%;
            z-index: 9999;
            animation: loading-bar 1.5s infinite linear;
        }
        @keyframes loading-bar {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Page Transition Loader */
        .page-loader {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px) saturate(180%);
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 20px;
        }
        .page-loader.visible {
            display: flex;
        }
        .rotating-ring {
            width: 80px;
            height: 80px;
            border: 4px solid rgba(47, 110, 212, 0.1);
            border-top: 4px solid #2f6ed4;
            border-radius: 50%;
            animation: ring-spin 1s infinite cubic-bezier(0.5, 0, 0.5, 1);
            box-shadow: 0 0 20px rgba(47, 110, 212, 0.15);
        }
        @keyframes ring-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .loader-text {
            color: #1f3a60;
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            animation: pulse 2s infinite ease-in-out;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }
    </style>
</head>
<body>
    <!-- Full Screen Page Loader -->
    <div id="page-transition-loader" class="page-loader">
        <div class="rotating-ring"></div>
        <div class="loader-text">Loading Page...</div>
    </div>

    <!-- Global Loading Indicator -->
    <div wire:loading.delay.shortest class="global-loader"></div>

    <!-- Particle Canvas background -->
    <canvas id="particle-canvas"></canvas>

    <div class="app-container">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-header flex items-center gap-3">
                @if($company && $company->logo)
                    <img src="{{ $company->logo }}" class="w-10 h-10 rounded-lg object-contain">
                @endif
                <div>
                    <h2 class="font-bold text-xl leading-none">
                        {{ $company->name ?? 'Eminent' }}
                    </h2>
                    <p class="text-xs opacity-60 mt-1">{{ $company->city ?? 'Business Solutions' }}</p>
                </div>
            </div>
            <div class="sidebar-menu">
                <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                
                @canany(['view-Tasks', 'view_own-Tasks'])
                <a href="{{ route('tasks') }}" class="menu-item {{ request()->routeIs('tasks') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i> Tasks
                </a>
                @endcanany
                
                @canany(['view-Customers', 'view_own-Customers'])
                <a href="{{ route('customers') }}" class="menu-item {{ request()->routeIs('customers') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Customers
                </a>
                @endcanany
                
                @canany(['view-Transactions', 'view_own-Transactions', 'view-Invoices', 'view_own-Invoices', 'view-Payments', 'view_own-Payments'])
                <div class="menu-item has-submenu {{ (request()->is('transactions*') || request()->is('invoices*') || request()->is('payments*')) ? 'active' : '' }}" data-target="sub-sales">
                    <i class="fas fa-chart-line"></i> Sales
                    <i class="fas fa-chevron-right arrow {{ (request()->is('transactions*') || request()->is('invoices*') || request()->is('payments*')) ? 'rotated' : '' }}"></i>
                </div>
                <div class="submenu-container {{ (request()->is('transactions*') || request()->is('invoices*') || request()->is('payments*')) ? 'open' : '' }}" id="sub-sales">
                    <div class="submenu">
                        @canany(['view-Transactions', 'view_own-Transactions'])
                        <a href="{{ route('transactions') }}" class="menu-item {{ request()->routeIs('transactions') ? 'active' : '' }}">
                            <i class="fas fa-credit-card"></i> Transactions
                        </a>
                        @endcanany
                        @canany(['view-Invoices', 'view_own-Invoices'])
                        <a href="{{ route('invoices') }}" class="menu-item {{ request()->routeIs('invoices') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice"></i> Invoice
                        </a>
                        @endcanany
                        @canany(['view-Payments', 'view_own-Payments'])
                        <a href="{{ route('payments') }}" class="menu-item {{ request()->routeIs('payments') ? 'active' : '' }}">
                            <i class="fas fa-money-bill-wave"></i> Payments
                        </a>
                        @endcanany
                    </div>
                </div>
                @endcanany

                @canany(['view-Services', 'view_own-Services'])
                <a href="{{ route('services') }}" class="menu-item {{ request()->routeIs('services') ? 'active' : '' }}">
                    <i class="fas fa-cogs"></i> Services
                </a>
                @endcanany

                @canany(['view-Accounting', 'view_own-Accounting', 'view-Expenses', 'view_own-Expenses'])
                <div class="menu-item has-submenu {{ (request()->is('expenses*') || request()->is('accounting*')) ? 'active' : '' }}" data-target="sub-accounting">
                    <i class="fas fa-book"></i> Accounting
                    <i class="fas fa-chevron-right arrow {{ (request()->is('expenses*') || request()->is('accounting*')) ? 'rotated' : '' }}"></i>
                </div>
                <div class="submenu-container {{ (request()->is('expenses*') || request()->is('accounting*')) ? 'open' : '' }}" id="sub-accounting">
                    <div class="submenu">
                        @canany(['view-Accounting', 'view_own-Accounting'])
                        <a href="{{ route('accounting.transactions') }}" class="menu-item {{ request()->routeIs('accounting.transactions') ? 'active' : '' }}">
                            <i class="fas fa-exchange-alt"></i> Transaction
                        </a>
                        @endcanany
                        @canany(['view-Expenses', 'view_own-Expenses'])
                        <a href="{{ route('expenses') }}" class="menu-item {{ request()->routeIs('expenses') ? 'active' : '' }}">
                            <i class="fas fa-wallet"></i> Expense
                        </a>
                        @endcanany
                        @canany(['view-Accounting', 'view_own-Accounting'])
                        <a href="{{ route('accounting.balances') }}" class="menu-item {{ request()->routeIs('accounting.balances') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i> Account Balance
                        </a>
                        <div class="menu-item"><i class="fas fa-calculator"></i> Taxes</div>
                        <a href="{{ route('accounting.reports') }}" class="menu-item {{ request()->routeIs('accounting.reports') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie"></i> Financial Reports
                        </a>
                        @endcanany
                    </div>
                </div>
                @endcanany

                @canany(['view-Employees', 'view_own-Employees'])
                <div class="menu-item has-submenu {{ request()->is('hr*') ? 'active' : '' }}" data-target="sub-hr">
                    <i class="fas fa-users-gear"></i> HR Management
                    <i class="fas fa-chevron-right arrow {{ request()->is('hr*') ? 'rotated' : '' }}"></i>
                </div>
                <div class="submenu-container {{ request()->is('hr*') ? 'open' : '' }}" id="sub-hr">
                    <div class="submenu">
                        <a href="{{ route('admin.employees') }}" class="menu-item {{ request()->routeIs('admin.employees') ? 'active' : '' }}">
                            <i class="fas fa-id-card"></i> Employees
                        </a>
                        <div class="menu-item"><i class="fas fa-calendar-check"></i> Attendance</div>
                        <div class="menu-item"><i class="fas fa-umbrella-beach"></i> Leave</div>
                        <div class="menu-item"><i class="fas fa-coins"></i> Payroll</div>
                    </div>
                </div>
                @endcanany

                @canany(['view-Documents', 'view_own-Documents'])
                <a href="{{ route('admin.documents') }}" class="menu-item {{ request()->routeIs('admin.documents') ? 'active' : '' }}">
                    <i class="fas fa-folder-open"></i> Documents
                </a>
                @endcanany

                @canany(['view-Administration', 'view_own-Administration'])
                <div class="menu-item has-submenu {{ request()->is('admin*') ? 'active' : '' }}" data-target="sub-admin">
                    <i class="fas fa-shield"></i> Administration
                    <i class="fas fa-chevron-right arrow {{ request()->is('admin*') ? 'rotated' : '' }}"></i>
                </div>
                <div class="submenu-container {{ request()->is('admin*') ? 'open' : '' }}" id="sub-admin">
                    <div class="submenu">
                        <a href="{{ route('admin.roles') }}" class="menu-item {{ request()->routeIs('admin.roles') ? 'active' : '' }}">
                            <i class="fas fa-user-lock"></i> Users & Roles
                        </a>
                        <a href="{{ route('admin.company-profile') }}" class="menu-item {{ request()->routeIs('admin.company-profile') ? 'active' : '' }}">
                            <i class="fas fa-building"></i> Company Profile
                        </a>
                        <div class="menu-item"><i class="fas fa-sliders"></i> System</div>
                    </div>
                </div>
                @endcanany
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main">
            <div class="top-bar">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search transactions, customers...">
                </div>

                <div class="user-profile">
                    <div class="user-info">
                        @if(Auth::user()->employee && Auth::user()->employee->photo)
                            <img src="{{ Auth::user()->employee->photo }}" alt="user">
                        @else
                            <img src="https://i.pravatar.cc/120?u={{ Auth::id() }}" alt="user">
                        @endif
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="dashboard-grid">
                {{ $slot }}
            </div>
        </div>
        </div>
    </div>

    @livewire('admin.create-customer')

    @livewireScripts

    <script>
        (function() {
            // Particle Background
            const canvas = document.getElementById('particle-canvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const PARTICLE_COUNT = 70;
            const CONNECT_DISTANCE = 140;
            let mouseX = -1000, mouseY = -1000;

            function initParticles() {
                particles = [];
                for (let i = 0; i < PARTICLE_COUNT; i++) {
                    particles.push({
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.5) * 0.3,
                        vy: (Math.random() - 0.5) * 0.3,
                        size: Math.random() * 2.5 + 1.5,
                    });
                }
            }

            function resizeCanvas() {
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = width;
                canvas.height = height;
                initParticles();
            }

            function drawParticles() {
                ctx.clearRect(0, 0, width, height);
                for (let p of particles) {
                    p.x += p.vx;
                    p.y += p.vy;
                    if (p.x < 0) p.x = width;
                    if (p.x > width) p.x = 0;
                    if (p.y < 0) p.y = height;
                    if (p.y > height) p.y = 0;

                    const dx = p.x - mouseX;
                    const dy = p.y - mouseY;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 100) {
                        const force = (100 - dist) / 100;
                        p.x += (dx / dist || 0) * force * 0.8;
                        p.y += (dy / dist || 0) * force * 0.8;
                    }
                }

                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const distance = Math.sqrt(dx * dx + dy * dy);
                        if (distance < CONNECT_DISTANCE) {
                            const opacity = 0.2 * (1 - distance / CONNECT_DISTANCE);
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.strokeStyle = `rgba(70, 120, 200, ${opacity})`;
                            ctx.stroke();
                        }
                    }
                }

                for (let p of particles) {
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size * 0.7, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(60, 100, 170, 0.5)';
                    ctx.fill();
                }
                requestAnimationFrame(drawParticles);
            }

            window.addEventListener('resize', resizeCanvas);
            window.addEventListener('mousemove', (e) => { mouseX = e.clientX; mouseY = e.clientY; });
            resizeCanvas();
            drawParticles();

            // Submenus and Page Loader
            const pageLoader = document.getElementById('page-transition-loader');
            
            document.querySelectorAll('.menu-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    // If it's a submenu toggle, don't show page loader
                    if (this.classList.contains('has-submenu')) {
                        const submenu = document.getElementById(this.dataset.target);
                        submenu.classList.toggle('open');
                        this.querySelector('.arrow').classList.toggle('rotated');
                        return;
                    }

                    // For actual navigation links, show the premium loader
                    if (this.getAttribute('href') && this.getAttribute('href') !== '#') {
                        pageLoader.classList.add('visible');
                    }
                });
            });
            // Global Livewire Notification Listener
            window.addEventListener('notify', e => {
                const data = Array.isArray(e.detail) ? e.detail[0] : e.detail;
                Swal.fire({
                    title: data.type === 'error' ? 'Oops...' : 'Success!',
                    text: data.message,
                    icon: data.type || 'success',
                    customClass: {
                        popup: 'rounded-3xl',
                        confirmButton: 'rounded-full px-8 py-3 font-bold bg-blue-600 border-0'
                    },
                    buttonsStyling: true
                });
            });

            window.addEventListener('swal', e => {
                const data = Array.isArray(e.detail) ? e.detail[0] : e.detail;
                Swal.fire({
                    title: data.title || 'Success',
                    text: data.text || '',
                    icon: data.icon || 'success',
                    timer: 2500,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'premium-swal-popup'
                    }
                });
            });
        })();
    </script>
</body>

</html>
