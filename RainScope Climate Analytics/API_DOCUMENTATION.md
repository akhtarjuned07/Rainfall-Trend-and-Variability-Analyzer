# RainScope Climate Analytics - API Documentation

## Base URL
```
http://localhost/api/
```

## Authentication
Currently public API (no authentication required)

## Response Format
All endpoints return JSON responses with the following structure:
```json
{
  "success": true/false,
  "message": "Description or error",
  "data": {}
}
```

---

## Endpoints

### 1. Upload CSV Data
**Endpoint:** `POST /api/upload.php`

**Description:** Upload and process a CSV file containing rainfall data.

**Request:**
```
Content-Type: multipart/form-data

Parameters:
- file (File): CSV file with rainfall data
- location (String): Location name for the data
```

**Example cURL:**
```bash
curl -X POST \
  -F "file=@rainfall_data.csv" \
  -F "location=Mumbai" \
  http://localhost/api/upload.php
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Data uploaded successfully",
  "rows_inserted": 156
}
```

**Error Response (400):**
```json
{
  "success": false,
  "message": "Invalid file format. Please upload a CSV file"
}
```

**Validation Rules:**
- File must be CSV format
- File size must be < 5MB
- location parameter required and non-empty
- CSV must contain columns: date, rainfall, location
- Date must be YYYY-MM-DD format
- Rainfall must be numeric and >= 0

**Data Processing:**
1. Validates CSV format
2. Parses file content
3. Cleans data (removes invalid rows)
4. Inserts into rainfall_data table
5. Deletes temporary file
6. Returns row count inserted

---

### 2. Fetch Available Locations
**Endpoint:** `GET /api/fetch_data.php`

**Description:** Retrieve all available locations in the database.

**Request:**
```
No parameters required
```

**Example cURL:**
```bash
curl -X GET \
  http://localhost/api/fetch_data.php
```

**Success Response (200):**
```json
{
  "success": true,
  "locations": [
    "Mumbai",
    "Delhi",
    "Bangalore",
    "Chennai"
  ]
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Error: Database query failed"
}
```

**Use Case:**
- Populate location dropdown on frontend
- Display available analysis options
- Validate user input

---

### 3. Trend Analysis
**Endpoint:** `POST /api/trend_analysis.php`

**Description:** Analyze rainfall trends using linear regression and moving averages.

**Request:**
```
Content-Type: application/json

Parameters:
- location (String): Location name [required]
- start_year (Integer): Starting year for analysis [optional, defaults to 10 years ago]
- end_year (Integer): Ending year for analysis [optional, defaults to current year]
```

**Example Request Body:**
```json
{
  "location": "Mumbai",
  "start_year": 2015,
  "end_year": 2023
}
```

**Example cURL:**
```bash
curl -X POST \
  -H "Content-Type: application/json" \
  -d '{
    "location": "Mumbai",
    "start_year": 2015,
    "end_year": 2023
  }' \
  http://localhost/api/trend_analysis.php
```

**Success Response:**
```json
{
  "success": true,
  "data": {
    "dates": [
      "2015-01-01",
      "2015-01-02",
      ...
      "2023-12-31"
    ],
    "rainfall": [
      45.5,
      52.3,
      ...
      38.9
    ],
    "trend": [
      45.2,
      46.1,
      ...
      39.5
    ]
  },
  "insights": [
    "Rainfall trend is increasing with slope of 0.1234 mm/month",
    "Monsoon season average rainfall: 267.8 mm (±45.3 mm)"
  ],
  "analysis": {
    "slope": 0.1234,
    "direction": "increasing",
    "intercept": 42.5
  }
}
```

**Analysis Details:**
- **dates**: Array of date strings in YYYY-MM-DD format
- **rainfall**: Array of actual rainfall values (mm)
- **trend**: Array of 12-month moving average values for smoothing
- **slope**: Linear regression slope (change per month)
- **direction**: "increasing" or "decreasing"
- **intercept**: Linear regression y-intercept

**Error Responses:**
```json
{
  "success": false,
  "message": "Location is required"
}

{
  "success": false,
  "message": "No data found for the selected criteria"
}
```

**Data Range:**
- Minimum 2 data points required
- Larger date ranges improve trend accuracy
- Moving average uses 12-month window

---

### 4. Seasonal Analysis
**Endpoint:** `POST /api/seasonal_analysis.php`

**Description:** Analyze rainfall patterns by season for a specific year.

**Request:**
```
Content-Type: application/json

Parameters:
- location (String): Location name [required]
- year (Integer): Year to analyze [required]
```

**Example Request Body:**
```json
{
  "location": "Mumbai",
  "year": 2023
}
```

