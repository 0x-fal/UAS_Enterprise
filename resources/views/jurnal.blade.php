<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Jurnal Report</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* --- CSS GLOBAL (SAMA SEPERTI SEBELUMNYA) --- */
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

            /* Warna Khusus Halaman Jurnal */
            --jurnal-container-bg: #262D47; /* Container utama */
            --jurnal-card-bg: #333956; /* Kartu list (agak terang dikit) */
            --chart-panel-bg: #333956; /* Panel chart */
            --accent-yellow: #f1c40f;
            --accent-red: #e74c3c;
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

        /* --- UI COMPONENTS --- */
        .sidebar-title { font-size: 20px; font-weight: 600; margin-bottom: 40px; padding-left: 10px; }
        .nav-btn {
            display: block; width: 100%; padding: 12px 20px; margin-bottom: 15px;
            background: transparent; border: 1px solid rgba(255,255,255,0.2);
            color: var(--text-muted); border-radius: 12px; text-align: center;
            text-decoration: none; transition: 0.3s;
        }
        .nav-btn.active, .nav-btn:hover { color: white; border-color: white; background: rgba(255,255,255,0.05); }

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

        /* --- JURNAL STYLES --- */
        .jurnal-container {
            background-color: var(--jurnal-container-bg);
            border-radius: 20px;
            padding: 30px;
            min-height: 600px;
            display: flex;
            flex-direction: column;
        }

        /* HEADER WRAPPER (SOLUSI TABRAKAN) */
        .jurnal-header-wrapper {
            display: flex;
            justify-content: space-between; /* Judul di Kiri, Dropdown di Kanan */
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05); /* Garis tipis pemisah */
        }

        .jurnal-title {
            font-size: 18px;
            font-weight: 600;
            color: white;
            margin: 0;
        }

        .form-select-custom {
            background-color: #202030;
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 8px 30px 8px 15px;
            font-size: 14px;
            min-width: 150px;
            cursor: pointer;
        }

        /* Card List (Kiri) */
        .jurnal-card {
            background-color: var(--jurnal-card-bg);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .jurnal-card:hover { transform: translateY(-2px); }

        .jurnal-date {
            font-size: 12px;
            text-align: center;
            margin-bottom: 15px;
            color: #dcdcdc;
            font-weight: 500;
        }

        .stats-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 6px;
        }
        
        .stat-item div { line-height: 1.3; }

        .icon-yellow { color: var(--accent-yellow); font-size: 18px; margin-bottom: 2px; }
        .icon-red { color: var(--accent-red); font-size: 18px; margin-bottom: 2px; }

        /* Chart Panel (Kanan) */
        .chart-panel {
            background-color: var(--chart-panel-bg);
            border-radius: 12px;
            padding: 25px;
            height: 100%;
            min-height: 450px; /* Sedikit lebih tinggi */
            position: relative;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 16px;
            color: #fff;
        }

        /* Custom Date Picker di Chart */
        .chart-date-picker {
            font-size: 12px;
            color: #ccc;
            background: rgba(255,255,255,0.05);
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .d-none-custom { display: none !important; }
    </style>
</head>
<body>

<div class="overlay-backdrop" id="overlayBackdrop"></div>

<div class="main-wrapper">
    <div class="sidebar" id="sidebar">
        <div class="sidebar-title">Admin Site</div>
        
        <a href="{{ route('dashboard') }}" class="nav-btn">Dashboard</a>
        <a href="{{ route('jurnal') }}" class="nav-btn active">Jurnal</a>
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

        <div class="jurnal-container">
            
            <div class="jurnal-header-wrapper">
                <h4 class="jurnal-title">Jurnal Tidur Report</h4>
                
                <div>
                    <select class="form-select form-select-custom" id="viewSelector">
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                    </select>
                </div>
            </div>

            <div id="viewDaily" class="row h-100">
                <div class="col-lg-4 mb-4 mb-lg-0 d-flex flex-column gap-3">
                    <div class="jurnal-card">
                        <div class="jurnal-date">12 Agustus 2023</div>
                        <div class="stats-row">
                            <div class="stat-item">
                                <i class="bi bi-emoji-smile icon-yellow"></i>
                                <div>User<br>1000</div>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-alarm icon-red"></i>
                                <div>Average Durasi<br>7 jam 2 menit</div>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-star-fill icon-yellow"></i>
                                <div>Average Waktu<br>21:30 - 06:10</div>
                            </div>
                        </div>
                    </div>
                    <div class="jurnal-card">
                        <div class="jurnal-date">13 Agustus 2023</div>
                        <div class="stats-row">
                            <div class="stat-item">
                                <i class="bi bi-emoji-smile icon-yellow"></i>
                                <div>User<br>1000</div>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-alarm icon-red"></i>
                                <div>Average Durasi<br>7 jam 2 menit</div>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-star-fill icon-yellow"></i>
                                <div>Average Waktu<br>21:30 - 06:10</div>
                            </div>
                        </div>
                    </div>
                     <div class="jurnal-card">
                        <div class="jurnal-date">14 Agustus 2023</div>
                        <div class="stats-row">
                            <div class="stat-item">
                                <i class="bi bi-emoji-smile icon-yellow"></i>
                                <div>User<br>1000</div>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-alarm icon-red"></i>
                                <div>Average Durasi<br>7 jam 2 menit</div>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-star-fill icon-yellow"></i>
                                <div>Average Waktu<br>21:30 - 06:10</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="chart-panel">
                        <div class="chart-header">
                            <span class="fs-5">Users</span>
                            <div class="chart-date-picker">
                                12 Agustus 2023 <i class="bi bi-caret-down-fill"></i>
                            </div>
                        </div>
                        <div style="height: 350px; width: 100%;">
                            <canvas id="dailyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div id="viewWeekly" class="row h-100 d-none-custom">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="jurnal-card" style="padding: 30px 20px;">
                        <div class="jurnal-date" style="font-size: 14px; margin-bottom: 30px;">1 Juni - 7 Juni 2023</div>
                        
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="stat-item">
                                <i class="bi bi-emoji-smile icon-yellow" style="font-size: 28px;"></i>
                                <div style="font-size: 13px; margin-top:5px;">User<br><span style="font-size:20px; font-weight:600;">4000</span></div>
                            </div>
                            <div class="text-end" style="font-size: 12px; color: #ccc;">
                                Summary Weekly
                            </div>
                        </div>
                        
                        <div class="row g-3">
                             <div class="col-6">
                                 <div class="d-flex align-items-center gap-2" style="font-size: 11px;">
                                    <i class="bi bi-alarm icon-red"></i>
                                    <div>Avg Durasi<br><strong>8 jam 2 menit</strong></div>
                                </div>
                             </div>
                             <div class="col-6">
                                <div class="d-flex align-items-center gap-2" style="font-size: 11px;">
                                    <i class="bi bi-star-fill icon-yellow"></i>
                                    <div>Total Durasi<br><strong>60j 51m</strong></div>
                                </div>
                             </div>
                             <div class="col-6">
                                <div class="d-flex align-items-center gap-2" style="font-size: 11px;">
                                    <i class="bi bi-moon-stars icon-yellow"></i>
                                    <div>Avg Mulai<br><strong>21:08</strong></div>
                                </div>
                             </div>
                             <div class="col-6">
                                <div class="d-flex align-items-center gap-2" style="font-size: 11px;">
                                    <i class="bi bi-sun icon-yellow"></i>
                                    <div>Avg Bangun<br><strong>06:30</strong></div>
                                </div>
                             </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="chart-panel">
                        <div class="chart-header">
                            <span></span>
                            <div class="chart-date-picker">
                                1 Juni - 7 Juni 2023 <i class="bi bi-caret-down-fill"></i>
                            </div>
                        </div>
                        <div style="height: 350px; width: 100%;">
                            <canvas id="weeklyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div id="viewMonthly" class="row h-100 d-none-custom">
                <div class="col-lg-4 mb-4 mb-lg-0 d-flex flex-column gap-3">
                    <div class="jurnal-card">
                        <div class="jurnal-date">Juni 2023</div>
                        <div class="d-flex justify-content-between align-items-center px-1">
                            <div class="stat-item">
                                <i class="bi bi-emoji-smile icon-yellow"></i>
                                <div style="font-size:10px;">User<br>5000</div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-alarm icon-red"></i> <div>Avg Durasi<br>8j 2m</div>
                                </div>
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-moon icon-yellow"></i> <div>Avg Mulai<br>21:58</div>
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-star-fill icon-yellow"></i> <div>Total<br>60j 51m</div>
                                </div>
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-sun icon-yellow"></i> <div>Avg Bangun<br>07:10</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="jurnal-card">
                        <div class="jurnal-date">Mei 2023</div>
                        <div class="d-flex justify-content-between align-items-center px-1">
                            <div class="stat-item">
                                <i class="bi bi-emoji-smile icon-yellow"></i>
                                <div style="font-size:10px;">User<br>8000</div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-alarm icon-red"></i> <div>Avg Durasi<br>7j 36m</div>
                                </div>
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-moon icon-yellow"></i> <div>Avg Mulai<br>22:48</div>
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-star-fill icon-yellow"></i> <div>Total<br>63j 18m</div>
                                </div>
                                <div class="d-flex align-items-center gap-1" style="font-size: 10px;">
                                    <i class="bi bi-sun icon-yellow"></i> <div>Avg Bangun<br>06:40</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="chart-panel">
                        <div class="chart-header">
                            <span></span>
                            <div class="chart-date-picker">
                                Juni 2023 <i class="bi bi-caret-down-fill"></i>
                            </div>
                        </div>
                        <div style="height: 350px; width: 100%;">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div> </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

<script>
    // --- 1. SIDEBAR ---
    const burgerBtn = document.getElementById('burgerBtn');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const overlayBackdrop = document.getElementById('overlayBackdrop');

    function toggleMenu() {
        const isMobile = window.innerWidth < 992;
        sidebar.classList.toggle('active');
        content.classList.toggle('pushed');
        if (isMobile) overlayBackdrop.classList.toggle('active');
        setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 350);
    }

    if(burgerBtn) burgerBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleMenu(); });
    if(overlayBackdrop) overlayBackdrop.addEventListener('click', () => { 
        sidebar.classList.remove('active'); content.classList.remove('pushed'); overlayBackdrop.classList.remove('active'); 
    });

    // --- 2. SWITCH VIEW ---
    const viewSelector = document.getElementById('viewSelector');
    const viewDaily = document.getElementById('viewDaily');
    const viewWeekly = document.getElementById('viewWeekly');
    const viewMonthly = document.getElementById('viewMonthly');

    viewSelector.addEventListener('change', function() {
        viewDaily.classList.add('d-none-custom');
        viewWeekly.classList.add('d-none-custom');
        viewMonthly.classList.add('d-none-custom');

        if(this.value === 'daily') viewDaily.classList.remove('d-none-custom');
        if(this.value === 'weekly') viewWeekly.classList.remove('d-none-custom');
        if(this.value === 'monthly') viewMonthly.classList.remove('d-none-custom');

        window.dispatchEvent(new Event('resize'));
    });

    // --- 3. CHART CONFIGURATION ---
    window.addEventListener('load', function() {
        Chart.defaults.color = '#fff';
        Chart.defaults.font.family = "'Poppins', sans-serif"; 
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.05)';

        // A. DAILY CHART (Line - Yellow)
        const ctxDaily = document.getElementById('dailyChart');
        if(ctxDaily) {
            new Chart(ctxDaily, {
                type: 'line',
                data: {
                    labels: ['0j', '2j', '4j', '6j', '8j'],
                    datasets: [{
                        label: 'Users',
                        data: [10, 800, 50, 80, 2200],
                        borderColor: '#f1c40f', // Kuning
                        backgroundColor: '#f1c40f',
                        pointBackgroundColor: '#fff',
                        tension: 0,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { display: false }, ticks: { display: false } },
                        x: { grid: { display: false } }
                    },
                    layout: { padding: 10 }
                }
            });
        }

        // B. WEEKLY CHART (Bar - Red, Lebih Tebal!)
        const ctxWeekly = document.getElementById('weeklyChart');
        if(ctxWeekly) {
            new Chart(ctxWeekly, {
                type: 'bar',
                data: {
                    labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                    datasets: [{
                        data: [5, 7, 4, 9, 7, 7, 4],
                        backgroundColor: (ctx) => {
                            // Warna merah terang untuk Rabu, merah pudar untuk lainnya
                            return ctx.dataIndex === 3 ? '#e74c3c' : 'rgba(231, 76, 60, 0.5)';
                        },
                        borderRadius: 4,
                        // KUNCI: Membuat batang lebih tebal ("berisi")
                        barThickness: 50, 
                        maxBarThickness: 60
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            ticks: { callback: function(val) { return val + 'j'; } },
                            grid: { display: false },
                            max: 10
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // C. MONTHLY CHART
        const ctxMonthly = document.getElementById('monthlyChart');
        if(ctxMonthly) {
            new Chart(ctxMonthly, {
                type: 'bar',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                        data: [5, 4, 7, 7], 
                        backgroundColor: 'rgba(231, 76, 60, 0.6)',
                        borderRadius: 4,
                        barThickness: 60 // Lebih tebal karena bar lebih sedikit
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            ticks: { callback: function(val) { return val + 'j'; } },
                            grid: { display: false },
                            max: 10
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    });
</script>

</body>
</html>