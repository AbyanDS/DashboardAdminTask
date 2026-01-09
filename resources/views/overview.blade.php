@extends('layouts.app')

@section('title', 'Overview - SnowUI')

@section('content')
<div class="dashboard overview-page">
    <div class="page-header">
        <h1>Overview</h1>
        <div class="header-actions">
            <button class="filter-btn">
                <span>Week</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card stats-views">
            <div class="stat-header">
                <span class="stat-label">Views</span>
                <button class="stat-icon-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            <div class="stat-value">7,265</div>
            <div class="stat-change positive">
                <span>+11.01%</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Visits</span>
                <button class="stat-icon-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="1" fill="currentColor"/>
                        <circle cx="19" cy="12" r="1" fill="currentColor"/>
                        <circle cx="5" cy="12" r="1" fill="currentColor"/>
                    </svg>
                </button>
            </div>
            <div class="stat-value">3,671</div>
            <div class="stat-change negative">
                <span>-0.03%</span>
            </div>
        </div>
        
        <div class="stat-card stats-users">
            <div class="stat-header">
                <span class="stat-label">New Users</span>
                <button class="stat-icon-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            <div class="stat-value">256</div>
            <div class="stat-change positive">
                <span>+15.03%</span>
            </div>
        </div>
        
        <div class="stat-card stats-active">
            <div class="stat-header">
                <span class="stat-label">Active Users</span>
                <button class="stat-icon-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            <div class="stat-value">2,318</div>
            <div class="stat-change positive">
                <span>+6.08%</span>
            </div>
        </div>
    </div>
    
    <!-- Main Chart -->
    <div class="chart-card main-chart-full">
        <div class="card-header">
            <div class="chart-tabs">
                <button class="tab-btn active">Users</button>
                <button class="tab-btn">Projects</button>
                <button class="tab-btn">Operating Status</button>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="overviewMainChart"></canvas>
        </div>
    </div>
    
    <!-- Three Column Grid -->
    <div class="three-column-grid">
        <!-- Device Traffic -->
        <div class="chart-card">
            <div class="card-header">
                <h3>Device Traffic</h3>
                <button class="icon-btn-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="1" fill="currentColor"/>
                        <circle cx="19" cy="12" r="1" fill="currentColor"/>
                        <circle cx="5" cy="12" r="1" fill="currentColor"/>
                    </svg>
                </button>
            </div>
            <div class="device-chart-vertical">
                <canvas id="overviewDeviceChart"></canvas>
            </div>
        </div>
        
        <!-- Locations Traffic -->
        <div class="chart-card">
            <div class="card-header">
                <h3>Locations Traffic</h3>
                <button class="icon-btn-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="1" fill="currentColor"/>
                        <circle cx="19" cy="12" r="1" fill="currentColor"/>
                        <circle cx="5" cy="12" r="1" fill="currentColor"/>
                    </svg>
                </button>
            </div>
            <div class="location-bars">
                <div class="location-bar-item">
                    <span class="location-label">US</span>
                    <div class="location-bar-wrapper">
                        <div class="location-bar-fill" style="width: 85%"></div>
                    </div>
                </div>
                <div class="location-bar-item">
                    <span class="location-label">Canada</span>
                    <div class="location-bar-wrapper">
                        <div class="location-bar-fill" style="width: 65%"></div>
                    </div>
                </div>
                <div class="location-bar-item">
                    <span class="location-label">Mexico</span>
                    <div class="location-bar-wrapper">
                        <div class="location-bar-fill" style="width: 55%"></div>
                    </div>
                </div>
                <div class="location-bar-item">
                    <span class="location-label">China</span>
                    <div class="location-bar-wrapper">
                        <div class="location-bar-fill" style="width: 75%"></div>
                    </div>
                </div>
                <div class="location-bar-item">
                    <span class="location-label">Japan</span>
                    <div class="location-bar-wrapper">
                        <div class="location-bar-fill" style="width: 45%"></div>
                    </div>
                </div>
                <div class="location-bar-item">
                    <span class="location-label">Australia</span>
                    <div class="location-bar-wrapper">
                        <div class="location-bar-fill" style="width: 50%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Traffic -->
        <div class="chart-card">
            <div class="card-header">
                <h3>Product Traffic</h3>
                <div class="header-actions-sm">
                    <button class="filter-btn-sm active">All</button>
                    <button class="filter-btn-sm">Desktop</button>
                    <button class="filter-btn-sm">Dashboard</button>
                    <button class="icon-btn-sm">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="1" fill="currentColor"/>
                            <circle cx="19" cy="12" r="1" fill="currentColor"/>
                            <circle cx="5" cy="12" r="1" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="product-chart">
                <canvas id="overviewProductChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Projects Table -->
    <div class="chart-card projects-table-card">
        <div class="card-header">
            <h3>Projects</h3>
            <button class="icon-btn-sm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="1" fill="currentColor"/>
                    <circle cx="19" cy="12" r="1" fill="currentColor"/>
                    <circle cx="5" cy="12" r="1" fill="currentColor"/>
                </svg>
            </button>
        </div>
        <div class="table-wrapper">
            <table class="projects-table">
                <thead>
                    <tr>
                        <th>PROJECT</th>
                        <th>DATE</th>
                        <th>RESULT</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="project-name">
                                <div class="project-avatar avatar-purple">S</div>
                                <span>Snowflier</span>
                            </div>
                        </td>
                        <td>Jan 24, 2026</td>
                        <td>$943.00</td>
                        <td><span class="status-badge status-progress">In Progress</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="project-name">
                                <div class="project-avatar avatar-orange">SC</div>
                                <span>Saas Card</span>
                            </div>
                        </td>
                        <td>Mar 10, 2026</td>
                        <td>$851.00</td>
                        <td><span class="status-badge status-done">Done</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="project-name">
                                <div class="project-avatar">N</div>
                                <span>New Card</span>
                            </div>
                        </td>
                        <td>Nov 10, 2024</td>
                        <td>$409.00</td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="project-name">
                                <div class="project-avatar avatar-pink">D</div>
                                <span>Draoto Dapp</span>
                            </div>
                        </td>
                        <td>Dec 20, 2024</td>
                        <td>$953.00</td>
                        <td><span class="status-badge status-approved">Approved</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="project-name">
                                <div class="project-avatar avatar-cyan">A</div>
                                <span>Andi Lane</span>
                            </div>
                        </td>
                        <td>Jul 25, 2024</td>
                        <td>$907.00</td>
                        <td><span class="status-badge status-rejected">Rejected</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let mainChart, deviceChart, productChart;

