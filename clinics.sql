-- Create table for clinic addresses
CREATE TABLE clinic_addresses (
    address_id INT PRIMARY KEY AUTO_INCREMENT,
    street_address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    maps_link VARCHAR(500) NOT NULL
);

-- Create table for clinics
CREATE TABLE clinics (
    clinic_id INT PRIMARY KEY AUTO_INCREMENT,
    clinic_name VARCHAR(255) NOT NULL,
    address_id INT,
    description TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(255),
    opening_hours TEXT NOT NULL,
    FOREIGN KEY (address_id) REFERENCES clinic_addresses(address_id)
);
