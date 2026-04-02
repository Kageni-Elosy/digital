// script.js - Digital Maize Record Keeping System
// 
// *** CRITICAL: NO DATA CACHING ***
// - ZERO localStorage usage
// - ZERO in-memory arrays
// - ALL data comes from database via PHP backend
// - ALL data goes to database via PHP backend
// - NO client-side data persistence whatsoever

// Utility functions only - NO DATA STORAGE

// DOM Elements Cache
const elements = {
    login: document.getElementById("login"),
    menu: document.getElementById("menu"),
    loginMsg: document.getElementById("loginMsg"),
    totalFarmers: document.getElementById("totalFarmers"),
    totalDeliveries: document.getElementById("totalDeliveries"),
    totalPayments: document.getElementById("totalPayments"),
    farmerTable: document.getElementById("farmerTable"),
    deliveryTable: document.getElementById("deliveryTable"),
    reportTable: document.getElementById("reportTable"),
    deliveryFarmer: document.getElementById("deliveryFarmer"),
    farmerName: document.getElementById("farmerName"),
    farmerContact: document.getElementById("farmerContact"),
    farmerLocation: document.getElementById("farmerLocation"),
    deliveryWeight: document.getElementById("deliveryWeight"),
    pricePerKg: document.getElementById("pricePerKg")
};

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    console.log("🔄 Maize Record System - Database-Only Mode Active");
    console.log("✓ ZERO data caching - all data from database");
    console.log("✓ NO localStorage usage");
    console.log("✓ NO in-memory arrays");
    
    // CRITICAL: Clear any old localStorage data
    localStorage.clear();
    console.log("✓ localStorage cleared");
    
    // Add enter key support for login
    const passwordField = document.getElementById("password");
    if (passwordField) {
        passwordField.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                login();
            }
        });
    }
    
    // Add live total preview for delivery form (UI only, no data storage)
    if (elements.deliveryWeight && elements.pricePerKg) {
        elements.deliveryWeight.addEventListener('input', updateDeliveryPreview);
        elements.pricePerKg.addEventListener('input', updateDeliveryPreview);
    }
});

// ==================== AUTHENTICATION ====================

function login() {
    const user = document.getElementById("username").value.trim();
    const pass = document.getElementById("password").value.trim();
    const loginMsg = elements.loginMsg;

    // Show loading state
    const loginBtn = document.querySelector('button[onclick="login()"]');
    if (loginBtn) {
        loginBtn.classList.add('loading');
        loginBtn.disabled = true;
    }

    // Simulate API call delay (remove in production)
    setTimeout(() => {
        if (user === "admin" && pass === "1234") {
            // Successful login
            elements.login.classList.add("hidden");
            elements.menu.classList.remove("hidden");
            
            // Set active nav
            updateActiveNav('dashboard');
            
            // Show dashboard
            showSection("dashboard");
            updateDashboard();
            
            // Show success message
            showNotification('Login successful! Welcome back.', 'success');
        } else {
            // Failed login
            loginMsg.innerHTML = `
                <div class="alert alert-error">
                    <span>❌</span>
                    Invalid username or password. Please try again.
                </div>
            `;
            loginMsg.style.display = 'block';
            
            // Shake animation for login card
            const loginCard = document.querySelector('.login-card');
            if (loginCard) {
                loginCard.style.animation = 'shake 0.5s ease';
                setTimeout(() => {
                    loginCard.style.animation = '';
                }, 500);
            }
        }

        // Remove loading state
        if (loginBtn) {
            loginBtn.classList.remove('loading');
            loginBtn.disabled = false;
        }
    }, 500);
}

function logout() {
    // Show confirmation dialog
    if (confirm('Are you sure you want to logout?')) {
        // Animate out
        elements.menu.classList.add("hidden");
        elements.login.classList.remove("hidden");
        
        // Clear form
        document.getElementById("username").value = '';
        document.getElementById("password").value = '';
        
        // Clear any messages
        if (elements.loginMsg) {
            elements.loginMsg.innerHTML = '';
            elements.loginMsg.style.display = 'none';
        }
        
        // Show goodbye notification
        showNotification('Logged out successfully!', 'info');
    }
}

// ==================== NAVIGATION ====================

function showSection(id) {
    const sections = ["dashboard", "farmers", "deliveries", "reports"];
    
    // Hide all sections with animation
    sections.forEach(sec => {
        const element = document.getElementById(sec);
        if (element) {
            element.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => {
                element.classList.add("hidden");
                element.style.animation = '';
            }, 250);
        }
    });

    // Show selected section with animation
    setTimeout(() => {
        const selectedSection = document.getElementById(id);
        if (selectedSection) {
            selectedSection.classList.remove("hidden");
            selectedSection.style.animation = 'slideIn 0.5s ease';
            
            // Update content based on section
            switch(id) {
                case "farmers":
                    displayFarmers();
                    break;
                case "deliveries":
                    displayDeliveries();
                    updateFarmerDropdown();
                    break;
                case "reports":
                    generateReports();
                    break;
                case "dashboard":
                    updateDashboard();
                    break;
            }
            
            // Update active navigation
            updateActiveNav(id);
        }
    }, 250);
}

