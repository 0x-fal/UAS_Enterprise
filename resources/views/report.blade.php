<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Insomnia Report</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* --- CSS GLOBAL --- */
        :root {
            --bg-base: #151521;
            --bg-overlay: rgba(55, 59, 110, 0.2); 
            --card-bg: #272E49; 
            --sidebar-bg: #1a1a2e;
            --text-color: #ffffff;
            --text-muted: #8c90b5;
            --sidebar-width: 260px;

            /* Warna Report */
            --report-container-bg: #262D47;
            --chart-bg: #333956;
            --alert-bg: #333956;
            --input-bg: #202030; /* Warna bg untuk dropdown & header alert */
            --accent-red: #e55c5c;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(0deg, rgba(55, 59, 110, 0.15), rgba(55, 59, 110, 0.15)), #151521;
            color: var(--text-color);
            overflow-x: hidden;
            margin: 0;
        }

        .main-wrapper { display: flex; min-height: 100vh; width: 100%; position: relative; }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width); background-color: var(--sidebar-bg); padding: 30px 20px;
            border-right: 1px solid rgba(255,255,255,0.05); display: flex; flex-direction: column;
            flex-shrink: 0; position: fixed; top: 0; left: calc(var(--sidebar-width) * -1);
            height: 100vh; z-index: 1050; transition: left 0.3s cubic-bezier(0.77, 0, 0.175, 1);
            box-shadow: 5px 0 15px rgba(0,0,0,0.5);
        }
        .sidebar.active { left: 0; }

        .content {
            flex-grow: 1; padding: 30px 40px; width: 100%; margin-left: 0;
            transition: margin-left 0.3s cubic-bezier(0.77, 0, 0.175, 1);
        }

        @media (min-width: 992px) {
            .content.pushed { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); }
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

        /* UI Components */
        .sidebar-title { font-size: 20px; font-weight: 600; margin-bottom: 40px; padding-left: 10px; }
        .nav-btn {
            display: block; width: 100%; padding: 12px 20px; margin-bottom: 15px;
            background: transparent; border: 1px solid rgba(255,255,255,0.2);
            color: var(--text-muted); border-radius: 12px; text-align: center;
            text-decoration: none; transition: 0.3s;
        }
        .nav-btn.active, .nav-btn:hover { color: white; border-color: white; background: rgba(255,255,255,0.05); }

        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .brand-logo { font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 15px; }
        .brand-logo img { height: 40px; width: auto; }
        
        .search-bar {
            background: #202030; border: none; border-radius: 12px;
            padding: 10px 20px 10px 45px; color: white; width: 300px; outline: none;
        }
        .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .avatar { width: 45px; height: 45px; background-color: #e0e0e0; border-radius: 50%; }
        .cursor-pointer { cursor: pointer; }

        /* --- REPORT STYLES --- */
        .custom-card {
            background-color: var(--card-bg); border-radius: 16px;
            padding: 24px; height: 100%; box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .stat-label-sm { font-size: 12px; color: #a0a0b0; margin-bottom: 5px; }
        .stat-value-lg { font-size: 28px; font-weight: 600; color: white; display: flex; align-items: center; gap: 10px; }
        .stat-icon { font-size: 32px; font-weight: 200; opacity: 0.8; }
        .icon-red-outline { color: var(--accent-red); }

        /* Container Utama */
        .report-container {
            background-color: var(--report-container-bg);
            border-radius: 20px;
            padding: 25px;
            margin-top: 20px;
        }

        /* Styling Seragam untuk Header (Dropdown & Judul Alert) */
        .header-box-style {
            background-color: var(--input-bg);
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 8px 15px;
            font-size: 14px;
            font-weight: 500;
            display: inline-block;
            width: 100%;
            text-align: center; /* Untuk Judul Alert */
        }

        /* Khusus Dropdown (biar ada panah & pointer) */
        select.header-box-style {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 12px;
            text-align: left; /* Dropdown text di kiri */
            width: auto;
            min-width: 140px;
            float: right; /* Align kanan di kolomnya */
        }

        /* Chart Box */
        .chart-box {
            background-color: var(--chart-bg);
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            min-height: 400px;
        }

        /* Alert Items */
        .alert-item {
            background-color: #3e445e;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
        }
        .alert-top { display: flex; justify-content: space-between; font-size: 10px; color: #ccc; margin-bottom: 8px; }
        .alert-body { display: flex; gap: 10px; align-items: flex-start; }
        .bell-icon { color: var(--accent-red); font-size: 20px; margin-top: -2px; }
        .user-id-row { font-size: 12px; font-weight: 500; margin-bottom: 3px; }
        .stats-text { font-size: 10px; color: #ccc; display: flex; gap: 10px; }
        .warning-text { font-size: 10px; color: white; margin-top: 6px; text-align: right; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 5px; }

        .d-none-custom { display: none !important; }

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
        <a href="{{ route('report') }}" class="nav-btn active">Report</a>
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

        <div class="mb-4 text-white-50">Report Insomnia <span id="pageTitleSuffix">daily</span></div>

        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-person"></i></div>
                    <div><div class="stat-label-sm">Total Users</div><div class="stat-value-lg">3800</div></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon icon-red-outline"><i class="bi bi-person"></i></div>
                    <div><div class="stat-label-sm">Insomnia Cases</div><div class="stat-value-lg">800</div></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-clock"></i></div>
                    <div><div class="stat-label-sm">Time to Sleep</div><div class="stat-value-lg">140 min</div></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="custom-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                    <div><div class="stat-label-sm">Average Sleep Time</div><div class="stat-value-lg">5.0 h</div></div>
                </div>
            </div>
        </div>

        <div class="report-container">
            
            <div class="row mb-3 align-items-center">
                
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <div class="d-flex justify-content-end w-100">
                        <select class="header-box-style" id="viewSelector">
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="header-box-style border-0 bg-transparent text-center fs-6">
                        Alert Insomnia Terbaru
                    </div>
                </div>
            </div>

            <div class="row h-100">
                
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="chart-box">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span style="font-size: 16px; color:#ccc;">Users</span>
                            <div style="font-size:12px; color:#aaa; background:rgba(255,255,255,0.05); padding:5px 10px; border-radius:6px;">
                                <span id="dateLabel">13 Agustus 2023</span> <i class="bi bi-caret-down-fill ms-2"></i>
                            </div>
                        </div>
                        <div style="height: 320px; width: 100%;">
                            <canvas id="reportChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div id="alertList">
                        <div class="alert-item">
                            <div class="alert-top"><span>13 Agustus 2023</span><span>30 menit yang lalu</span></div>
                            <div class="alert-body">
                                <i class="bi bi-bell-fill bell-icon"></i>
                                <div class="w-100">
                                    <div class="user-id-row"><i class="bi bi-emoji-smile text-warning"></i> User ID #12145</div>
                                    <div class="stats-text"><span><i class="bi bi-alarm text-danger"></i> Avg Durasi</span><span>1 Jam 30 Menit</span></div>
                                    <div class="warning-text">Tidak Tidur selama 29 jam terakhir</div>
                                </div>
                            </div>
                        </div>
                        <div class="alert-item">
                            <div class="alert-top"><span>13 Agustus 2023</span><span>2 jam yang lalu</span></div>
                            <div class="alert-body">
                                <i class="bi bi-bell bell-icon"></i>
                                <div class="w-100">
                                    <div class="user-id-row"><i class="bi bi-emoji-smile text-warning"></i> User ID #17308</div>
                                    <div class="stats-text"><span><i class="bi bi-alarm text-danger"></i> Avg Durasi</span><span>1 Jam 15 Menit</span></div>
                                    <div class="warning-text">Tidak Tidur selama 34 jam terakhir</div>
                                </div>
                            </div>
                        </div>
                        <div class="alert-item">
                            <div class="alert-top"><span>13 Agustus 2023</span><span>3 jam yang lalu</span></div>
                            <div class="alert-body">
                                <i class="bi bi-bell bell-icon"></i>
                                <div class="w-100">
                                    <div class="user-id-row"><i class="bi bi-emoji-smile text-warning"></i> User ID #18432</div>
                                    <div class="stats-text"><span><i class="bi bi-alarm text-danger"></i> Avg Durasi</span><span>1 Jam 25 Menit</span></div>
                                    <div class="warning-text">Tidak Tidur selama 32 jam terakhir</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    const burgerBtn = document.getElementById('burgerBtn');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const overlayBackdrop = document.getElementById('overlayBackdrop');

    function toggleMenu() {
        const isMobile = window.innerWidth < 992;
        sidebar.classList.toggle('active'); content.classList.toggle('pushed');
        if (isMobile) overlayBackdrop.classList.toggle('active');
        setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 350);
    }
    if(burgerBtn) burgerBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleMenu(); });
    if(overlayBackdrop) overlayBackdrop.addEventListener('click', () => { 
        sidebar.classList.remove('active'); content.classList.remove('pushed'); overlayBackdrop.classList.remove('active'); 
    });

    // Chart & Switcher
    let myChart = null;
    const dataDaily = [950, 40, 950, 2300, 1900, 950, 110];
    const dataWeekly = [300, 70, 950, 2100, 1900, 1100, 80];
    const dataMonthly = [1300, 1100, 1600, 1600];

    const labelsDaily = ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00', '03:00'];
    const labelsWeekly = ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00', '03:00'];
    const labelsMonthly = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];

    function renderChart(labels, data) {
        const ctx = document.getElementById('reportChart').getContext('2d');
        if (myChart) myChart.destroy();
        myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{ label: 'Users', data: data, backgroundColor: '#e55c5c', borderRadius: 4, barThickness: 45, maxBarThickness: 50 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false }, ticks: { color: '#ccc' } },
                    x: { grid: { display: false }, ticks: { color: '#ccc' } }
                }
            }
        });
    }

    window.addEventListener('load', function() { Chart.defaults.font.family = "'Poppins', sans-serif"; renderChart(labelsDaily, dataDaily); });

    const viewSelector = document.getElementById('viewSelector');
    const pageTitleSuffix = document.getElementById('pageTitleSuffix');
    const dateLabel = document.getElementById('dateLabel');

    viewSelector.addEventListener('change', function() {
        const val = this.value;
        pageTitleSuffix.innerText = val;
        if(val === 'daily') { dateLabel.innerText = "13 Agustus 2023"; renderChart(labelsDaily, dataDaily); } 
        else if(val === 'weekly') { dateLabel.innerText = "12 - 18 Agustus 2023"; renderChart(labelsWeekly, dataWeekly); } 
        else if(val === 'monthly') { dateLabel.innerText = "Agustus 2023"; renderChart(labelsMonthly, dataMonthly); }
    });
</script>

</body>
</html>