**Example cURL:**
```bash
curl -X POST \
  -H "Content-Type: application/json" \
  -d '{
    "location": "Mumbai",
    "year": 2023
  }' \
  http://localhost/api/seasonal_analysis.php
```

**Success Response:**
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
      "cv": 12.3,
      "count": 8
    },
    "Pre-monsoon": {
      "mean": 95.5,
      "std_dev": 18.4,
      "cv": 19.3,
      "count": 12
    },
    "Monsoon": {
      "mean": 267.8,
      "std_dev": 45.3,
      "cv": 16.9,
      "count": 16
    },
    "Post-monsoon": {
      "mean": 93.5,
      "std_dev": 15.2,
      "cv": 16.3,
      "count": 6
    }
  },
  "insights": [
    "Monsoon season average rainfall: 267.8 mm (±45.3 mm)",
    "Rainfall pattern shows seasonal variation"
  ]
}
```

**Season Definitions:**
- **Winter** (Dec-Feb): Pre-rainfall season
- **Pre-monsoon** (Mar-May): Building moisture
- **Monsoon** (Jun-Sep): Peak rainfall period
- **Post-monsoon** (Oct-Nov): Declining rainfall

**Statistics Explained:**
- **mean**: Average rainfall for the season (mm)
- **std_dev**: Standard deviation (variability around mean)
- **cv**: Coefficient of Variation = (σ / μ) × 100 (%)
- **count**: Number of days with data in season

**Error Responses:**
```json
{
  "success": false,
  "message": "No data found for the selected criteria"
}
```

---

## Data Models

### rainfall_data (Database Table)
```sql
CREATE TABLE rainfall_data (
  id INT AUTO_INCREMENT PRIMARY KEY,
  date DATE NOT NULL,
  rainfall DECIMAL(10, 2) NOT NULL,
  location VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_location (location),
  INDEX idx_date (date),
  INDEX idx_location_date (location, date)
);
```

### CSV Format
```csv
date,rainfall,location
YYYY-MM-DD,numeric,string
```

---

## Error Codes & Handling

| Code | Status | Meaning | Solution |
|------|--------|---------|----------|
| 400 | Bad Request | Invalid parameters | Check parameter names and types |
| 404 | Not Found | Resource not found | Verify location exists in database |
| 500 | Server Error | Database/PHP error | Check server logs and database |

---

## Rate Limiting
Currently unlimited (no rate limiting implemented)

---

## CORS
Currently allows requests from localhost only. Modify .htaccess for production.

---

## Security

### Input Validation
- All inputs sanitized with htmlspecialchars()
- Trimmed and type-casted
- File type validation on uploads

### SQL Injection Prevention
- All database queries use prepared statements
- Parameter binding prevents code injection

### File Upload Security
- MIME type validation
- Extension validation
- File size limits (5MB)
- Temporary storage directory

---

## Examples

### Complete Upload Workflow
```javascript
async function uploadData() {
  const formData = new FormData();
  const fileInput = document.getElementById('csvFile');
  
  formData.append('file', fileInput.files[0]);
  formData.append('location', 'Mumbai');
  
  const response = await fetch('/api/upload.php', {
    method: 'POST',
    body: formData
  });
  
  const data = await response.json();
  console.log(data.rows_inserted + ' rows inserted');
}
```

### Complete Trend Analysis Workflow
```javascript
async function analyzeTrends() {
  const response = await fetch('/api/trend_analysis.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      location: 'Mumbai',
      start_year: 2015,
      end_year: 2023
    })
  });
  
  const data = await response.json();
  
  if (data.success) {
    const ctx = document.getElementById('chart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: data.data.dates,
        datasets: [
          {
            label: 'Actual Rainfall',
            data: data.data.rainfall,
            borderColor: 'blue'
          },
          {
            label: 'Trend',
            data: data.data.trend,
            borderColor: 'red'
          }
        ]
      }
    });
  }
}
```

### Complete Seasonal Analysis Workflow
```javascript
async function analyzeSeasonal() {
  const response = await fetch('/api/seasonal_analysis.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      location: 'Mumbai',
      year: 2023
    })
  });
  
  const data = await response.json();
  
  if (data.success) {
    data.insights.forEach(insight => {
      console.log(insight);
    });
    
    Object.entries(data.stats).forEach(([season, stats]) => {
      console.log(`${season}: ${stats.mean}mm (±${stats.std_dev}mm)`);
    });
  }
}
```

---

## Versioning
API Version: 1.0.0
Last Updated: 2024-04-03

---

## Support
For detailed feature documentation, see README.md
For setup instructions, see SETUP_GUIDE.md
