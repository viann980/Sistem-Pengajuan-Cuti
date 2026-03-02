<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Leave') - PT Maju Bersama</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.css'>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #e0e7ff;
            --secondary: #f1f5f9;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --text: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --white: #ffffff;
            --sidebar-width: 260px;
            --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0; top: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        .sidebar-logo {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-logo .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .sidebar-logo .logo-text { font-size: 18px; font-weight: 800; letter-spacing: -0.5px; }
        .sidebar-logo .logo-sub { font-size: 11px; color: rgba(255,255,255,0.5); }

        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .nav-section { margin-bottom: 4px; }
        .nav-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.4); padding: 12px 12px 6px; }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
            position: relative;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.12);
            color: white;
        }
        .nav-item.active { background: linear-gradient(135deg, rgba(99,102,241,0.5), rgba(139,92,246,0.3)); }
        .nav-item i { width: 20px; text-align: center; font-size: 15px; }
        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            min-width: 20px;
            text-align: center;
        }

        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-user img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,0.2); }
        .sidebar-user .user-info .name { font-size: 13px; font-weight: 600; }
        .sidebar-user .user-info .role { font-size: 11px; color: rgba(255,255,255,0.5); }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        /* Topbar */
        .topbar {
            background: white;
            padding: 0 24px;
            height: 65px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: var(--shadow);
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-title h1 { font-size: 20px; font-weight: 700; color: var(--text); }
        .topbar-title p { font-size: 13px; color: var(--text-muted); }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .topbar-btn {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: var(--secondary);
            border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted);
            font-size: 15px;
            transition: all 0.2s;
            position: relative;
            text-decoration: none;
        }
        .topbar-btn:hover { background: var(--primary-light); color: var(--primary); }
        .notif-badge {
            position: absolute; top: 4px; right: 4px;
            width: 16px; height: 16px;
            background: var(--danger);
            border-radius: 50%;
            font-size: 10px; color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }
        .topbar-user { display: flex; align-items: center; gap: 10px; }
        .topbar-user img { width: 38px; height: 38px; border-radius: 10px; object-fit: cover; }
        .topbar-user .user-name { font-size: 14px; font-weight: 600; }
        .topbar-user .user-role { font-size: 11px; color: var(--text-muted); text-transform: capitalize; }

        /* Page Content */
        .page-content { padding: 24px; flex: 1; }

        /* Cards */
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 16px; font-weight: 700; }
        .card-body { padding: 24px; }

        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow);
            display: flex; align-items: center; gap: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .stat-icon.purple { background: #ede9fe; color: #7c3aed; }
        .stat-icon.green { background: #d1fae5; color: #059669; }
        .stat-icon.orange { background: #ffedd5; color: #ea580c; }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; }
        .stat-icon.red { background: #fee2e2; color: var(--danger); }
        .stat-value { font-size: 28px; font-weight: 800; line-height: 1; }
        .stat-label { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 4px; }

        /* Badges */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px; font-weight: 600;
        }
        .badge-yellow { background: #fef9c3; color: #a16207; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px; font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,0.4); }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #059669; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-warning { background: var(--warning); color: white; }
        .btn-secondary { background: var(--secondary); color: var(--text); }
        .btn-secondary:hover { background: #e2e8f0; }
        .btn-outline { background: transparent; border: 1.5px solid var(--border); color: var(--text-muted); }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

        /* Tables */
        .table { width: 100%; border-collapse: collapse; }
        .table th { padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); background: var(--bg); border-bottom: 1px solid var(--border); }
        .table td { padding: 14px 16px; font-size: 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        .table tr:hover td { background: #f8fafc; }
        .table tr:last-child td { border-bottom: none; }

        /* Forms */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: white;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: 12px; color: var(--danger); margin-top: 4px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* Alerts */
        .alert { padding: 14px 16px; border-radius: 10px; margin-bottom: 16px; display: flex; align-items: flex-start; gap: 10px; font-size: 14px; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef9c3; color: #a16207; }
        .alert-info { background: #dbeafe; color: #1d4ed8; }

        /* Avatar */
        .avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .avatar-sm { width: 28px; height: 28px; }
        .avatar-lg { width: 52px; height: 52px; }

        /* Timeline */
        .timeline { position: relative; padding-left: 28px; }
        .timeline::before { content: ''; position: absolute; left: 10px; top: 0; bottom: 0; width: 2px; background: var(--border); }
        .timeline-item { position: relative; margin-bottom: 24px; }
        .timeline-dot { position: absolute; left: -24px; top: 4px; width: 14px; height: 14px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 0 2px var(--primary); background: var(--primary); }
        .timeline-dot.success { background: var(--success); box-shadow: 0 0 0 2px var(--success); }
        .timeline-dot.danger { background: var(--danger); box-shadow: 0 0 0 2px var(--danger); }
        .timeline-dot.warning { background: var(--warning); box-shadow: 0 0 0 2px var(--warning); }
        .timeline-dot.gray { background: var(--border); box-shadow: 0 0 0 2px var(--border); }

        /* Progress bar */
        .progress { height: 8px; background: var(--border); border-radius: 4px; overflow: hidden; }
        .progress-bar { height: 100%; border-radius: 4px; transition: width 0.5s ease; }

        /* Dropdown */
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute; right: 0; top: calc(100% + 8px);
            background: white; border-radius: 12px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            min-width: 160px;
            z-index: 1000;
            display: none;
            overflow: hidden;
        }
        .dropdown-menu.show { display: block; }
        .dropdown-item { display: block; padding: 10px 16px; font-size: 14px; color: var(--text); text-decoration: none; transition: background 0.2s; }
        .dropdown-item:hover { background: var(--secondary); }
        .dropdown-divider { height: 1px; background: var(--border); margin: 4px 0; }

        /* Modal */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; pointer-events: none; transition: opacity 0.3s; }
        .modal-overlay.show { opacity: 1; pointer-events: all; }
        .modal { background: white; border-radius: 20px; width: 100%; max-width: 500px; margin: 20px; transform: translateY(20px) scale(0.95); transition: transform 0.3s; }
        .modal-overlay.show .modal { transform: translateY(0) scale(1); }
        .modal-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .modal-title { font-size: 16px; font-weight: 700; }
        .modal-body { padding: 24px; }
        .modal-footer { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; gap: 10px; justify-content: flex-end; }
        .modal-close { background: none; border: none; cursor: pointer; font-size: 18px; color: var(--text-muted); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .modal-close:hover { background: var(--secondary); }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .form-row { grid-template-columns: 1fr; }
        }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.3s ease; }

        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon"><i class="fas fa-calendar-check"></i></div>
            <div>
                <div class="logo-text">E-Leave</div>
                <div class="logo-sub">PT Maju Bersama</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-label">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('calendar') }}" class="nav-item {{ request()->routeIs('calendar') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i> Kalender Cuti
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-label">Cuti</div>
                <a href="{{ route('leave-requests.index') }}" class="nav-item {{ request()->routeIs('leave-requests.index') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> Riwayat Cuti
                </a>
                <a href="{{ route('leave-requests.create') }}" class="nav-item {{ request()->routeIs('leave-requests.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i> Ajukan Cuti
                </a>
                @if(auth()->user()->isManager() || auth()->user()->isHrd())
                <a href="{{ route('leave-requests.approvals') }}" class="nav-item {{ request()->routeIs('leave-requests.approvals') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-check"></i> Persetujuan
                    @php $pendingCount = \App\Models\LeaveRequest::when(auth()->user()->isHrd() || auth()->user()->isAdmin(), fn($q) => $q->whereIn('status', ['pending', 'approved_by_manager']), fn($q) => $q->whereIn('user_id', auth()->user()->subordinates()->pluck('id'))->where('status', 'pending'))->count(); @endphp
                    @if($pendingCount > 0)
                    <span class="nav-badge">{{ $pendingCount }}</span>
                    @endif
                </a>
                @endif
            </div>

            <div class="nav-section">
                <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                    <i class="fas fa-bell"></i> Notifikasi
                    @php $notifCount = auth()->user()->unreadNotificationsCount(); @endphp
                    @if($notifCount > 0)
                    <span class="nav-badge">{{ $notifCount }}</span>
                    @endif
                </a>
            </div>

            @if(auth()->user()->isHrd() || auth()->user()->isAdmin())
            <div class="nav-section">
                <div class="nav-label">Administrasi</div>
                <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Karyawan
                </a>
                <a href="{{ route('admin.leave-types') }}" class="nav-item {{ request()->routeIs('admin.leave-types*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> Jenis Cuti
                </a>
                <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i> Laporan
                </a>
            </div>
            @endif
        </nav>

        <div class="sidebar-user">
            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
            <div class="user-info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <header class="topbar">
            <div class="topbar-title">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <p>@yield('page-subtitle', date('l, d F Y'))</p>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('notifications.index') }}" class="topbar-btn">
                    <i class="fas fa-bell"></i>
                    @if(auth()->user()->unreadNotificationsCount() > 0)
                    <span class="notif-badge">{{ auth()->user()->unreadNotificationsCount() }}</span>
                    @endif
                </a>
                <div class="dropdown">
                    <div class="topbar-user" style="cursor:pointer" onclick="toggleDropdown('user-dropdown')">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                        <div>
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">{{ auth()->user()->role }}</div>
                        </div>
                    </div>
                    <div class="dropdown-menu" id="user-dropdown">
                        <a href="#" class="dropdown-item"><i class="fas fa-user" style="width:16px;margin-right:8px"></i>Profil</a>
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item" style="width:100%;border:none;background:none;cursor:pointer;text-align:left">
                                <i class="fas fa-sign-out-alt" style="width:16px;margin-right:8px;color:var(--danger)"></i><span style="color:var(--danger)">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="page-content fade-in">
            @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js'></script>
    <script>
        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('show');
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
            }
        });

        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(a => {
                a.style.transition = 'opacity 0.5s';
                a.style.opacity = '0';
                setTimeout(() => a.remove(), 500);
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>