document.addEventListener('DOMContentLoaded', function() {
    function getColors() {
        return {
            primary: document.body.classList.contains('dark-theme') ? '#FFFFFF' : '#1a1a1a',
            secondary: document.body.classList.contains('dark-theme') ? '#A1A1AA' : '#6B7280',
            gridColor: document.body.classList.contains('dark-theme') ? '#27272A' : '#E5E7EB',
            purple: '#8B5CF6',
            blue: '#3B82F6',
            gray: document.body.classList.contains('dark-theme') ? '#FFFFFF' : '#1a1a1a',
            pink: '#F87171'
        };
    }
    
    const colors = getColors();
    
    // Main Chart
    const mainCtx = document.getElementById('overviewMainChart').getContext('2d');
    mainChart = new Chart(mainCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [{
                data: [8000, 5000, 12000, 10000, 15000, 11000, 16000],
                borderColor: colors.purple,
                backgroundColor: 'transparent',
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: colors.purple,
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: colors.gridColor },
                    ticks: { color: colors.secondary }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: colors.secondary }
                }
            }
        }
    });
    
    // Device Chart
    const deviceCtx = document.getElementById('overviewDeviceChart').getContext('2d');
    deviceChart = new Chart(deviceCtx, {
        type: 'bar',
        data: {
            labels: ['Linux', 'Mac', 'iOS', 'Windows', 'Android', 'Other'],
            datasets: [{
                data: [35, 50, 45, 60, 55, 40],
                backgroundColor: [colors.gray, colors.gray, colors.gray, colors.gray, colors.blue, colors.gray],
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: { color: colors.gridColor },
                    ticks: { 
                        color: colors.secondary,
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: colors.secondary }
                }
            }
        }
    });
    
    // Product Chart
    const productCtx = document.getElementById('overviewProductChart').getContext('2d');
    productChart = new Chart(productCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                data: [60, 80, 55, 75, 65, 85, 70, 60, 90, 55, 70, 75],
                backgroundColor: colors.pink,
                borderRadius: 4
            }, {
                data: [40, 50, 45, 55, 50, 65, 55, 45, 70, 40, 50, 55],
                backgroundColor: colors.gray,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: colors.gridColor },
                    ticks: { color: colors.secondary }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: colors.secondary }
                }
            }
        }
    });
    
    // Update charts theme function
    window.updateChartsTheme = function() {
        const newColors = getColors();
        
        // Update Main Chart
        if (mainChart) {
            mainChart.options.scales.y.grid.color = newColors.gridColor;
            mainChart.options.scales.y.ticks.color = newColors.secondary;
            mainChart.options.scales.x.ticks.color = newColors.secondary;
            mainChart.update();
        }
        
        // Update Device Chart
        if (deviceChart) {
            deviceChart.data.datasets[0].backgroundColor = [
                newColors.gray, newColors.gray, newColors.gray, 
                newColors.gray, newColors.blue, newColors.gray
            ];
            deviceChart.options.scales.y.grid.color = newColors.gridColor;
            deviceChart.options.scales.y.ticks.color = newColors.secondary;
            deviceChart.options.scales.x.ticks.color = newColors.secondary;
            deviceChart.update();
        }
        
        // Update Product Chart
        if (productChart) {
            productChart.data.datasets[1].backgroundColor = newColors.gray;
            productChart.options.scales.y.grid.color = newColors.gridColor;
            productChart.options.scales.y.ticks.color = newColors.secondary;
            productChart.options.scales.x.ticks.color = newColors.secondary;
            productChart.update();
        }
    };
    
    // Handle window resize for responsive charts
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (mainChart) mainChart.resize();
            if (deviceChart) deviceChart.resize();
            if (productChart) productChart.resize();
        }, 250);
    });
});
</script>
@endpush
