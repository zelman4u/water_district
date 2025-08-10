-- Water District Tagoloan Database Schema

CREATE TABLE consumer (
    ConsumerID INT AUTO_INCREMENT PRIMARY KEY,
    FullName VARCHAR(100) NOT NULL,
    Address VARCHAR(255),
    Contact_Number VARCHAR(20)
);

CREATE TABLE staff (
    StaffID INT AUTO_INCREMENT PRIMARY KEY,
    FullName VARCHAR(100) NOT NULL,
    Password VARCHAR(255) NOT NULL
);

CREATE TABLE roles (
    RoleID INT AUTO_INCREMENT PRIMARY KEY,
    RoleName VARCHAR(50) NOT NULL
);

CREATE TABLE staff_roles (
    StaffID INT,
    RoleID INT,
    PRIMARY KEY (StaffID, RoleID),
    FOREIGN KEY (StaffID) REFERENCES staff(StaffID),
    FOREIGN KEY (RoleID) REFERENCES roles(RoleID)
);

CREATE TABLE water_meter (
    WaterMeterID INT AUTO_INCREMENT PRIMARY KEY,
    Installation_Date DATE,
    Status VARCHAR(20)
);

CREATE TABLE uses (
    ConsumerID INT,
    WaterMeterID INT,
    PRIMARY KEY (ConsumerID, WaterMeterID),
    FOREIGN KEY (ConsumerID) REFERENCES consumer(ConsumerID),
    FOREIGN KEY (WaterMeterID) REFERENCES water_meter(WaterMeterID)
);

CREATE TABLE water_reader (
    WaterReaderID INT AUTO_INCREMENT PRIMARY KEY,
    FullName VARCHAR(100) NOT NULL,
    Contact_Number VARCHAR(20)
);

CREATE TABLE shifts (
    ShiftID INT AUTO_INCREMENT PRIMARY KEY,
    WaterReaderID INT,
    ShiftDate DATE,
    FOREIGN KEY (WaterReaderID) REFERENCES water_reader(WaterReaderID)
);

CREATE TABLE meter_reading (
    ReadingID INT AUTO_INCREMENT PRIMARY KEY,
    WaterMeterID INT,
    Reading_Value DECIMAL(10,2),
    Reading_Date DATE,
    ShiftID INT,
    FOREIGN KEY (WaterMeterID) REFERENCES water_meter(WaterMeterID),
    FOREIGN KEY (ShiftID) REFERENCES shifts(ShiftID)
);

CREATE TABLE bill (
    BillID INT AUTO_INCREMENT PRIMARY KEY,
    ReadingID INT,
    StaffID INT,
    Billing_Date DATE,
    Amount DECIMAL(10,2),
    Status VARCHAR(20),
    FOREIGN KEY (ReadingID) REFERENCES meter_reading(ReadingID),
    FOREIGN KEY (StaffID) REFERENCES staff(StaffID)
);

CREATE TABLE issues (
    IssueID INT AUTO_INCREMENT PRIMARY KEY,
    BillID INT,
    StaffID INT,
    IssueDate DATE,
    FOREIGN KEY (BillID) REFERENCES bill(BillID),
    FOREIGN KEY (StaffID) REFERENCES staff(StaffID)
);

CREATE TABLE provides (
    WaterReaderID INT,
    ShiftID INT,
    PRIMARY KEY (WaterReaderID, ShiftID),
    FOREIGN KEY (WaterReaderID) REFERENCES water_reader(WaterReaderID),
    FOREIGN KEY (ShiftID) REFERENCES shifts(ShiftID)
);

CREATE TABLE reviews (
    ReviewID INT AUTO_INCREMENT PRIMARY KEY,
    ConsumerID INT,
    BillID INT,
    ReviewText TEXT,
    ReviewDate DATE,
    FOREIGN KEY (ConsumerID) REFERENCES consumer(ConsumerID),
    FOREIGN KEY (BillID) REFERENCES bill(BillID)
);

CREATE TABLE contracts (
    ContractID INT AUTO_INCREMENT PRIMARY KEY,
    ConsumerID INT,
    WaterMeterID INT,
    StartDate DATE,
    EndDate DATE,
    FOREIGN KEY (ConsumerID) REFERENCES consumer(ConsumerID),
    FOREIGN KEY (WaterMeterID) REFERENCES water_meter(WaterMeterID)
);
