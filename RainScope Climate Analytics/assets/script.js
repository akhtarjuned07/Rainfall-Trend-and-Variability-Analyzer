document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
});

function setupEventListeners() {
    const uploadForm = document.getElementById('uploadForm');
    const fileInput = document.getElementById('csvFile');
    const fileLabel = document.querySelector('.file-upload-label');
    
    if (uploadForm) {
        uploadForm.addEventListener('submit', handleUpload);
    }
    
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files[0]) {
                fileLabel.textContent = '✓ ' + this.files[0].name;
            }
        });
    }
    
    const analyzeTrendBtn = document.getElementById('analyzeTrendBtn');
    const analyzeSeasonalBtn = document.getElementById('analyzeSeasonalBtn');
    
    if (analyzeTrendBtn) {
        analyzeTrendBtn.addEventListener('click', analyzeTrends);
    }
    
    if (analyzeSeasonalBtn) {
        analyzeSeasonalBtn.addEventListener('click', analyzeSeasonal);
    }
}

function showLoading() {
    const loading = document.getElementById('loading');
    if (loading) loading.style.display = 'block';
}

function hideLoading() {
    const loading = document.getElementById('loading');
    if (loading) loading.style.display = 'none';
}

function showMessage(type, message) {
    const messageDiv = document.getElementById('message');
    if (!messageDiv) return;
    
    messageDiv.className = 'message ' + type;
    messageDiv.textContent = message;
    messageDiv.style.display = 'block';
    
    if (type !== 'error') {
        setTimeout(() => {
            messageDiv.style.display = 'none';
        }, 5000);
    }
}

function handleUpload(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('csvFile');
    const locationInput = document.getElementById('location');
    const location = locationInput.value.trim();
    const file = fileInput.files[0];
    
    if (!file) {
        showMessage('error', 'Please select a CSV file');
        return;
    }
    
    if (!location) {
        showMessage('error', 'Please enter a location name');
        return;
    }
    
    const formData = new FormData();
    formData.append('file', file);
    formData.append('location', location);
    
    showLoading();
    
    fetch('/api_upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showMessage('success', 'Data uploaded successfully! ' + data.rows_inserted + ' records added.');
            fileInput.value = '';
            document.querySelector('.file-upload-label').textContent = '📁 Click to select CSV file or drag and drop';
            document.getElementById('uploadForm').reset();
        } else {
            showMessage('error', data.message || 'Upload failed');
        }
    })
    .catch(error => {
        hideLoading();
        showMessage('error', 'Error: ' + error);
    });
}

function analyzeTrends() {
    const locationInput = document.getElementById('location');
    const location = locationInput.value.trim();
    const startYear = document.getElementById('startYear').value;
    const endYear = document.getElementById('endYear').value;
    
    if (!location) {
        showMessage('error', 'Please enter a location name');
        return;
    }
    
    showLoading();
    
    fetch('/api_trend.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            location: location,
            start_year: startYear,
            end_year: endYear
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            displayTrendChart(data.data);
            displayInsights(data.insights);
            showMessage('success', 'Trend analysis completed');
        } else {
            showMessage('error', data.message || 'Analysis failed');
        }
    })
    .catch(error => {
        hideLoading();
        showMessage('error', 'Error: ' + error);
    });
}

function analyzeSeasonal() {
    const locationInput = document.getElementById('location');
    const location = locationInput.value.trim();
    const year = document.getElementById('seasonalYear').value;
    
    if (!location) {
        showMessage('error', 'Please enter a location name');
        return;
    }
    
    showLoading();
    
    fetch('/api_seasonal.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            location: location,
            year: year
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            displaySeasonalChart(data.data);
            displaySeasonalStats(data.stats);
            displayInsights(data.insights);
            showMessage('success', 'Seasonal analysis completed');
        } else {
            showMessage('error', data.message || 'Analysis failed');
        }
    })
    .catch(error => {
        hideLoading();
        showMessage('error', 'Error: ' + error);
    });
}

