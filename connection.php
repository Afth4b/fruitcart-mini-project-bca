<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fruitcart";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === FALSE) {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($dbname);

// Creating owners table
$table_sql = "CREATE TABLE IF NOT EXISTS owners (
            owner_id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        ) AUTO_INCREMENT=1000"; // Added space before AUTO_INCREMENT

if ($conn->query($table_sql) === FALSE) {
    die("Error creating owners table: " . $conn->error);
} 

// Creating employees table
$table_sql = "CREATE TABLE IF NOT EXISTS employees (
            employee_id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            hire_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            status TINYINT(1) DEFAULT 1 -- 1 indicates active, 0 indicates inactive
        ) AUTO_INCREMENT=1000"; // Added space before AUTO_INCREMENT

if ($conn->query($table_sql) === FALSE) {
    die("Error creating employees table: " . $conn->error);
}

// Creating customer table
$table_sql = "CREATE TABLE IF NOT EXISTS customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mobile_number VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL, -- Store hashed password
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    status TINYINT(1) DEFAULT 1
) AUTO_INCREMENT=101;"; // Added semicolon and space before AUTO_INCREMENT

if ($conn->query($table_sql) === FALSE) {
    die("Error creating customers table: " . $conn->error); // Added error message
}

// Creating products table
$table_name = "products";
$table_sql = "CREATE TABLE IF NOT EXISTS $table_name (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100) NOT NULL,
    price_per_kg DECIMAL(10,2) NOT NULL,
    quantity_in_stock INT NOT NULL,
    low_stock_threshold INT,
    img VARCHAR(255),
    status TINYINT(1) DEFAULT 1 -- 1 indicates active, 0 indicates inactive
) AUTO_INCREMENT=1000;"; // Added space before AUTO_INCREMENT

if ($conn->query($table_sql) === FALSE) {
    die("Error creating products table: " . $conn->error);
}

//creating sales table
$table_sql = "CREATE TABLE IF NOT EXISTS sales (
    sale_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT, -- Employee responsible for the sale
    customer_name VARCHAR(100), -- Customer name (manual or fetched)
    mobile_number VARCHAR(15), -- Customer mobile number
    sale_date DATE DEFAULT CURRENT_DATE, -- Sale date
    total_amount DECIMAL(10, 2) NOT NULL, -- Total revenue from the sale
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id) ON DELETE SET NULL
);";

if ($conn->query($table_sql) === FALSE) {
    die("Error creating sales table: " . $conn->error);
}


//creating sales_details
$table_sql = "CREATE TABLE IF NOT EXISTS sales_details  (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(sale_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);";

if($conn->query($table_sql) === FALSE) {
    die("Error creating sales_details table: ". $conn->error);
}


$table_sql = "CREATE TABLE IF NOT EXISTS customer_cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,   -- Added product_name
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Submitted') DEFAULT 'Pending',
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);";

if ($conn->query($table_sql) === FALSE) {
    die("Error creating customer_cart table: " . $conn->error);
}

?>