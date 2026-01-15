<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sleepy Panda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1a1a1a;
            color: #fff;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #1e1e3f;
            padding: 30px 20px;
            z-index: 1000;
            border-right: 1px solid #2d2d5f;
            transition: transform 0.3s;
        }

        .sidebar.mobile-hidden {
            transform: translateX(-100%);
        }

        .sidebar-title {
            color: #fff;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #2d2d5f;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: #a0a0c0;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 15px;
        }

        .sidebar-menu a:hover {
            background: #2d2d5f;
            color: #fff;
        }

        .sidebar-menu a.active {
            background: #2d2d5f;
            color: #fff;
            border-left: 3px solid #26b5a5;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            transition: margin-left 0.3s;
        }

        .main-content.full-width {
            margin-left: 0;
        }

        /* Top Navigation */
        .top-nav {
            background: #1e2942;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #2d4a6f;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            padding: 5px 10px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 40px;
            height: 40px;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 600;
            color: #fff;
        }

        .search-box {
            position: relative;
            margin-left: 20px;
        }

        .search-box input {
            background: #2d4a6f;
            border: none;
            padding: 10px 15px 10px 40px;
            border-radius: 8px;
            color: #fff;
            width: 300px;
        }

        .search-box input::placeholder {
            color: #7a8ea0;
        }

        .search-box input:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(38, 181, 165, 0.3);
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7a8ea0;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            position: relative;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #cbd5e0;
        }

        .user-name {
            color: #fff;
            font-size: 14px;
        }

        .user-dropdown {
            position: absolute;
            top: 60px;
            right: 0;
            background: #1e2942;
            border: 1px solid #2d4a6f;
            border-radius: 8px;
            padding: 10px 0;
            min-width: 200px;
            display: none;
            z-index: 1000;
        }

        .user-dropdown.show {
            display: block;
        }

        .user-dropdown a {
            display: block;
            padding: 10px 20px;
            color: #a0aec0;
            text-decoration: none;
            transition: all 0.3s;
        }

        .user-dropdown a:hover {
            background: #2d4a6f;
            color: #fff;
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 30px 40px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .search-box {
                display: none;
            }

            .dashboard-content {
                padding: 20px;
            }

            .top-nav {
                padding: 15px 20px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-title">Admin Site</div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('jurnal') }}" class="{{ request()->routeIs('jurnal') ? 'active' : '' }}">Jurnal</a></li>
            <li><a href="{{ route('report') }}" class="{{ request()->routeIs('report') ? 'active' : '' }}">Report</a></li>
            <li><a href="{{ route('database-user') }}" class="{{ request()->routeIs('database-user') ? 'active' : '' }}">Database User</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Top Navigation -->
        <nav class="top-nav">
            <div class="nav-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="logo">
                    <img src="{{ asset('images/sleepy-panda-logo.png') }}" alt="Sleepy Panda">
                    <span class="logo-text">Sleepy Panda</span>
                </div>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search">
                </div>
            </div>
            <div class="user-profile" id="userProfile">
                <div class="user-avatar"></div>
                <span class="user-name">Halo, {{ Auth::user()->name ?? 'Anthony' }}</span>
                <div class="user-dropdown" id="userDropdown">
                    <a href="#"><i class="fas fa-user"></i> Profile</a>
                    <a href="#"><i class="fas fa-cog"></i> Settings</a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebar.classList.toggle('mobile-hidden');
        });

        // User dropdown
        const userProfile = document.getElementById('userProfile');
        const userDropdown = document.getElementById('userDropdown');

        userProfile.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            if (!userProfile.contains(e.target)) {
                userDropdown.classList.remove('show');
            }
        });

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    sidebar.classList.add('mobile-hidden');
                    sidebar.classList.remove('show');
                }
            }
        });
    </script>
    @yield('scripts')
</body>
</html>