<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RainScope Climate Analytics</title>
    <link rel="stylesheet" href="/RainScope%20Climate%20Analytics/assets/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
        }
        
        .tab-button {
            padding: 12px 20px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            color: #666;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }
        
        .tab-button.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        
        .tab-button:hover {
            color: #667eea;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .district-controls {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <a href="/index_rainscope.php" class="logo">
                RainScope
            </a>
            <p class="tagline">Analyze rainfall trends and climate variability with precision.</p>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h2>📊 Climate Analytics Dashboard</h2>
                <p>Upload and analyze rainfall data with advanced seasonal and trend analysis tools</p>
            </div>

            <div id="message"></div>

            <!-- Tab Navigation -->
            <div class="tab-buttons">
                <button class="tab-button active" data-tab="timeseries">📈 Timeseries Analysis</button>
                <button class="tab-button" data-tab="districts">🗺️ District Analysis</button>
            </div>

            <!-- TIMESERIES TAB -->
            <div id="timeseries" class="tab-content active">
                <div class="upload-section">
                    <h3>📤 Upload Rainfall Dataset</h3>
                    <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                        📝 <strong>How to use:</strong> Select a CSV file with columns (date, rainfall, location). 
                        Enter a location name (can be new or existing). CSV data will be validated automatically.
                    </p>
                    <form id="uploadForm">
                        <div class="form-group">
                            <label for="csvFile">Select CSV File</label>
                            <div class="file-upload-wrapper">
                                <input type="file" id="csvFile" name="csvFile" accept=".csv" required>
                                <label for="csvFile" class="file-upload-label">📁 Click to select CSV file or drag and drop</label>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="location">Location <span style="font-size: 12px; color: #666;">(Select existing or type new)</span></label>
                                <input type="text" id="location" name="location" list="locationList" placeholder="Enter or select location" required>
                                <datalist id="locationList">
                                    <option value="">-- No data yet --</option>
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 8px;">Upload Data</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="upload-section">
                    <h3>🔍 Analysis Tools</h3>
                    <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                        📊 <strong>How to analyze:</strong> Select the location where you uploaded data, 
                        choose year range for trends, or select a specific year for seasonal analysis.
                    </p>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="startYear">Start Year</label>
                            <select id="startYear" name="startYear"></select>
                        </div>
                        <div class="form-group">
                            <label for="endYear">End Year</label>
                            <select id="endYear" name="endYear"></select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="seasonalYear">Year for Seasonal Analysis</label>
                            <select id="seasonalYear" name="seasonalYear"></select>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                        </div>
                    </div>

                    <div class="button-group">
                        <button id="analyzeTrendBtn" class="btn-primary">Analyze Trends</button>
                        <button id="analyzeSeasonalBtn" class="btn-primary">Seasonal Analysis</button>
                    </div>
                </div>
            </div>

            <!-- DISTRICT TAB -->
            <div id="districts" class="tab-content">
                <div class="upload-section">
                    <h3>📤 Upload District Rainfall Data</h3>
                    <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                        📝 <strong>How to use:</strong> Upload a CSV file with columns (STATE_UT_NAME, DISTRICT, JAN, FEB, ..., DEC, ANNUAL). 
                        This data format contains monthly normal rainfall aggregated by state and district.
                    </p>
                    <form id="uploadDistrictForm">
                        <div class="form-group">
                            <label for="districtCsvFile">Select CSV File</label>
                            <div class="file-upload-wrapper">
                                <input type="file" id="districtCsvFile" name="districtCsvFile" accept=".csv" required>
                                <label for="districtCsvFile" class="file-upload-label">📁 Click to select CSV file or drag and drop</label>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 8px;">Upload District Data</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="upload-section">
                    <h3>🔍 District Analysis Tools</h3>
                    <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                        📊 <strong>How to analyze:</strong> Select a state and district to view rainfall distribution, seasonal breakdown, and monthly patterns.
                    </p>
                    
                    <div class="district-controls">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="stateSelect">Select State/UT</label>
                                <select id="stateSelect" name="stateSelect">
                                    <option value="">-- Select a state --</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="districtSelect">Select District</label>
                                <select id="districtSelect" name="districtSelect">
                                    <option value="">-- Select a district --</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>&nbsp;</label>
                            </div>
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button id="analyzeDistrictBtn" class="btn-primary" style="width: 100%; margin-top: 8px;">Analyze District</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="loading" class="loading">
                <div class="spinner"></div>
                <p>Processing your analysis...</p>
            </div>

            <div class="charts-section"></div>
        </div>

    </main>

    <footer>
        <p>&copy; 2024 RainScope Climate Analytics. All rights reserved.</p>
    </footer>

    <script src="/RainScope%20Climate%20Analytics/assets/script.js"></script>
    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', function() {
                const tabName = this.getAttribute('data-tab');
                
                // Hide all tabs
                document.querySelectorAll('.tab-content').forEach(tab => {
                    tab.classList.remove('active');
                });
                
                // Remove active class from all buttons
                document.querySelectorAll('.tab-button').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Show selected tab
                document.getElementById(tabName).classList.add('active');
                this.classList.add('active');
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const currentYear = new Date().getFullYear();
            const startYear = currentYear - 50;

            let yearOptions = '<option value="">Select Year</option>';
            for (let i = currentYear; i >= startYear; i--) {
                yearOptions += `<option value="${i}">${i}</option>`;
            }

            document.getElementById('startYear').innerHTML = yearOptions;
            document.getElementById('endYear').innerHTML = yearOptions;
            document.getElementById('seasonalYear').innerHTML = yearOptions;

            document.getElementById('endYear').value = currentYear;
            document.getElementById('startYear').value = currentYear - 10;
            document.getElementById('seasonalYear').value = currentYear;

            // Load locations from database
            fetch('/api_fetch.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.locations && data.locations.length > 0) {
                        let locationOptions = '';
                        data.locations.forEach(location => {
                            locationOptions += `<option value="${location}">`;
                        });
                        document.getElementById('locationList').innerHTML = locationOptions;
                    }
                })
                .catch(error => console.error('Error loading locations:', error));

            // Load states for district analysis
            fetch('/api_fetch_states.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.states && data.states.length > 0) {
                        let stateOptions = '<option value="">-- Select a state --</option>';
                        data.states.forEach(state => {
                            stateOptions += `<option value="${state}">${state}</option>`;
                        });
                        document.getElementById('stateSelect').innerHTML = stateOptions;
                    }
                })
                .catch(error => console.error('Error loading states:', error));

            // Handle state selection - load districts
            document.getElementById('stateSelect').addEventListener('change', function() {
                const state = this.value;
                const districtSelect = document.getElementById('districtSelect');
                
                if (!state) {
                    districtSelect.innerHTML = '<option value="">-- Select a district --</option>';
                    return;
                }

                fetch(`/api_fetch_districts_by_state.php?state=${encodeURIComponent(state)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.districts && data.districts.length > 0) {
                            let districtOptions = '<option value="">-- Select a district --</option>';
                            data.districts.forEach(district => {
                                districtOptions += `<option value="${district.name}">${district.name} (${district.annual_rainfall}mm)</option>`;
                            });
                            districtSelect.innerHTML = districtOptions;
                        }
                    })
                    .catch(error => console.error('Error loading districts:', error));
            });

            // Handle district analysis
            document.getElementById('analyzeDistrictBtn').addEventListener('click', function() {
                const state = document.getElementById('stateSelect').value;
                const district = document.getElementById('districtSelect').value;

                if (!state || !district) {
                    showMessage('Please select both state and district', 'error');
                    return;
                }

                showLoading(true);

                fetch('/api_district_seasonal_analysis.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        state: state,
                        district: district
                    })
                })
                .then(response => response.json())
                .then(data => {
                    showLoading(false);
                    
                    if (data.success) {
                        displayDistrictAnalysis(data);
                        showMessage(`✅ Analysis complete for ${district}, ${state}`, 'success');
                    } else {
                        showMessage('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showLoading(false);
                    showMessage('Error: ' + error.message, 'error');
                });
            });

            // Handle district data upload
            document.getElementById('uploadDistrictForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const fileInput = document.getElementById('districtCsvFile');
                if (!fileInput.files.length) {
                    showMessage('Please select a file', 'error');
                    return;
                }

                const formData = new FormData();
                formData.append('csv_file', fileInput.files[0]);

                showLoading(true);

                fetch('/api_upload_district.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    showLoading(false);
                    
                    if (data.success) {
                        showMessage(`✅ Successfully uploaded ${data.rows_inserted} district records`, 'success');
                        fileInput.value = '';
                        
                        // Reload states
                        fetch('/api_fetch_states.php')
                            .then(response => response.json())
                            .then(stateData => {
                                if (stateData.success) {
                                    let stateOptions = '<option value="">-- Select a state --</option>';
                                    stateData.states.forEach(state => {
                                        stateOptions += `<option value="${state}">${state}</option>`;
                                    });
                                    document.getElementById('stateSelect').innerHTML = stateOptions;
                                }
                            });
                    } else {
                        showMessage('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showLoading(false);
                    showMessage('Error: ' + error.message, 'error');
                });
            });
        });

        function displayDistrictAnalysis(data) {
            const chartsSection = document.querySelector('.charts-section');
            chartsSection.innerHTML = '';

            // Create title
            const title = document.createElement('div');
            title.className = 'upload-section';
            title.innerHTML = `<h3>📊 Analysis Results for ${data.district}, ${data.state}</h3>`;
            chartsSection.appendChild(title);

            // Display insights
            const insightsDiv = document.createElement('div');
            insightsDiv.className = 'upload-section';
            insightsDiv.innerHTML = `
                <h4>🎯 Key Insights</h4>
                <div style="background: #f0f4ff; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    ${data.insights.map(insight => `<p>• ${insight}</p>`).join('')}
                </div>
            `;
            chartsSection.appendChild(insightsDiv);

            // Monthly rainfall chart
            const monthlyDiv = document.createElement('div');
            monthlyDiv.className = 'upload-section';
            monthlyDiv.innerHTML = '<h4 style="margin-bottom: 20px;">📅 Monthly Rainfall Distribution</h4><canvas id="monthlyChart"></canvas>';
            chartsSection.appendChild(monthlyDiv);

            const months = Object.keys(data.monthly_data).map(m => m.toUpperCase());
            const values = Object.values(data.monthly_data);

            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Rainfall (mm)',
                        data: values,
                        backgroundColor: 'rgba(102, 126, 234, 0.7)',
                        borderColor: '#667eea',
                        borderWidth: 2,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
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

            // Seasonal breakdown
            const seasonalDiv = document.createElement('div');
            seasonalDiv.className = 'upload-section';
            seasonalDiv.innerHTML = '<h4 style="margin-bottom: 20px;">🌦️ Seasonal Breakdown</h4><canvas id="seasonalChart"></canvas>';
            chartsSection.appendChild(seasonalDiv);

            const seasonLabels = data.seasonal_data.map(s => s.name);
            const seasonTotals = data.seasonal_data.map(s => s.total);

            new Chart(document.getElementById('seasonalChart'), {
                type: 'doughnut',
                data: {
                    labels: seasonLabels,
                    datasets: [{
                        data: seasonTotals,
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.7)',
                            'rgba(118, 75, 162, 0.7)',
                            'rgba(52, 211, 153, 0.7)',
                            'rgba(249, 115, 22, 0.7)'
                        ],
                        borderColor: ['#667eea', '#764ba2', '#34d399', '#f97316'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'right'
                        }
                    }
                }
            });

            // Seasonal details table
            const tableDiv = document.createElement('div');
            tableDiv.className = 'upload-section';
            let tableHTML = `
                <h4>📊 Seasonal Statistics</h4>
                <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                    <tr style="background: #f0f4ff;">
                        <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Season</th>
                        <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Total (mm)</th>
                        <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Monthly Avg</th>
                        <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">% of Annual</th>
                    </tr>
            `;
            data.seasonal_data.forEach(season => {
                tableHTML += `
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ddd;">${season.name}</td>
                        <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">${season.total} mm</td>
                        <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">${season.average_monthly} mm</td>
                        <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">${season.percentage}%</td>
                    </tr>
                `;
            });
            tableHTML += '</table>';
            tableDiv.innerHTML = tableHTML;
            chartsSection.appendChild(tableDiv);

            // Scroll to results
            chartsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function showMessage(message, type = 'info') {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.style.display = 'block';
            messageDiv.style.padding = '15px';
            messageDiv.style.marginBottom = '20px';
            messageDiv.style.borderRadius = '5px';
            
            if (type === 'success') {
                messageDiv.style.backgroundColor = '#d4edda';
                messageDiv.style.color = '#155724';
                messageDiv.style.border = '1px solid #c3e6cb';
            } else if (type === 'error') {
                messageDiv.style.backgroundColor = '#f8d7da';
                messageDiv.style.color = '#721c24';
                messageDiv.style.border = '1px solid #f5c6cb';
            }
        }

        function showLoading(show) {
            document.getElementById('loading').style.display = show ? 'block' : 'none';
        }
    </script>
</body>
</html>
