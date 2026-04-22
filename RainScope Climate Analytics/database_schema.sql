-- RainScope Climate Analytics Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS rainscope_analytics;
USE rainscope_analytics;

-- Users table (optional for future login feature)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Rainfall data table
CREATE TABLE IF NOT EXISTS rainfall_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    rainfall DECIMAL(10, 2) NOT NULL,
    location VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_location (location),
    INDEX idx_date (date),
    INDEX idx_location_date (location, date)
);

-- Analysis results table
CREATE TABLE IF NOT EXISTS analysis_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location VARCHAR(100) NOT NULL,
    analysis_type VARCHAR(50) NOT NULL,
    trend_slope DECIMAL(10, 6),
    trend_direction VARCHAR(20),
    seasonal_data JSON,
    insights JSON,
    start_year INT,
    end_year INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_location (location),
    INDEX idx_analysis_type (analysis_type),
    INDEX idx_created_at (created_at)
);

-- Create indexes for better performance
CREATE INDEX idx_rainfall_location_date ON rainfall_data(location, date DESC);
