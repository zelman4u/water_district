-- Water District Management System Database Schema
-- Complete schema with all entities

-- Select the database
USE water_district;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS Payment;
DROP TABLE IF EXISTS Bill;
DROP TABLE IF EXISTS Meter_Reading;
DROP TABLE IF EXISTS Water_Meter;
DROP TABLE IF EXISTS Meter_Reader;
DROP TABLE IF EXISTS Consumer;
DROP TABLE IF EXISTS Staff;

-- Create Staff table
CREATE TABLE Staff (
    Staff_ID INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100),
    Contact_Number VARCHAR(20),
    Role VARCHAR(50) DEFAULT 'Staff',
    Password VARCHAR(255),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Consumer table
CREATE TABLE Consumer (
    Consumer_ID INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Address TEXT NOT NULL,
    Contact_Number VARCHAR(20),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Meter_Reader table
CREATE TABLE Meter_Reader (
    MeterReader_ID INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Contact_Number VARCHAR(20),
    Barangay VARCHAR(100),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Water_Meter table
CREATE TABLE Water_Meter (
    WaterMeter_ID INT AUTO_INCREMENT PRIMARY KEY,
    Consumer_ID INT NOT NULL,
    Status ENUM('Active', 'Inactive', 'Maintenance') DEFAULT 'Active',
    Installation_Date DATE,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Consumer_ID) REFERENCES Consumer(Consumer_ID) ON DELETE CASCADE
);

-- Create Meter_Reading table
CREATE TABLE Meter_Reading (
    Reading_ID INT AUTO_INCREMENT PRIMARY KEY,
    WaterMeter_ID INT NOT NULL,
    MeterReader_ID INT NOT NULL,
    Staff_ID INT NOT NULL,
    Reading_Date DATE NOT NULL,
    Reading_Value DECIMAL(10,2) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (WaterMeter_ID) REFERENCES Water_Meter(WaterMeter_ID) ON DELETE CASCADE,
    FOREIGN KEY (MeterReader_ID) REFERENCES Meter_Reader(MeterReader_ID) ON DELETE CASCADE,
    FOREIGN KEY (Staff_ID) REFERENCES Staff(Staff_ID) ON DELETE CASCADE
);

-- Create Bill table
CREATE TABLE Bill (
    Bill_ID INT AUTO_INCREMENT PRIMARY KEY,
    Reading_ID INT NOT NULL,
    Staff_ID INT NOT NULL,
    Consumer_ID INT NOT NULL,
    Billing_Date DATE NOT NULL,
    Amount DECIMAL(10,2) NOT NULL,
    Status ENUM('Pending', 'Paid', 'Overdue', 'Cancelled') DEFAULT 'Pending',
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Reading_ID) REFERENCES Meter_Reading(Reading_ID) ON DELETE CASCADE,
    FOREIGN KEY (Staff_ID) REFERENCES Staff(Staff_ID) ON DELETE CASCADE,
    FOREIGN KEY (Consumer_ID) REFERENCES Consumer(Consumer_ID) ON DELETE CASCADE
);

-- Create Payment table
CREATE TABLE Payment (
    Payment_ID INT AUTO_INCREMENT PRIMARY KEY,
    Bill_ID INT NOT NULL,
    Payment_Date DATE NOT NULL,
    Amount_Paid DECIMAL(10,2) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Bill_ID) REFERENCES Bill(Bill_ID) ON DELETE CASCADE
); 