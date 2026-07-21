<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Manajemen Alumni</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sidebar-bg: #B71C1C;
            --main-bg: #d0d3d4;
            --header-bg: #F5FDFD;
            --card-border: #f0f0f0;
            --avatar-border: #fff;
            --pie-male: #8A97CC;
            --pie-female: #D99A9E;
            --sidebar-active: #C8E1F1;
            --sidebar-hover: rgba(200, 225, 241, 0.15);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--main-bg);
            margin: 0;
            overflow-x: hidden;
        }

        /* Animations */
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeUp {
            from { transform: translateY(15px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeUpMobile {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }


        .app-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }

        /* Header */
        .header {
            background-color: var(--header-bg);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 32px 24px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .hamburger-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.75rem;
            color: #000;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }

        .welcome-text {
            font-size: 1.75rem;
            font-weight: 800;
            margin: 0;
            color: #000;
        }

        .header-logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header-logo-text {
            font-size: 0.65rem;
            font-weight: 800;
            color: #000;
            margin-top: 2px;
        }

        /* Content Area */
        .content-area {
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* Cards General */
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            animation: fadeUp 250ms ease-out both;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        /* Staggered animation delays */
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        .delay-5 { animation-delay: 0.5s; }
        .delay-6 { animation-delay: 0.6s; }

        /* Top Cards */
        .top-card {
            border: 1px solid var(--card-border);
            text-align: center;
        }

        .top-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .top-card-title {
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-align: left;
        }

        .top-card-value {
            font-size: 3.5rem;
            font-weight: 600;
            color: #000;
            line-height: 1;
            margin: 16px 0;
        }
        .top-card-gradation {
            display: block;
            width: fit-content;
            background: linear-gradient(135deg, #091e99, #b71c1c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Section Titles */
        .section-title {
            color: var(--sidebar-bg);
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 24px;
        }

        /* Middle Row */
        .middle-row {
            display: flex;
            gap: 24px;
        }
        
        .middle-col {
            flex: 1;
        }

        /* Pie Chart Specific */
        .pie-chart-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        .pie-title {
            font-size: 0.85rem;
            color: #6B7280;
            margin-bottom: 1rem;
            text-align: center;
        }

        .pie-legend {
            display: flex;
            flex-direction: column;
            gap: 16px;
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .legend-color {
            width: 12px;
            height: 12px;
            margin-right: 0.5rem;
        }

        /* Fixed Height for Middle Cards */
        .fixed-height-card {
            height: 350px;
            display: flex;
            flex-direction: column;
        }

        /* Table Specific */
        .table-container {
            overflow-y: auto;
            flex-grow: 1;
        }

        .table-container::-webkit-scrollbar {
            width: 6px;
        }
        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        .table-container::-webkit-scrollbar-thumb {
            background: #ccc; 
            border-radius: 4px;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table th {
            font-size: 0.85rem;
            font-weight: 700;
            color: #000;
            padding-bottom: 16px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .custom-table td {
            padding: 12px 0;
            font-size: 0.9rem;
            color: #333;
            border-bottom: 1px solid #f8f9fa;
            text-align: center;
        }

        .custom-table tbody tr {
            transition: background-color 0.2s;
        }

        .custom-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .empty-data {
            text-align: center;
            color: #9CA3AF;
            font-style: italic;
            padding: 32px 0 !important;
        }
        
        /* List Admin (Mobile) */
        .admin-list-container {
            overflow-y: auto;
            flex-grow: 1;
        }
        
        .admin-list-container::-webkit-scrollbar {
            width: 4px;
        }
        .admin-list-container::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        .admin-list-container::-webkit-scrollbar-thumb {
            background: #ccc; 
            border-radius: 4px;
        }
        
        .admin-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .admin-list-item {
            padding: 16px 0;
            border-bottom: 1px solid #f8f9fa;
            transition: background-color 0.15s ease;
        }

        .admin-list-item:active {
            background-color: #f1f5f9;
        }

        .admin-name {
            font-weight: 700;
            color: #000;
            font-size: 0.95rem;
            margin-bottom: 0.1rem;
        }

        .admin-role {
            font-size: 0.8rem;
            color: #6B7280;
        }

        .admin-last-login {
            font-size: 0.75rem;
            color: #94A3B8;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Bottom Row */
        .bottom-card {
            display: flex;
        }
        
        .bar-chart-section {
            flex: 1 1 65%;
            min-width: 0;
            padding-right: 2rem;
            border-right: 1px solid #eee;
        }

        .summary-section {
            flex: 1 1 35%;
            min-width: 0;
            padding-left: 2rem;
        }

        .summary-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .summary-list li {
            position: relative;
            padding-left: 1rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #111;
        }

        .summary-list li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #000;
            font-weight: bold;
        }

        .summary-year {
            font-weight: 700;
        }

        .main-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        overflow-y: auto;
    }



                @media (max-width: 1100px) {
            .bottom-card {
                flex-direction: column;
            }
            .bar-chart-section {
                flex: 1;
                padding-right: 0;
                border-right: none;
                border-bottom: 1px solid #eee;
                padding-bottom: 1.5rem;
                margin-bottom: 24px;
            }
            .summary-section {
                flex: 1;
                padding-left: 0;
            }
        }

        @media (max-width: 768px) {
            .main-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        overflow-y: auto;
    }
            .header {
                padding: 16px 24px;
            }
            .hamburger-btn {
                display: block;
            }
            .content-area {
                padding: 24px 16px;
            }
            
            /* Responsive animations override */
            .mobile-delay-0 { animation: fadeUpMobile 250ms ease-out both; animation-delay: 0s; }
            .mobile-delay-1 { animation: fadeUpMobile 250ms ease-out both; animation-delay: 0.1s; }
            .mobile-delay-2 { animation: fadeUpMobile 250ms ease-out both; animation-delay: 0.2s; }
            .mobile-delay-3 { animation: fadeUpMobile 250ms ease-out both; animation-delay: 0.3s; }
            .mobile-delay-4 { animation: fadeUpMobile 250ms ease-out both; animation-delay: 0.4s; }
            
            /* Horizontal Scroll Snap */
            .row.g-4 {
                flex-wrap: nowrap;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                scrollbar-width: none;
                -ms-overflow-style: none;
                margin-left: -16px;
                margin-right: -16px;
                padding-left: 1rem;
                padding-right: 1rem;
                padding-bottom: 0.5rem;
            }
            .row.g-4::-webkit-scrollbar {
                display: none;
            }
            .row.g-4 > .col-md-4 {
                flex: 0 0 85vw;
                max-width: 85vw;
                scroll-snap-align: center;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            .middle-row {
                flex-direction: column;
            }
            
            /* Pie Chart override */
            .row.h-100.align-items-center {
                flex-direction: column;
            }
            .row.h-100.align-items-center > .col-7 {
                width: 100%;
                margin-bottom: 1rem;
            }
            .row.h-100.align-items-center > .col-5 {
                width: 100%;
            }
            .pie-legend {
                flex-direction: row;
                justify-content: center;
                flex-wrap: wrap;
                gap: 24px;
            }
            
            /* Fixed height for mobile */
            .fixed-height-card {
                height: auto;
                min-height: 380px;
            }

            .bottom-card {
                flex-direction: column;
            }
            .bar-chart-section {
                flex: 1;
                padding-right: 0;
                border-right: none;
                border-bottom: 1px solid #eee;
                padding-bottom: 1.5rem;
                margin-bottom: 24px;
            }
            .summary-section {
                flex: 1;
                padding-left: 0;
            }
        }
    
    </style>
</head>
<body>

<div class="app-wrapper">

    @include('layouts.partials.sidebar')

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="hamburger-btn" id="hamburgerBtn" onclick="openSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="welcome-text d-none d-lg-block">Selamat Datang, <span style="background:linear-gradient(135deg,#091e99,#b71c1c); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">{{ Auth::user()->nama ?? Auth::user()->username }}</span>!</h1>
            </div>
            
            </header>

        <!-- Content Area -->
        <div class="content-area">
            
            <!-- Mobile Welcome Text -->
            <h1 class="welcome-text d-block d-lg-none mobile-delay-0" style="margin-bottom: 1rem; font-size: 1.5rem;">
                Selamat Datang, <span style="background:linear-gradient(135deg,#091e99,#b71c1c); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">{{ Auth::user()->nama ?? Auth::user()->username }}</span>!
            </h1>

            <!-- Top Cards -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="dashboard-card top-card delay-1 mobile-delay-1">
                        <div class="top-card-gradation">
                        <div class="top-card-title">Total Alumni</div></div>
                        <div class="top-card-value">{{ number_format($totalAlumni, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dashboard-card top-card delay-2 mobile-delay-1">
                        <div class="top-card-gradation">
                        <div class="top-card-title">Alumni Tahun Ini</div></div>
                        <div class="top-card-value">{{ number_format($alumniTahunIni, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dashboard-card top-card delay-3 mobile-delay-1">
                        <div class="top-card-gradation">
                        <div class="top-card-title">Pengguna Bulan Ini</div></div>
                        <div class="top-card-value">{{ number_format($penggunaBulanIni, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- Middle Row -->
            <div class="middle-row">
                <!-- Pie Chart -->
                <div class="middle-col">
                    <div class="dashboard-card fixed-height-card delay-4 mobile-delay-2">
                        <div class="top-card-gradation">
                        <h2 class="section-title">Persentase Jumlah</h2>
                        </div>
                        <div class="row h-100 align-items-center">
                            <div class="col-7 h-100">
                                <div class="pie-title">Jumlah Lulusan (jiwa)</div>
                                <div style="position: relative; height: 200px; width: 100%; display: flex; justify-content: center;">
                                    <canvas id="pieChart"></canvas>
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="pie-legend">
                                    <div class="legend-item">
                                        <div class="legend-color" style="background-color: var(--pie-female);"></div>
                                        <span>Alumni Perempuan</span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-color" style="background-color: var(--pie-male);"></div>
                                        <span>Alumni Laki-laki</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Table -->
                <div class="middle-col">
                    <div class="dashboard-card fixed-height-card delay-5 mobile-delay-3">
                        <div class="top-card-gradation">
                        <h2 class="section-title">Pengelola Sistem</h2></div>
                        
                        <!-- Desktop View: Table -->
                        <div class="table-container d-none d-lg-block">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Aktifitas Login</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($admins as $index => $admin)
                                        <tr>
                                            <td>{{ $index + 1 }}.</td>
                                            <td>{{ $admin->nama }}</td>
                                            <td>{{ $admin->jabatan ?? '-' }}</td>
                                            <td>{{ $admin->last_activity ? \Carbon\Carbon::parse($admin->last_activity)->format('d M Y, H:i') : 'Belum pernah login' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="empty-data">Data Kosong</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Mobile View: List -->
                        <div class="admin-list-container d-block d-lg-none">
                            @if(count($admins) > 0)
                                <ul class="admin-list">
                                    @foreach($admins as $admin)
                                        <li class="admin-list-item">
                                            <div class="admin-name">{{ $admin->nama }}</div>
                                            <div class="admin-role">{{ $admin->jabatan ?? '-' }}</div>
                                            <div class="admin-last-login">
                                                <i class="bi bi-clock-history"></i> 
                                                Aktifitas Login: {{ $admin->last_activity ? \Carbon\Carbon::parse($admin->last_activity)->format('d M Y, H:i') : 'Belum pernah login' }}
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <div class="empty-data">Data Kosong</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row -->
            <div class="dashboard-card bottom-card delay-6 mobile-delay-4">
                <!-- Bar Chart -->
                <div class="bar-chart-section">
                    <div class="pie-title mt-2 fw-bold text-start ps-3">Jumlah Lulusan (jiwa)</div>
                    <div style="position: relative; height: 250px; width: 100%;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
                
                <!-- Summary -->
                <div class="summary-section">
                    <div class="top-card-gradation">
                    <h2 class="section-title mt-2">Ringkasan</h2></div>
                    <ul class="summary-list">
                        @foreach($barChartData as $year => $total)
                            <li><span class="summary-year">{{ $year }}</span> : tercatat total alumni sebanyak {{ $total }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    </main>
</div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Charts init below – sidebar JS now handled by sidebar partial
            
                        // --- DYNAMIC COLORS ---
            const rootStyles = getComputedStyle(document.documentElement);
            const colorMale = rootStyles.getPropertyValue('--pie-male').trim();
            const colorFemale = rootStyles.getPropertyValue('--pie-female').trim();

            // --- PIE CHART ---
            const pieCtx = document.getElementById('pieChart').getContext('2d');
            const maleCount = {{ $pieData['Laki-laki'] }};
            const femaleCount = {{ $pieData['Perempuan'] }};
            
            // Data kosong fallback
            const hasPieData = (maleCount > 0 || femaleCount > 0);
            
            const pieChart = new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: ['Alumni Laki-laki', 'Alumni Perempuan'],
                    datasets: [{
                        data: hasPieData ? [maleCount, femaleCount] : [0, 1],
                        backgroundColor: hasPieData ? [colorMale, colorFemale] : ['#e5e7eb', '#e5e7eb'],
                        borderWidth: 0,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        animateRotate: true,
                        duration: 800
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    if(!hasPieData) return ' Data Kosong';
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed !== null) {
                                        label += context.parsed + ' jiwa';
                                        
                                        let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        let percent = Math.round((context.parsed / total) * 100);
                                        label += ' (' + percent + '%)';
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });

            // --- BAR CHART ---
            const barCtx = document.getElementById('barChart').getContext('2d');
            const barLabels = {!! json_encode(array_keys($barChartData)) !!};
            const barDataValues = {!! json_encode(array_values($barChartData)) !!};
            
            const barChart = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: barLabels,
                    datasets: [{
                        label: 'Jumlah Alumni',
                        data: barDataValues,
                        backgroundColor: colorMale,
                        hoverBackgroundColor: '#E8C766',
                        barPercentage: 0.5,
                        borderRadius: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        y: {
                            duration: 500,
                            easing: 'easeOutQuart'
                        }
                    },
                    onHover: (event, chartElement) => {
                        event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
                        
                        const dataset = barChart.data.datasets[0];
                        if (chartElement.length) {
                            const index = chartElement[0].index;
                            dataset.backgroundColor = dataset.data.map((_, i) => 
                                i === index ? '#E8C766' : 'rgba(138, 151, 204, 0.7)'
                            );
                        } else {
                            dataset.backgroundColor = colorMale;
                        }
                        barChart.update();
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false
                            },
                            ticks: {
                                stepSize: 5,
                                font: {
                                    size: 11
                                },
                                color: '#9CA3AF'
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 11
                                },
                                color: '#6B7280'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                title: function() {
                                    return '';
                                },
                                label: function(context) {
                                    return context.label + ' : ' + context.parsed.y + ' jiwa';
                                }
                            }
                        }
                    }
                }
            });

        });
    </script>

    </body>
</html>
