<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Verification - RainScope Climate Analytics</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
        .check-item {
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .check-item.pass {
            background: rgba(76, 175, 80, 0.1);
            border-left: 4px solid #4CAF50;
        }
        .check-item.fail {
            background: rgba(244, 67, 54, 0.1);
            border-left: 4px solid #f44336;
        }
        .check-item.warning {
            background: rgba(255, 193, 7, 0.1);
            border-left: 4px solid #FFC107;
        }
        .status-icon {
            font-size: 24px;
            min-width: 30px;
        }
        .status-text strong {
            display: block;
            margin-bottom: 5px;
        }
        .summary {
            margin-top: 40px;
            padding: 20px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 8px;
            text-align: center;
        }
        .summary.ready {
            background: rgba(76, 175, 80, 0.1);
            color: #2e7d32;
            border: 2px solid #4CAF50;
        }
        .summary.not-ready {
            background: rgba(244, 67, 54, 0.1);
            color: #c62828;
            border: 2px solid #f44336;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 RainScope Climate Analytics - Installation Verification</h1>
        
        <div id="checks"></div>
        <div id="summary"></div>
    </div>

    <script>
        const checks = [];

        function addCheck(name, condition, details = '') {
            checks.push({ name, condition, details });
        }

        // PHP Version Check
        addCheck(
            'PHP Version',
            <?php echo version_compare(PHP_VERSION, '7.4.0', '>=') ? 'true' : 'false'; ?>,
            'Required: 7.4+, Current: <?php echo PHP_VERSION; ?>'
        );

        // Database Connection Check
        <?php
        $db_check = false;
        try {
            $conn = @new mysqli('localhost', 'root', '', 'rainscope_analytics');
            if ($conn->connect_error) {
                $db_message = 'Database connection failed: ' . $conn->connect_error;
            } else {
                $db_check = true;
                $db_message = 'Connected to rainscope_analytics database';
                $result = $conn->query("SHOW TABLES");
                $table_count = $result ? $result->num_rows : 0;
                $db_message .= " ($table_count tables found)";
                $conn->close();
            }
        } catch (Exception $e) {
            $db_message = 'Connection error: ' . $e->getMessage();
        }
        ?>
        addCheck(
            'Database Connection',
            <?php echo $db_check ? 'true' : 'false'; ?>,
            '<?php echo $db_message; ?>'
        );

        // File & Folder Checks
        const basePath = '/RainScope%20Climate%20Analytics';
        const files = [
            { path: basePath + '/includes/db.php', name: 'Database Configuration' },
            { path: basePath + '/includes/functions.php', name: 'Analysis Functions' },
            { path: basePath + '/api/upload.php', name: 'Upload API' },
            { path: basePath + '/api/fetch_data.php', name: 'Fetch Data API' },
            { path: basePath + '/api/trend_analysis.php', name: 'Trend Analysis API' },
            { path: basePath + '/api/seasonal_analysis.php', name: 'Seasonal Analysis API' },
            { path: basePath + '/assets/styles.css', name: 'Stylesheet' },
            { path: basePath + '/assets/script.js', name: 'JavaScript' },
            { path: basePath + '/index.php', name: 'Landing Page' },
            { path: basePath + '/dashboard.php', name: 'Dashboard Page' },
            { path: basePath + '/database_schema.sql', name: 'Database Schema' }
        ];

        files.forEach(file => {
            fetch(file.path, { method: 'HEAD' })
                .then(r => {
                    addCheck(
                        file.name,
                        r.status !== 404,
                        r.status === 200 ? 'File exists' : `HTTP ${r.status}`
                    );
                    renderChecks();
                })
                .catch(() => {
                    addCheck(file.name, false, 'File not found');
                    renderChecks();
                });
        });

        function renderChecks() {
            const checksDiv = document.getElementById('checks');
            checksDiv.innerHTML = checks.map(check => `
                <div class="check-item ${check.condition ? 'pass' : 'fail'}">
                    <div class="status-icon">${check.condition ? '✓' : '✗'}</div>
                    <div class="status-text">
                        <strong>${check.name}</strong>
                        ${check.details}
                    </div>
                </div>
            `).join('');

            updateSummary();
        }

        function updateSummary() {
            const totalChecks = checks.length;
            const passedChecks = checks.filter(c => c.condition).length;
            const allPassed = totalChecks > 0 && passedChecks === totalChecks;

            const summaryDiv = document.getElementById('summary');
            summaryDiv.className = `summary ${allPassed ? 'ready' : 'not-ready'}`;
            
            if (allPassed) {
                summaryDiv.innerHTML = `
                    <h2>✓ Installation Ready!</h2>
                    <p>All checks passed. You can now:</p>
                    <p style="margin-top: 15px;">
                        1. <a href="/index.php" style="color: #2e7d32; font-weight: bold;">Go to Landing Page</a><br>
                        2. <a href="/dashboard.php" style="color: #2e7d32; font-weight: bold;">Go to Dashboard</a><br>
                        3. Upload sample_rainfall_data.csv for testing
                    </p>
                `;
            } else {
                summaryDiv.innerHTML = `
                    <h2>✗ Setup Incomplete</h2>
                    <p>Please check the failed items above and complete setup.</p>
                    <p style="margin-top: 15px;">See SETUP_GUIDE.md for detailed instructions.</p>
                `;
            }
        }

        // Initial render
        renderChecks();
    </script>
</body>
</html>