function updateActiveNav(activeId) {
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.textContent.toLowerCase().includes(activeId)) {
            link.classList.add('active');
        }
    });
}

// ==================== FARMER MANAGEMENT ====================

function addFarmer() {
    const name = elements.farmerName?.value.trim();
    const contact = elements.farmerContact?.value.trim();
    const location = elements.farmerLocation?.value.trim();

    // Validation
    if (!name || !contact || !location) {
        showNotification('Please fill in all farmer details!', 'error');
        return;
    }

    if (contact.length < 10) {
        showNotification('Please enter a valid contact number!', 'error');
        return;
    }

    // NOTE: Form should submit to PHP backend (add_farmer.php) via proper form submission
    // DO NOT save to localStorage anymore - use database instead
    showNotification('Please use the form submission button to save to database!', 'warning');
    // Forms should POST to add_farmer.php backend
}

function displayFarmers() {
    // DISABLED: All farmer data must come from database
    console.warn("displayFarmers() disabled - use PHP backend via dashboard.php");
}

function updateFarmerDropdown() {
    // DISABLED: Farmer dropdown must be populated from database
    console.warn("updateFarmerDropdown() disabled - use PHP backend via add_delivery.php");
}

// ==================== DELIVERY MANAGEMENT ====================

function addDelivery() {
    const farmer = elements.deliveryFarmer?.value;
    const weight = parseFloat(elements.deliveryWeight?.value);
    const price = parseFloat(elements.pricePerKg?.value);

    // Validation
    if (!farmer) {
        showNotification('Please select a farmer!', 'error');
        return;
    }
    
    if (!weight || weight <= 0) {
        showNotification('Please enter a valid weight!', 'error');
        return;
    }
    
    if (!price || price <= 0) {
        showNotification('Please enter a valid price!', 'error');
        return;
    }

    const total = weight * price;

    // NOTE: Delivery should be recorded via PHP backend (add_delivery.php)
    // DO NOT save to localStorage anymore - use database instead
    showNotification('Please use the form submission button to save delivery to database!', 'warning');
    // Forms should POST to add_delivery.php backend
}

function displayDeliveries() {
    // DISABLED: All delivery data must come from database
    console.warn("displayDeliveries() disabled - use PHP backend via dashboard.php");
}

function updateDeliveryPreview() {
    const weight = parseFloat(elements.deliveryWeight?.value) || 0;
    const price = parseFloat(elements.pricePerKg?.value) || 0;
    const total = weight * price;
    
    const previewElement = document.getElementById('totalPreview');
    if (previewElement) {
        previewElement.textContent = `Ksh ${total.toFixed(2)}`;
        
        // Add animation if total > 0
        if (total > 0) {
            previewElement.style.animation = 'pulse 0.3s ease';
            setTimeout(() => {
                previewElement.style.animation = '';
            }, 300);
        }
    }
}

// ==================== REPORTS ====================

function generateReports() {
    // DISABLED: All report data must be generated from database
    console.warn("generateReports() disabled - use PHP backend via reports.php");
}

// ==================== DASHBOARD ====================

function updateDashboard() {
    // DISABLED: All dashboard data must come from database
    console.warn("updateDashboard() disabled - use PHP backend via dashboard.php");
}

function updateDashboardStats() {
    // DISABLED: All stats must be calculated from database
    console.warn("updateDashboardStats() disabled - use PHP backend via dashboard.php");
}

// ==================== UTILITY FUNCTIONS ====================

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        min-width: 300px;
        animation: slideInRight 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    `;
    
    // Add icon based on type
    const icons = {
        success: '✅',
        error: '❌',
        info: 'ℹ️',
        warning: '⚠️'
    };
    
    notification.innerHTML = `
        <span>${icons[type] || '📢'}</span>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="margin-left: auto; background: none; border: none; cursor: pointer; color: inherit;">✕</button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }
    }, 5000);
}

function highlightNewRow(tableId) {
    const table = document.getElementById(tableId);
    if (table) {
        const lastRow = table.querySelector('tbody tr:last-child');
        if (lastRow) {
            lastRow.style.backgroundColor = '#d4edda';
            lastRow.style.transition = 'background-color 1s ease';
            setTimeout(() => {
                lastRow.style.backgroundColor = '';
            }, 1000);
        }
    }
}

function animateNumber(element, finalValue) {
    const startValue = parseFloat(element.innerText.replace(/[^0-9.-]+/g, '')) || 0;
    const duration = 1000;
    const startTime = performance.now();
    
    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        const current = startValue + (finalValue - startValue) * progress;
        element.innerText = formatNumber(current);
        
        if (progress < 1) {
            requestAnimationFrame(update);
        }
    }
    
    requestAnimationFrame(update);
}

function formatNumber(num) {
    if (num === undefined || num === null) return '0';
    return Number(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ==================== EXPORT FUNCTIONALITY ====================

function exportToCSV(type) {
    // DISABLED: All data export must come from database
    showNotification('Export functionality is disabled. CSV export will come from the admin panel.', 'info');
    console.warn("exportToCSV() disabled - use database export via admin panel");
}

// ==================== INITIALIZATION ====================

// Add CSS animations dynamically
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
`;
document.head.appendChild(style);