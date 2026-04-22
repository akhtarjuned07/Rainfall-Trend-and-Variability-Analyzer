# RainScope Climate Analytics

**Tagline:** Analyze rainfall trends and climate variability with precision.

## Overview

RainScope Climate Analytics is a production-ready web application that enables users to upload rainfall datasets, analyze long-term climate trends, and visualize seasonal variability through interactive charts and automated insights.

## Core Features

### 1. Data Upload & Management
- CSV file upload with drag-and-drop interface
- Automatic data validation and cleaning
- Handles missing values and invalid entries
- Support for multiple locations and time ranges
- Efficient database storage with indexing

### 2. Trend Analysis
- Linear regression trend calculation
- Moving average smoothing (12-month window)
- Trend direction detection (increasing/decreasing)
- Slope magnitude measurement
- Historical comparison capability

### 3. Seasonal Analysis
Four-season breakdown:
- **Winter (Dec-Feb):** Average rainfall, variability metrics
- **Pre-monsoon (Mar-May):** Precipitation patterns
- **Monsoon (Jun-Sep):** Peak rainfall analysis
- **Post-monsoon (Oct-Nov):** Transient patterns

### 4. Visualizations
- Time-series rainfall graph with actual vs trend line
- Seasonal comparison bar charts
- Interactive Chart.js visualizations
- Responsive design adaptable to all devices
- Smooth animations and transitions

### 5. Automated Insights
- Intelligent summary generation
- Trend direction and magnitude reporting
- Seasonal performance comparisons
- Statistical significance indicators

## Technology Stack

| Component | Technology |
|-----------|-----------|
| Frontend | HTML5, CSS3, JavaScript ES6+ |
| Charting | Chart.js 3.x |
| Backend | PHP 7.4+ (Pure Core PHP) |
| Database | MySQL 5.7+ |
| Server | Apache with mod_rewrite |

## Folder Structure

```
RainScope Climate Analytics/
├── assets/
│   ├── styles.css              # Complete responsive styling
│   └── script.js               # AJAX & Chart.js integration
├── uploads/                    # Temporary CSV storage
├── includes/
│   ├── db.php                  # Database connection config
│   └── functions.php           # Core analysis functions
├── api/
│   ├── upload.php              # CSV upload handler
│   ├── fetch_data.php          # Location retrieval
│   ├── trend_analysis.php      # Regression & trend analysis
│   └── seasonal_analysis.php   # Seasonal stats
├── index.php                   # Landing page
├── dashboard.php               # Main analytics interface
├── database_schema.sql         # MySQL schema
├── sample_rainfall_data.csv    # Example dataset
├── SETUP_GUIDE.md              # Installation instructions
├── README.md                   # This file
└── .htaccess                   # Apache rewrite rules
```

## Database Schema

### rainfall_data
```
- id (INT, Primary Key)
- date (DATE)
- rainfall (DECIMAL 10,2)
- location (VARCHAR 100)
- created_at (TIMESTAMP)
```

### analysis_results
```
- id (INT, Primary Key)
- location (VARCHAR 100)
- analysis_type (VARCHAR 50)
- trend_slope (DECIMAL 10,6)
- trend_direction (VARCHAR 20)
- seasonal_data (JSON)
- insights (JSON)
- start_year, end_year (INT)
- created_at (TIMESTAMP)
```

### users (Optional)
```
- id (INT, Primary Key)
- username (VARCHAR 100, UNIQUE)
- email (VARCHAR 100, UNIQUE)
- password_hash (VARCHAR 255)
- created_at, updated_at (TIMESTAMP)
```

## API Endpoints

### POST /api/upload.php
Upload CSV rainfall data
```
FormData:
  - file: CSV file
  - location: Location name

Response:
{
  "success": true,
  "message": "Data uploaded successfully",
  "rows_inserted": 50
}
```

### GET /api/fetch_data.php
Fetch available locations
```
Response:
{
  "success": true,
  "locations": ["Mumbai", "Delhi", "Bangalore"]
}
```

### POST /api/trend_analysis.php
Analyze rainfall trends
```
JSON:
{
  "location": "Mumbai",
  "start_year": 2010,
  "end_year": 2020
}

Response:
{
  "success": true,
  "data": {
    "dates": [...],
    "rainfall": [...],
    "trend": [moving_averages]
  },
  "insights": [...]
}
```

### POST /api/seasonal_analysis.php
Analyze seasonal patterns
```
JSON:
{
  "location": "Mumbai",
  "year": 2020
}

Response:
{
  "success": true,
  "data": {
    "Winter": 42.3,
    "Pre-monsoon": 95.5,
    "Monsoon": 267.8,
    "Post-monsoon": 93.5
  },
  "stats": {...},
  "insights": [...]
}
```

## CSV Format

Required columns (case-insensitive):
```csv
date,rainfall,location
YYYY-MM-DD,numeric_value,location_name
```

