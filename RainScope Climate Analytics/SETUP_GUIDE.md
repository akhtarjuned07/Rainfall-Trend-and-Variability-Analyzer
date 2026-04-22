# RainScope Climate Analytics - Setup & Installation Guide

## SYSTEM REQUIREMENTS
- XAMPP (with PHP 7.4+ and MySQL)
- Web Browser (Chrome, Firefox, Safari, Edge)
- Text Editor or IDE (VS Code recommended)

## INSTALLATION STEPS

### 1. PREPARE XAMPP ENVIRONMENT
```
- Start XAMPP Control Panel
- Start Apache Server
- Start MySQL Server
```

### 2. CREATE DATABASE
```
- Open phpMyAdmin (http://localhost/phpmyadmin)
- Create new database: rainscope_analytics
- Import database_schema.sql:
  1. Select rainscope_analytics database
  2. Go to "Import" tab
  3. Choose database_schema.sql file
  4. Click "Go"
```

### 3. CONFIGURE PHP DATABASE CONNECTION
File: includes/db.php
- DB_HOST: localhost
- DB_USER: root
- DB_PASS: (leave empty for default XAMPP)
- DB_NAME: rainscope_analytics

### 4. VERIFY INSTALLATION
- Open http://localhost/RainScope%20Climate%20Analytics in browser
- You should see the landing page
- Click "Start Analysis" to go to dashboard

## FOLDER STRUCTURE
```
RainScope Climate Analytics/
├── assets/
│   ├── styles.css          (CSS styling)
│   └── script.js           (JavaScript & AJAX)
├── uploads/                (CSV file uploads directory)
├── includes/
│   ├── db.php             (Database connection)
│   └── functions.php      (Core analysis functions)
├── api/
│   ├── upload.php         (CSV upload endpoint)
│   ├── fetch_data.php     (Fetch locations)
│   ├── trend_analysis.php (Trend analysis endpoint)
│   └── seasonal_analysis.php (Seasonal analysis endpoint)
├── index.php              (Landing page)
├── dashboard.php          (Main analytics page)
├── database_schema.sql    (Database structure)
└── sample_rainfall_data.csv (Sample data)
```

## USAGE INSTRUCTIONS

### UPLOADING DATA
1. Navigate to Dashboard (/dashboard.php)
2. Click "Click to select CSV file" or drag & drop
3. Select sample_rainfall_data.csv
4. Choose Location from dropdown
5. Click "Upload Data"
6. Confirm success message

### CSV FILE FORMAT
CSV must have 3 columns (with headers):
```
date,rainfall,location
YYYY-MM-DD,numeric_value,location_name
```

Example:
```
date,rainfall,location
2020-01-01,45.5,Mumbai
2020-01-02,52.3,Mumbai
```

### ANALYZING TRENDS
1. Upload data first
2. Select Start Year and End Year
3. Click "Analyze Trends"
4. View Time-series chart and trend line
5. Review insights section

### SEASONAL ANALYSIS
1. Upload data first
2. Select Year for Seasonal Analysis
3. Click "Seasonal Analysis"
4. View seasonal comparison bar chart
5. Review seasonal statistics cards
6. Review climate insights

## API ENDPOINTS

### POST /api/upload.php
Upload CSV file with rainfall data
Request:
```
Content-Type: multipart/form-data
- file: CSV file
- location: Location name
```

Response:
```json
{
  "success": true,
  "message": "Data uploaded successfully",
  "rows_inserted": 50
}
```

### GET /api/fetch_data.php
Get all available locations
Response:
```json
{
  "success": true,
  "locations": ["Mumbai", "Delhi", "Bangalore"]
}
```

### POST /api/trend_analysis.php
Analyze rainfall trends
Request:
```json
{
  "location": "Mumbai",
  "start_year": 2010,
  "end_year": 2020
}
```

Response:
```json
{
  "success": true,
  "data": {
    "dates": ["2020-01-01", ...],
    "rainfall": [45.5, ...],
    "trend": [moving_avg_values]
  },
  "insights": ["Rainfall increased by X%..."],
  "analysis": {
    "slope": 0.123,
    "direction": "increasing"
  }
}
```

### POST /api/seasonal_analysis.php
Analyze seasonal rainfall patterns
Request:
```json
{
  "location": "Mumbai",
  "year": 2020
}
```

Response:
```json
{
  "success": true,
  "data": {
    "Winter": 42.3,
    "Pre-monsoon": 95.5,
    "Monsoon": 267.8,
    "Post-monsoon": 93.5
  },
  "stats": {
    "Winter": {
      "mean": 42.3,
      "std_dev": 5.2,
      "cv": 12.3
    },
    ...
  },
  "insights": [...]
}
```

## FEATURES IMPLEMENTED

✓ Modern responsive UI with gradient background
✓ CSV file upload with drag-and-drop support
✓ Data validation and cleaning
✓ Trend analysis with linear regression
✓ Moving average calculations
✓ Seasonal analysis (Winter, Pre-monsoon, Monsoon, Post-monsoon)
✓ Interactive Chart.js visualizations
✓ Automatic insights generation
✓ Real-time AJAX updates without page reload
✓ Secure prepared statements for MySQL
✓ Professional animations and transitions
✓ Mobile responsive design
✓ Year range selection for flexible analysis

## TROUBLESHOOTING

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check credentials in includes/db.php
- Verify database name is correct

### File Upload Error
- Check uploads/ folder has write permissions
- Verify CSV format matches sample_rainfall_data.csv
- Ensure file size is not too large

### No Data in Charts
- Verify data was uploaded successfully
- Check selected location exists in database
- Ensure date ranges have data

### Chart not displaying
- Check browser console for JavaScript errors
- Verify Chart.js library loaded correctly
- Ensure canvas elements have proper dimensions

## SECURITY NOTES

✓ All inputs sanitized with htmlspecialchars()
✓ Prepared statements prevent SQL injection
✓ File type validation for uploads
✓ CSV validation implemented
✓ XSS protection in place
✓ Database connection secured

## PERFORMANCE OPTIMIZATION

✓ Database indexes on frequently-queried columns
✓ Efficient data structure for seasonal calculations
✓ Chart.js library destroys previous charts before creating new ones
✓ AJAX reduces unnecessary page reloads
✓ CSS animations use GPU acceleration

## FUTURE ENHANCEMENTS

- User authentication and dashboard
- Export results to PDF/Excel
- Real-time data sync with weather APIs
- Advanced forecasting with ML models
- Multi-location comparison