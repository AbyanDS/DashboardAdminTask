// ==========================================
// Dark Mode Toggle
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;
    
    // Check for saved theme preference or default to 'light'
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    // Remove both classes first to avoid conflicts
    body.classList.remove('light-theme', 'dark-theme');
    // Add the correct theme class
    body.classList.add(currentTheme + '-theme');
    
    // Theme toggle functionality
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            if (body.classList.contains('light-theme')) {
                body.classList.remove('light-theme');
                body.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
            } else {
                body.classList.remove('dark-theme');
                body.classList.add('light-theme');
                localStorage.setItem('theme', 'light');
            }
            
            // Update charts when theme changes
            if (typeof window.updateChartsTheme === 'function') {
                window.updateChartsTheme();
            }
        });
    }
    
    // ==========================================
    // Right Sidebar Toggle
    // ==========================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const rightSidebar = document.getElementById('rightSidebar');
    
    if (sidebarToggle && rightSidebar) {
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            rightSidebar.classList.toggle('active');
        });
        
        // Close right sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 1200) {
                if (!rightSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    rightSidebar.classList.remove('active');
                }
            }
        });
    }
    
    // ==========================================
    // Mobile Sidebar Toggle
    // ==========================================
    const menuToggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }
    
    // ==========================================
    // Dropdown Submenu Toggle
    // ==========================================
    const submenuItems = document.querySelectorAll('.nav-item.has-submenu');
    
    submenuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            // Prevent default only if clicking on the main item, not submenu links
            if (!e.target.closest('.submenu')) {
                e.preventDefault();
                e.stopPropagation();
                
                // Close other submenus
                submenuItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('open');
                    }
                });
                
                // Toggle current submenu
                this.classList.toggle('open');
            }
        });
    });
    
    // ==========================================
    // Tab Switching
    // ==========================================
    const tabButtons = document.querySelectorAll('.tab-btn');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all tabs
            tabButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked tab
            this.classList.add('active');
        });
    });
    
    // ==========================================
    // Smooth Scroll for Navigation
    // ==========================================
    const navLinks = document.querySelectorAll('.nav-item');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Remove active class from all nav items
            navLinks.forEach(item => item.classList.remove('active'));
            // Add active class to clicked item
            this.classList.add('active');
        });
    });
    
    // ==========================================
    // Traffic Bar Animation
    // ==========================================
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const fills = entry.target.querySelectorAll('.traffic-fill');
                fills.forEach(fill => {
                    const width = fill.style.width;
                    fill.style.width = '0%';
                    setTimeout(() => {
                        fill.style.width = width;
                    }, 100);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    const trafficList = document.querySelector('.traffic-list');
    if (trafficList) {
        observer.observe(trafficList);
    }
    
    // ==========================================
    // Stats Counter Animation
    // ==========================================
    function animateCounter(element, target, duration = 1000) {
        const start = 0;
        const increment = target / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current).toLocaleString();
            }
        }, 16);
    }
    
    const statValues = document.querySelectorAll('.stat-value');
    const statsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const value = parseInt(entry.target.textContent.replace(/,/g, ''));
                animateCounter(entry.target, value);
                statsObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    statValues.forEach(stat => {
        statsObserver.observe(stat);
    });
    
    // ==========================================
    // Responsive Chart Resize
    // ==========================================
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            // Trigger chart redraw if needed
            if (typeof Chart !== 'undefined') {
                Chart.instances.forEach(chart => {
                    chart.resize();
                });
            }
        }, 250);
    });
    
    // ==========================================
    // Keyboard Shortcuts
    // ==========================================
    document.addEventListener('keydown', function(e) {
        // Toggle dark mode with Ctrl/Cmd + D
        if ((e.ctrlKey || e.metaKey) && e.key === 'd') {
            e.preventDefault();
            themeToggle?.click();
        }
        
        // Toggle right sidebar with Ctrl/Cmd + B
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            sidebarToggle?.click();
        }
        
        // Close panels with Escape
        if (e.key === 'Escape') {
            rightSidebar?.classList.remove('active');
            sidebar?.classList.remove('active');
        }
    });
    
    // ==========================================
    // Tooltip Functionality (Optional)
    // ==========================================
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
            tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
    
    // ==========================================
    // Loading State
    // ==========================================
    window.addEventListener('load', function() {
        document.body.classList.add('loaded');
    });
    
    // ==========================================
    // Console Welcome Message
    // ==========================================
    console.log('%c ByeWind Dashboard ', 'background: #5B93FF; color: white; font-size: 16px; padding: 10px; border-radius: 4px;');
    console.log('%c Dark mode ready! Press Ctrl/Cmd + D to toggle. ', 'color: #6B7280; font-size: 12px;');
    console.log('%c Right sidebar toggle: Ctrl/Cmd + B ', 'color: #6B7280; font-size: 12px;');
});

// ==========================================
// Utility Functions
// ==========================================

// Format number with commas
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Get current theme
function getCurrentTheme() {
    return document.body.classList.contains('dark-theme') ? 'dark' : 'light';
}

// Update chart colors based on theme
function updateChartColors() {
    if (typeof Chart !== 'undefined') {
        const isDark = getCurrentTheme() === 'dark';
        const primaryColor = isDark ? '#FFFFFF' : '#1A1A1A';
        const gridColor = isDark ? '#27272A' : '#E5E7EB';
        
        Chart.defaults.color = isDark ? '#A1A1AA' : '#6B7280';
        Chart.defaults.borderColor = gridColor;
        
        Chart.instances.forEach(chart => {
            chart.update();
        });
    }
}

// Debounce function for performance
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Export functions for use in other scripts
window.dashboardUtils = {
    formatNumber,
    getCurrentTheme,
    updateChartColors,
    debounce
};