Example:
```csv
date,rainfall,location
2020-01-01,45.5,Mumbai
2020-01-02,52.3,Mumbai
2020-06-15,267.8,Mumbai
```

### Data Validation Rules
- Date: YYYY-MM-DD format
- Rainfall: Non-negative numeric value (mm)
- Location: Any non-empty string
- Invalid rows automatically excluded during import

## Key Functions

### calculateTrendAnalysis()
Linear regression implementation
- Input: Array of rainfall values
- Output: {slope, direction, intercept}
- Calculates trend using least squares method

### calculateMovingAverage()
12-month smoothing window
- Input: Array of values, window size
- Output: Array of averaged values
- Reduces noise in time-series data

### calculateSeasonalStats()
Four-season breakdown calculation
- Input: Array of rainfall records with dates
- Output: Object with mean, std_dev, cv per season
- Coefficient of variation: (σ / μ) × 100

### generateInsights()
Automatic summary generation
- Input: Trend data, seasonal stats, time span
- Output: Array of human-readable insights
- Describes rainfall patterns and changes

### cleanData()
Data validation and normalization
- Removes rows with missing values
- Validates numeric rainfall data
- Formats dates consistently
- Sanitizes location names

## Security Implementation

✓ **SQL Injection Prevention:** Prepared statements with parameterized queries
✓ **XSS Prevention:** HTML entity encoding for all user inputs
✓ **CSRF Protection:** Server-side validation for all requests
✓ **File Validation:** MIME type and extension checking for uploads
✓ **Input Sanitization:** Strip tags, trim whitespace, validate types
✓ **Access Control:** .htaccess blocks direct access to sensitive files
✓ **Database:** Secured connection with encrypted credentials

## Performance Notes

- Database indexes on location, date, and composite location-date
- Chart.js instances destroyed before re-rendering to prevent memory leaks
- AJAX requests eliminate unnecessary full-page reloads
- CSS animations use GPU-accelerated transforms
- Gzip compression enabled via .htaccess
- Static assets cached with 30-day expiration

## Browser Compatibility

✓ Chrome 90+
✓ Firefox 88+
✓ Safari 14+
✓ Edge 90+
✓ Mobile browsers (iOS Safari, Chrome Mobile)

## Installation Quick Start

1. **Setup XAMPP:**
   - Start Apache and MySQL servers

2. **Create Database:**
   - Import database_schema.sql via phpMyAdmin

3. **Configure Connection:**
   - Edit includes/db.php with database credentials

4. **Access Application:**
   - Navigate to http://localhost/RainScope%20Climate%20Analytics

5. **Upload Sample Data:**
   - Use sample_rainfall_data.csv to test

## Workflow

1. **Land on homepage** → Click "Start Analysis"
2. **Navigate to Dashboard** → Upload CSV file
3. **View uploaded locations** → Select parameters
4. **Run Trend Analysis** → Interactive trend visualization
5. **Run Seasonal Analysis** → Seasonal comparison charts
6. **Review Insights** → Automated climate summaries
7. **Export/Share** → Data ready for further analysis

## Customization Guide

### Add New Location
- Simply upload CSV with new location name
- System automatically creates location entries

### Extend Analysis Period
- Adjust start_year and end_year parameters
- Upload additional years of data

### Modify Season Definitions
- Edit getSeason() function in includes/functions.php
- Update month ranges as needed

### Change UI Colors
- Edit color variables in assets/styles.css
- Update gradient backgrounds in landing section

## Error Handling

- Graceful error messages for all operations
- Console logging for debugging (development)
- Transaction rollback on database errors
- File cleanup on upload failures
- User-friendly error notifications

## Testing

### Test Upload:
```
1. Download sample_rainfall_data.csv
2. Go to Dashboard
3. Upload file with same location
4. Verify "Data uploaded successfully" message
5. Check row count matches
```

### Test Analysis:
```
1. Upload test data
2. Select year range with data
3. Click "Analyze Trends"
4. Verify chart displays
5. Check insights appear
```

### Test Seasonal:
```
1. Upload multi-month data
2. Select year with complete data
3. Click "Seasonal Analysis"
4. Verify all 4 seasons display
5. Check statistics cards
```

## Production Deployment

1. **Server Setup:**
   - Purchase professional domain
   - Setup SSL certificate
   - Configure production MySQL

2. **Security Hardening:**
   - Change default passwords
   - Set proper file permissions
   - Enable firewall rules
   - Regular security audits

3. **Performance:**
   - Implement caching layer
   - Setup CDN for static assets
   - Configure database backups
   - Monitor server metrics

4. **Monitoring:**
   - Setup error logging
   - Dashboard analytics
   - Uptime monitoring
   - Database optimization

## Support & Contribution

For issues, feature requests, or contributions:
- Document the issue thoroughly
- Provide sample data for reproduction
- Follow existing code style
- Test before submission

## License

RainScope Climate Analytics - All Rights Reserved 2024

---

**Version:** 1.0.0 | **Last Updated:** 2024
