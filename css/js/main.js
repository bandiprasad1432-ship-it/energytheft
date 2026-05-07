// Real-time monitoring and dashboard interactions
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh dashboard data every 30 seconds
    if(window.location.pathname.includes('dashboard.php')) {
        setInterval(refreshDashboard, 30000);
    }
    
    // Chart initialization for energy consumption
    if(document.getElementById('consumptionChart')) {
        initConsumptionChart();
    }
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', validateForm);
    });
});

function refreshDashboard() {
    fetch('api/get_stats.php')
        .then(response => response.json())
        .then(data => {
            updateStats(data);
        })
        .catch(error => console.log('Error refreshing data:', error));
}

function updateStats(data) {
    const statValues = document.querySelectorAll('.stat-value');
    if(statValues[0]) statValues[0].textContent = data.total_consumption + ' kWh';
    if(statValues[1]) statValues[1].textContent = data.readings_count;
    if(statValues[2]) statValues[2].textContent = data.theft_alerts;
}

function initConsumptionChart() {
    // Sample chart initialization - you can integrate Chart.js here
    console.log('Chart initialized');
}

function validateForm(e) {
    const password = e.target.querySelector('input[type="password"]');
    const confirmPassword = e.target.querySelector('input[name="confirm_password"]');
    
    if(confirmPassword && password.value !== confirmPassword.value) {
        e.preventDefault();
        showAlert('Passwords do not match!', 'error');
    }
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = type === 'error' ? 'error' : 'success';
    alertDiv.textContent = message;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => alertDiv.remove(), 3000);
}

// Anomaly detection simulation
function checkAnomaly(consumption, average) {
    if(consumption > average * 1.5) {
        return {
            isAnomaly: true,
            score: Math.min(100, ((consumption - average) / average) * 100)
        };
    }
    return { isAnomaly: false, score: 0 };
}