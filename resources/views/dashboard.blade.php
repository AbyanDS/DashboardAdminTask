@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
<div class="dashboard">
    <div class="page-header">
        <h1>Overview</h1>
        <div class="header-actions">
            <span class="date-selector">Today</span>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Views</span>
            </div>
            <div class="stat-value">7,265</div>
            <div class="stat-change positive">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                    <path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>+11.01%</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Visits</span>
            </div>
            <div class="stat-value">3,671</div>
            <div class="stat-change negative">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                    <path d="M12 5v14M5 12l7 7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>-0.03%</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">New Users</span>
            </div>
            <div class="stat-value">156</div>
            <div class="stat-change positive">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                    <path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>+15.03%</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Active Users</span>
            </div>
            <div class="stat-value">2,318</div>
            <div class="stat-change positive">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                    <path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>+6.08%</span>
            </div>
        </div>
    </div>
    
    <!-- Charts Section -->
    <div class="content-grid">
        <!-- Main Chart -->
        <div class="chart-card main-chart">
            <div class="card-header">
                <div class="chart-tabs">
                    <button class="tab-btn active">Total Users</button>
                    <button class="tab-btn">Total Projects</button>
                    <button class="tab-btn">Operating Status</button>
                </div>
                <div class="chart-legend">
                    <span class="legend-item"><span class="dot this-year"></span>This year</span>
                    <span class="legend-item"><span class="dot last-year"></span>Last year</span>
                </div>
            </div>
            <div class="chart-body">
                <canvas id="mainChart"></canvas>
            </div>
        </div>
        
        <!-- Traffic by Website -->
        <div class="chart-card">
            <div class="card-header">
                <h3>Traffic by Website</h3>
            </div>
            <div class="traffic-list">
                <div class="traffic-item">
                    <span class="traffic-name">Google</span>
                    <div class="traffic-bar">
                        <div class="traffic-fill" style="width: 75%"></div>
                    </div>
                </div>
                <div class="traffic-item">
                    <span class="traffic-name">YouTube</span>
                    <div class="traffic-bar">
                        <div class="traffic-fill" style="width: 55%"></div>
                    </div>
                </div>
                <div class="traffic-item">
                    <span class="traffic-name">Instagram</span>
                    <div class="traffic-bar">
                        <div class="traffic-fill" style="width: 45%"></div>
                    </div>
                </div>
                <div class="traffic-item">
                    <span class="traffic-name">Pinterest</span>
                    <div class="traffic-bar">
                        <div class="traffic-fill" style="width: 65%"></div>
                    </div>
                </div>
                <div class="traffic-item">
                    <span class="traffic-name">Facebook</span>
                    <div class="traffic-bar">
                        <div class="traffic-fill" style="width: 40%"></div>
                    </div>
                </div>
                <div class="traffic-item">
                    <span class="traffic-name">Twitter</span>
                    <div class="traffic-bar">
                        <div class="traffic-fill" style="width: 50%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bottom Grid -->
    <div class="bottom-grid">
        <!-- Traffic by Device -->
        <div class="chart-card">
            <div class="card-header">
                <h3>Traffic by Device</h3>
            </div>
            <div class="device-chart">
                <canvas id="deviceChart"></canvas>
            </div>
        </div>
        
        <!-- Traffic by Location -->
        <div class="chart-card">
            <div class="card-header">
                <h3>Traffic by Location</h3>
            </div>
            <div class="location-content">
                <div class="location-chart-wrapper">
                    <canvas id="locationChart"></canvas>
                </div>
                <div class="location-legend">
                    <div class="location-item">
                        <span class="location-dot location-dot-us"></span>
                        <span class="location-name">United States</span>
                        <span class="location-percent">52.1%</span>
                    </div>
                    <div class="location-item">
                        <span class="location-dot" style="background: #5B93FF"></span>
                        <span class="location-name">Canada</span>
                        <span class="location-percent">22.8%</span>
                    </div>
                    <div class="location-item">
                        <span class="location-dot" style="background: #84CAFF"></span>
                        <span class="location-name">Mexico</span>
                        <span class="location-percent">13.9%</span>
                    </div>
                    <div class="location-item">
                        <span class="location-dot" style="background: #A5D8FF"></span>
                        <span class="location-name">Other</span>
                        <span class="location-percent">11.2%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Marketing & SEO -->
    <div class="marketing-section">
        <div class="card-header">
            <h3>Marketing & SEO</h3>
        </div>
        <div class="marketing-chart">
            <canvas id="marketingChart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Get current theme colors
