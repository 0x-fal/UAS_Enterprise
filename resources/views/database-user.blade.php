<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Database User</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* --- COPY DARI DASHBOARD SEBELUMNYA (CONSISTENCY) --- */
        :root {
            --bg-base: #151521;
            --bg-overlay: rgba(55, 59, 110, 0.2); 
            --card-bg: #272E49; 
            --sidebar-bg: #1a1a2e;
            --text-color: #ffffff;
            --text-muted: #8c90b5;
            --accent-pink: #eb4d77;
            --accent-blue: #3b5bdb;
            --sidebar-width: 260px;
            
            /* Warna Khusus Database User Page */
            --badge-active-bg: #5a67ba; /* Ungu Active */
            --badge-inactive-bg: #e65b65; /* Merah Inactive */
            --input-bg: #202030;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(0deg, rgba(55, 59, 110, 0.15), rgba(55, 59, 110, 0.15)), #151521;
            color: var(--text-color);
            overflow-x: hidden;
            margin: 0;
        }

        .main-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            position: relative;
        }

        /* --- SIDEBAR CONFIG --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            padding: 30px 20px;
            border-right: 1px solid rgba(255,255,255,0.05);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0;
            left: calc(var(--sidebar-width) * -1);
            height: 100vh;
            z-index: 1050;
            transition: left 0.3s cubic-bezier(0.77, 0, 0.175, 1);
            box-shadow: 5px 0 15px rgba(0,0,0,0.5);
        }

        .sidebar.active { left: 0; }

        .content {
            flex-grow: 1;
            padding: 30px 40px;
            width: 100%;
            margin-left: 0;
            transition: margin-left 0.3s cubic-bezier(0.77, 0, 0.175, 1);
        }

        /* Responsive Logic */
        @media (min-width: 992px) {
            .content.pushed {
                margin-left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
            }
            .overlay-backdrop { display: none !important; }
        }

        @media (max-width: 991.98px) {
            .content.pushed { margin-left: 0 !important; }
            .content { padding: 20px 15px; }
        }

        .overlay-backdrop {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.5); z-index: 1040; opacity: 0; visibility: hidden;
            transition: all 0.3s ease-in-out; backdrop-filter: blur(2px);
        }
        .overlay-backdrop.active { opacity: 1; visibility: visible; }

        /* --- UI COMPONENTS --- */
        .sidebar-title { font-size: 20px; font-weight: 600; margin-bottom: 40px; padding-left: 10px; }
        .nav-btn {
            display: block; width: 100%; padding: 12px 20px; margin-bottom: 15px;
            background: transparent; border: 1px solid rgba(255,255,255,0.2);
            color: var(--text-muted); border-radius: 12px; text-align: center;
            text-decoration: none; transition: 0.3s;
        }
        .nav-btn.active, .nav-btn:hover { color: white; border-color: white; background: rgba(255,255,255,0.05); }

        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .brand-logo { font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 15px; }
        .brand-logo img { height: 40px; width: auto; }
        
        .search-container { position: relative; }
        .search-bar {
            background: #202030; border: none; border-radius: 12px;
            padding: 10px 20px 10px 45px; color: white; width: 300px; outline: none;
        }
        .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .avatar { width: 45px; height: 45px; background-color: #e0e0e0; border-radius: 50%; }

        /* --- DATABASE USER SPECIFIC STYLES --- */
        .custom-card {
            background-color: var(--card-bg); border-radius: 16px;
            padding: 24px; height: 100%; box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            position: relative;
        }
        
        /* Stats Styles */
        .stat-label-sm { font-size: 12px; color: #a0a0b0; margin-bottom: 5px; }
        .stat-value-lg { font-size: 28px; font-weight: 600; color: white; display: flex; align-items: center; gap: 10px; }
        .stat-icon { font-size: 32px; font-weight: 200; opacity: 0.8; }

        /* Table Area Styles */
        .table-controls { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .table-search { width: 400px; } /* Lebih lebar dari search atas */
        
        .btn-action {
            background: #333955; color: #ccc; border: none;
            padding: 8px 16px; border-radius: 10px; font-size: 14px;
            display: inline-flex; align-items: center; gap: 8px;
            transition: 0.2s;
        }
        .btn-action:hover { background: #404868; color: white; }

        /* Custom Table */
        .table-responsive { overflow-x: auto; }
        .custom-table { width: 100%; border-collapse: separate; border-spacing: 0 15px; color: white; }
        
        .custom-table th {
            text-align: left; color: #ccc; font-weight: 500; font-size: 14px;
            padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .custom-table td {
            vertical-align: middle; padding: 10px;
            border-top: 1px solid rgba(255,255,255,0.05); /* Separator tipis */
        }

        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar-sm { width: 35px; height: 35px; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center; background: transparent; }
        .user-text h6 { margin: 0; font-size: 14px; font-weight: 500; }
        .user-text span { font-size: 11px; color: #8c90b5; }
        
        .contact-info { display: flex; align-items: center; gap: 10px; color: #ccc; font-size: 13px; }
        .status-badge {
            padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 500;
            display: inline-block; text-align: center; min-width: 80px;
        }
        .status-active { background-color: var(--badge-active-bg); color: white; }
        .status-inactive { background-color: var(--badge-inactive-bg); color: white; }

        .cursor-pointer { cursor: pointer; }

        .nav-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .nav-btn.disabled:hover {
            background: transparent;
            border-color: rgba(255,255,255,0.2);
            color: var(--text-muted);
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 12px 20px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            width: 100%;
            margin-top: auto;
            text-align: center;
        }

        .logout-btn:hover {
            background: #c82333;
            border-color: #c82333;
        }
    </style>
</head>
<body>

<div class="overlay-backdrop" id="overlayBackdrop"></div>

<div class="main-wrapper">
    <div class="sidebar" id="sidebar">
        <div class="sidebar-title">Admin Site</div>
        
        <a href="{{ route('dashboard') }}" class="nav-btn">Dashboard</a>
        <a href="{{ route('jurnal') }}" class="nav-btn">Jurnal</a>
        <a href="{{ route('report') }}" class="nav-btn">Report</a>
        <a href="{{ route('database-user') }}" class="nav-btn active">Database User</a>
        <a href="#" class="nav-btn disabled" onclick="return false;">Update Data</a>
        <a href="#" class="nav-btn disabled" onclick="return false;">Reset Password</a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

    <div class="content" id="mainContent">
        <div class="top-bar">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-list fs-4 cursor-pointer text-white" id="burgerBtn"></i>
                <div class="brand-logo">
                    <img src="{{ asset('images/sleepy-panda-logo.png') }}" alt="Logo">
                    <span>Sleepy Panda</span>
                </div>
            </div>

            <div class="search-container d-none d-md-block">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-bar" placeholder="Search">
            </div>

            <div class="user-profile">
                <div class="avatar"></div>
                <span class="d-none d-sm-inline">Halo, Anthony</span>
            </div>
        </div>

        <div class="mb-4 text-white fs-5 fw-bold d-none">Database User</div>

        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-person"></i></div>
                    <div>
                        <div class="stat-label-sm">Total Users</div>
                        <div class="stat-value-lg">4500</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-person"></i></div>
                    <div>
                        <div class="stat-label-sm">Active Users</div>
                        <div class="stat-value-lg">3500</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-person-plus"></i></div>
                    <div>
                        <div class="stat-label-sm">New Users</div>
                        <div class="stat-value-lg">+ 500</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-person-x"></i></div>
                    <div>
                        <div class="stat-label-sm">Inactive Users</div>
                        <div class="stat-value-lg">500</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="custom-card" style="padding: 30px;">
                    
                    <div class="table-controls">
                        <div class="search-container table-search">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" class="search-bar w-100" placeholder="Search by name, email, or ID" style="background: #2D3349;">
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn-action">
                                <i class="bi bi-funnel"></i> Sort by
                            </button>
                            <button class="btn-action">
                                <i class="bi bi-arrow-clockwise"></i> Refresh
                            </button>
                        </div>
                    </div>

                    <!-- Table with data-label attributes for mobile -->
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">User</th>
                                    <th style="width: 30%;">Contact</th>
                                    <th style="width: 20%;">Sleep Status</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 15%;">Last Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar-sm">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <div class="user-text">
                                                <h6>Alfonso de</h6>
                                                <span>ID #418230</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <i class="bi bi-envelope"></i>
                                            <div>
                                                <div>Alfonso.de@gmail.com</div>
                                                <div style="font-size: 11px; opacity: 0.7;">+62123456789</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 13px;">
                                            <div>Avg. Sleep: 7.2h</div>
                                            <div>Quality: 85%</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-active">Active</span>
                                    </td>
                                    <td style="font-size: 13px;">
                                        <div>2024-02-01</div>
                                        <div>14:30</div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar-sm">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <div class="user-text">
                                                <h6>Alfonso de</h6>
                                                <span>ID #418230</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <i class="bi bi-envelope"></i>
                                            <div>
                                                <div>Alfonso.de@gmail.com</div>
                                                <div style="font-size: 11px; opacity: 0.7;">+62123456789</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 13px;">
                                            <div>Avg. Sleep: 1.2h</div>
                                            <div>Quality: 20%</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-inactive">Not Active</span>
                                    </td>
                                    <td style="font-size: 13px;">
                                        <div>2024-02-01</div>
                                        <div>14:30</div>
                                    </td>
                                </tr>
                                
                                </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const burgerBtn = document.getElementById('burgerBtn');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const overlayBackdrop = document.getElementById('overlayBackdrop');

    function toggleMenu() {
        const isMobile = window.innerWidth < 992;
        sidebar.classList.toggle('active');
        content.classList.toggle('pushed');
        if (isMobile) {
            overlayBackdrop.classList.toggle('active');
        }
    }

    if(burgerBtn) {
        burgerBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleMenu();
        });
    }

    if(overlayBackdrop) {
        overlayBackdrop.addEventListener('click', function() {
            sidebar.classList.remove('active');
            content.classList.remove('pushed');
            overlayBackdrop.classList.remove('active');
        });
    }
</script>

</body>
</html>