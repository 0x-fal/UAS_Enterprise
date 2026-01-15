<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda Dashboard</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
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

        /* SIDEBAR */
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

        .sidebar.active {
            left: 0;
        }

        /* CONTENT */
        .content {
            flex-grow: 1;
            padding: 30px 40px;
            width: 100%;
            margin-left: 0;
            transition: margin-left 0.3s cubic-bezier(0.77, 0, 0.175, 1);
        }

        /* DESKTOP: Push Content */
        @media (min-width: 992px) {
            .content.pushed {
                margin-left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
            }
            
            .overlay-backdrop {
                display: none !important; 
            }
        }

        /* MOBILE: Overlay */
        @media (max-width: 991.98px) {
            .content.pushed {
                margin-left: 0 !important;
            }
            
            .content {
                padding: 20px 15px;
            }
        }

        /* OVERLAY BACKDROP */
        .overlay-backdrop {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(2px);
        }

        .overlay-backdrop.active {
            opacity: 1;
            visibility: visible;
        }

        /* UI COMPONENTS */
        .sidebar-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .nav-btn {
            display: block;
            width: 100%;
            padding: 12px 20px;
            margin-bottom: 15px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: var(--text-muted);
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-btn.active, .nav-btn:hover {
            color: white;
            border-color: white;
            background: rgba(255,255,255,0.05);
        }

        .nav-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .nav-btn.disabled:hover {
            background: transparent;
            border-color: rgba(255,255,255,0.2);
            color: var(--text-muted);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .brand-logo {
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px; 
        }

        .brand-logo img { 
            height: 40px; 
            width: auto; 
        }

        .search-container { 
            position: relative; 
        }

        .search-bar {
            background: #202030;
            border: none;
            border-radius: 12px;
            padding: 10px 20px 10px 45px;
            color: white;
            width: 300px;
            outline: none;
        }

        .search-bar::placeholder {
            color: var(--text-muted);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 45px;
            height: 45px;
            background-color: #e0e0e0;
            border-radius: 50%;
        }

        .custom-card {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            position: relative; 
        }

        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: flex-start; 
            margin-bottom: 20px;
        }

        .card-title-text {
            font-size: 16px;
            color: #ffffff;
            font-weight: 500;
        }

        .legend-custom {
            display: flex;
            flex-direction: column; 
            gap: 8px; 
            font-size: 10px;
            color: #ccc;
            align-items: flex-end; 
        }

        .legend-item { 
            display: flex; 
            align-items: center; 
            gap: 8px; 
        }

        .dot { 
            width: 10px; 
            height: 10px; 
            border-radius: 50%; 
        }

        .dot-pink { 
            background: var(--accent-pink); 
        }

        .dot-blue { 
            background: var(--accent-blue); 
        }

        .stats-icon-box {
            font-size: 40px;
            font-weight: 200;
            opacity: 0.9;
            margin-right: 15px;
            color: #fff; 
        }

        .stat-value {
            font-size: 32px;
            font-weight: 600;
            color: white;
        }

        canvas { 
            width: 100% !important; 
            max-height: 220px; 
        }

        .lg-chart canvas { 
            max-height: 280px; 
        }

        .y-axis-label-time {
            position: absolute;
            bottom: 40px; 
            left: 10px;   
            font-size: 10px;
            color: #8c90b5;
            z-index: 10;
        }
        
        .cursor-pointer { 
            cursor: pointer; 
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
        
        <a href="{{ route('dashboard') }}" class="nav-btn active">Dashboard</a>
        <a href="{{ route('jurnal') }}" class="nav-btn">Jurnal</a>
        <a href="{{ route('report') }}" class="nav-btn">Report</a>
        <a href="{{ route('database-user') }}" class="nav-btn">Database User</a>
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

        <!-- Charts Row -->
        <div class="row g-4 mb-4">
            <div class="col-lg-4 col-md-6">
                <div class="custom-card">
                    <div class="card-header-custom">
                        <div class="card-title-text">Daily Report</div>
                        <div class="legend-custom">
                            <div class="legend-item"><div class="dot dot-pink"></div> Female</div>
                            <div class="legend-item"><div class="dot dot-blue"></div> Male</div>
                        </div>
                    </div>
                    <div><canvas id="dailyChart"></canvas></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="custom-card">
                    <div class="card-header-custom">
                        <div class="card-title-text">Weekly Report</div>
                        <div class="legend-custom">
                            <div class="legend-item"><div class="dot dot-pink"></div> Female</div>
                            <div class="legend-item"><div class="dot dot-blue"></div> Male</div>
                        </div>
                    </div>
                    <div><canvas id="weeklyChart"></canvas></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="custom-card">
                    <div class="card-header-custom">
                        <div class="card-title-text">Monthly Report</div>
                        <div class="legend-custom">
                            <div class="legend-item"><div class="dot dot-pink"></div> Female</div>
                            <div class="legend-item"><div class="dot dot-blue"></div> Male</div>
                        </div>
                    </div>
                    <div><canvas id="monthlyChart"></canvas></div>
                </div>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="custom-card d-flex align-items-center">
                    <div class="stats-icon-box"><i class="bi bi-person"></i></div>
                    <div>
                        <div style="color:#a0a0b0; font-size:13px;">Total Users</div>
                        <div class="stat-value">4500</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="custom-card d-flex align-items-center">
                    <div class="stats-icon-box"><i class="bi bi-person-standing-dress"></i></div>
                    <div>
                        <div style="color:#a0a0b0; font-size:13px;">Female Users</div>
                        <div class="stat-value">2000</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="custom-card d-flex align-items-center">
                    <div class="stats-icon-box"><i class="bi bi-person-standing"></i></div>
                    <div>
                        <div style="color:#a0a0b0; font-size:13px;">Male Users</div>
                        <div class="stat-value">2500</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="custom-card d-flex align-items-center">
                    <div class="stats-icon-box"><i class="bi bi-clock"></i></div>
                    <div>
                        <div style="color:#a0a0b0; font-size:13px;">Average Time</div>
                        <div class="stat-value">154.25</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sleep Time Chart -->
        <div class="row">
            <div class="col-12">
                <div class="custom-card lg-chart">
                    <div class="d-flex flex-column align-items-start mb-4">
                        <div class="card-title-text mb-2 fs-5">Average Users Sleep Time</div>
                        <div class="legend-custom" style="align-items: flex-start;">
                            <div class="legend-item"><div class="dot dot-pink"></div> Female</div>
                            <div class="legend-item"><div class="dot dot-blue"></div> Male</div>
                        </div>
                    </div>
                    <div><canvas id="sleepChart"></canvas></div>
                    <div class="y-axis-label-time">Time (h)</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

<script>
    // RESPONSIVE SIDEBAR LOGIC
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

        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 350);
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

    // CHART CONFIGURATION
    window.addEventListener('load', function() {
        if (typeof Chart === 'undefined') return;

        Chart.defaults.color = '#8c90b5';
        Chart.defaults.font.family = "'Poppins', sans-serif"; 
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.05)';

        const colorPink = '#eb4d77';
        const colorBlue = '#3b5bdb';

        const commonBarOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    border: { display: false },
                    ticks: { font: { size: 10 } }
                },
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { font: { size: 10 } }
                }
            }
        };

        // Daily Chart
        const ctxDaily = document.getElementById('dailyChart');
        if(ctxDaily) {
            new Chart(ctxDaily, {
                type: 'bar',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [
                        { data: [2200, 1900, 1500, 2200, 2000, 500, 800], backgroundColor: colorPink, barThickness: 5, borderRadius: 2 },
                        { data: [1500, 2100, 1900, 2400, 800, 1600, 900], backgroundColor: colorBlue, barThickness: 5, borderRadius: 2 }
                    ]
                },
                options: commonBarOptions
            });
        }

        // Weekly Chart
        const ctxWeekly = document.getElementById('weeklyChart');
        if(ctxWeekly) {
            new Chart(ctxWeekly, {
                type: 'bar',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [
                        { data: [2200, 1900, 1700, 2200], backgroundColor: colorPink, barThickness: 5, borderRadius: 2 },
                        { data: [1500, 2100, 1900, 2400], backgroundColor: colorBlue, barThickness: 5, borderRadius: 2 }
                    ]
                },
                options: commonBarOptions
            });
        }

        // Monthly Chart
        const ctxMonthly = document.getElementById('monthlyChart');
        if(ctxMonthly) {
            new Chart(ctxMonthly, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
                    datasets: [
                        { data: [2200, 1900, 1700, 2200, 1600, 2100, 1400, 1800, 1500, 1900], backgroundColor: colorPink, barThickness: 4, borderRadius: 2 },
                        { data: [1500, 2100, 1900, 2400, 800, 500, 1600, 1900, 900, 1800], backgroundColor: colorBlue, barThickness: 4, borderRadius: 2 }
                    ]
                },
                options: commonBarOptions
            });
        }

        // Sleep Time Chart
        const ctxSleep = document.getElementById('sleepChart');
        if(ctxSleep) {
            new Chart(ctxSleep, {
                type: 'line',
                data: {
                    labels: ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
                    datasets: [
                        {
                            label: 'Female',
                            data: [2, 4, 3, 7, 4, 8],
                            borderColor: colorPink,
                            backgroundColor: colorPink,
                            tension: 0,
                            pointRadius: 0,
                            borderWidth: 1.5
                        },
                        {
                            label: 'Male',
                            data: [5, 3, 8, 4, 9, 6],
                            borderColor: colorBlue,
                            backgroundColor: colorBlue,
                            tension: 0,
                            pointRadius: 0,
                            borderWidth: 1.5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    layout: {
                        padding: { left: 25, bottom: 10 }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 10,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            border: { display: false },
                            ticks: { 
                                color: '#8c90b5',
                                stepSize: 2,
                                font: { size: 10 },
                                callback: function(value) { return value + 'h'; }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { 
                                color: '#8c90b5',
                                font: { size: 10 }
                            }
                        }
                    }
                }
            });
        }
    });
</script>

</body>
</html>