function getThemeColors() {
    const isDark = document.body.classList.contains('dark-theme');
    return {
        primary: isDark ? '#FFFFFF' : '#1a1a1a',
        secondary: isDark ? '#A1A1AA' : '#6B7280',
        gridColor: isDark ? '#27272A' : '#E5E7EB',
        borderColor: isDark ? '#3F3F46' : '#e0e0e0'
    };
}

// Store chart instances
let mainChart, deviceChart, locationChart, marketingChart;

// Main Chart
function createMainChart() {
    const colors = getThemeColors();
    const mainCtx = document.getElementById('mainChart').getContext('2d');
    
    if (mainChart) mainChart.destroy();
    
    mainChart = new Chart(mainCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'This year',
                data: [10000, 15000, 20000, 25000, 22000, 24000, 26000],
                borderColor: colors.primary,
                backgroundColor: 'transparent',
                tension: 0.4,
                borderWidth: 2
            }, {
                label: 'Last year',
                data: [8000, 12000, 14000, 18000, 16000, 17000, 19000],
                borderColor: colors.borderColor,
                borderDash: [5, 5],
                backgroundColor: 'transparent',
                tension: 0.4,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { color: colors.gridColor },
                    ticks: { color: colors.secondary }
                },
                x: {
                    grid: { color: colors.gridColor },
                    ticks: { color: colors.secondary }
                }
            }
        }
    });
}

// Device Chart
function createDeviceChart() {
    const colors = getThemeColors();
    const deviceCtx = document.getElementById('deviceChart').getContext('2d');
    
    if (deviceChart) deviceChart.destroy();
    
    deviceChart = new Chart(deviceCtx, {
        type: 'bar',
        data: {
            labels: ['Linux', 'Mac', 'iOS', 'Windows', 'Android', 'Other'],
            datasets: [{
                data: [20000, 28000, 25000, 32000, 18000, 26000],
                backgroundColor: ['#84CAFF', '#5DFDCB', colors.primary, '#5B93FF', '#C4B5FD', '#A5D8FF']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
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
}

// Location Chart (Donut)
function createLocationChart() {
    const colors = getThemeColors();
    const locationCtx = document.getElementById('locationChart').getContext('2d');
    
    if (locationChart) locationChart.destroy();
    
    locationChart = new Chart(locationCtx, {
        type: 'doughnut',
        data: {
            labels: ['United States', 'Canada', 'Mexico', 'Other'],
            datasets: [{
                data: [52.1, 22.8, 13.9, 11.2],
                backgroundColor: [colors.primary, '#5B93FF', '#84CAFF', '#A5D8FF']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            cutout: '65%'
        }
    });
}

// Marketing Chart
function createMarketingChart() {
    const colors = getThemeColors();
    const marketingCtx = document.getElementById('marketingChart').getContext('2d');
    
    if (marketingChart) marketingChart.destroy();
    
    marketingChart = new Chart(marketingCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
            datasets: [{
                data: [400, 800, 600, 900, 700, 1000, 850, 750, 950, 650, 800],
                backgroundColor: '#5B93FF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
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
}

// Initialize all charts
function initializeCharts() {
    createMainChart();
    createDeviceChart();
    createLocationChart();
    createMarketingChart();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
});

// Update charts when theme changes
window.updateChartsTheme = function() {
    initializeCharts();
};

// Handle window resize for responsive charts
let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        if (mainChart) mainChart.resize();
        if (deviceChart) deviceChart.resize();
        if (locationChart) locationChart.resize();
        if (marketingChart) marketingChart.resize();
    }, 250);
});
</script>
@endpush