function displayTrendChart(data) {
    if (!document.getElementById('trendChartContainer')) {
        const chartsSection = document.querySelector('.charts-section');
        if (chartsSection) {
            const container = document.createElement('div');
            container.className = 'chart-container';
            container.innerHTML = `
                <h3 class="chart-title">🔍 Rainfall Trend Analysis</h3>
                <div id="trendChartContainer" class="chart-wrapper">
                    <canvas id="trendChart"></canvas>
                </div>
            `;
            chartsSection.appendChild(container);
        }
    }
    
    const ctx = document.getElementById('trendChart');
    if (!ctx) return;
    
    if (window.trendChartInstance) {
        window.trendChartInstance.destroy();
    }
    
    const dates = data.dates;
    const rainfall = data.rainfall;
    const trend = data.trend;
    
    window.trendChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [
                {
                    label: 'Actual Rainfall (mm)',
                    data: rainfall,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Trend Line',
                    data: trend,
                    borderColor: '#f44336',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Rainfall (mm)'
                    }
                }
            }
        }
    });
}

function displaySeasonalChart(data) {
    if (!document.getElementById('seasonalChartContainer')) {
        const chartsSection = document.querySelector('.charts-section');
        if (chartsSection) {
            const container = document.createElement('div');
            container.className = 'chart-container';
            container.innerHTML = `
                <h3 class="chart-title">🌡️ Seasonal Comparison</h3>
                <div id="seasonalChartContainer" class="chart-wrapper">
                    <canvas id="seasonalChart"></canvas>
                </div>
            `;
            chartsSection.appendChild(container);
        }
    }
    
    const ctx = document.getElementById('seasonalChart');
    if (!ctx) return;
    
    if (window.seasonalChartInstance) {
        window.seasonalChartInstance.destroy();
    }
    
    const seasons = Object.keys(data);
    const values = Object.values(data);
    
    const colors = ['#2196F3', '#8BC34A', '#FF9800', '#9C27B0'];
    
    window.seasonalChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: seasons,
            datasets: [
                {
                    label: 'Average Rainfall (mm)',
                    data: values,
                    backgroundColor: colors,
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Rainfall (mm)'
                    }
                }
            }
        }
    });
}

function displaySeasonalStats(stats) {
    if (!document.getElementById('seasonalStatsContainer')) {
        const chartsSection = document.querySelector('.charts-section');
        if (chartsSection) {
            const container = document.createElement('div');
            container.className = 'chart-container';
            container.id = 'seasonalStatsContainer';
            chartsSection.appendChild(container);
        }
    }
    
    const container = document.getElementById('seasonalStatsContainer');
    const seasons = ['Winter', 'Pre-monsoon', 'Monsoon', 'Post-monsoon'];
    
    let html = '<h3 class="chart-title">📊 Seasonal Statistics</h3><div class="seasonal-comparison">';
    
    seasons.forEach(season => {
        const stat = stats[season];
        if (stat) {
            html += `
                <div class="season-card">
                    <h4>${season}</h4>
                    <div class="season-stat">Mean Rainfall<strong>${stat.mean} mm</strong></div>
                    <div class="season-stat">Std Dev<strong>${stat.std_dev} mm</strong></div>
                    <div class="season-stat">Variation<strong>${stat.cv}%</strong></div>
                </div>
            `;
        }
    });
    
    html += '</div>';
    container.innerHTML = html;
}

function displayInsights(insights) {
    if (!document.getElementById('insightsContainer')) {
        const chartsSection = document.querySelector('.charts-section');
        if (chartsSection) {
            const container = document.createElement('div');
            container.className = 'insights-section';
            container.id = 'insightsContainer';
            chartsSection.appendChild(container);
        }
    }
    
    const container = document.getElementById('insightsContainer');
    let html = '<h3 class="insights-title">💡 Insights</h3>';
    
    if (Array.isArray(insights)) {
        insights.forEach(insight => {
            html += `<div class="insight-item">${insight}</div>`;
        });
    } else if (typeof insights === 'object') {
        for (let key in insights) {
            html += `<div class="insight-item"><strong>${key}:</strong> ${insights[key]}</div>`;
        }
    }
    
    container.innerHTML = html;
}

function getYearOptions() {
    const currentYear = new Date().getFullYear();
    const startYear = currentYear - 50;
    
    let options = '<option value="">Select Year</option>';
    for (let i = currentYear; i >= startYear; i--) {
        options += `<option value="${i}">${i}</option>`;
    }
    
    return options;
}

window.getYearOptions = getYearOptions;
