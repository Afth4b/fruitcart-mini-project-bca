<?php
include("../connection.php");

session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: shop-login.php"); // Redirect to login page if not logged in
    exit;
    
}

// Add role-specific restrictions (if required)
if ($_SESSION['role'] != 'owner') {
    echo "Access denied. Only admins can access this page.";
    exit;
}

// Handle form submissions for adding employees
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password

    // Check if any field is empty
    if (empty($name) || empty($username) || empty($password)) {
        echo "<script>alert('All fields are required. Please fill out the form completely.');</script>";
        exit;
    }

    // Prepare the SQL statement
    $sql = "INSERT INTO employees (name, username, password) 
            VALUES (?, ?, ?)";

    // Prepare the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $username, $password);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Employee added successfully!');</script>";
    } else {
        echo "<script>alert('Error adding employee: " . $stmt->error . "');</script>";
    }
}

// Employee deletion
if (isset($_POST['empdel'])) {
    $id = $_POST['id'];
    if (!empty($id)) {
        $sql = "UPDATE employees SET status = 0 WHERE employee_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<script>alert('Employee deleted successfully!');</script>";
            echo "<script>window.location.replace('emp_management.php');</script>";
        } else {
            echo "<script>alert('Error deleting employee');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="emp_management.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>Employee Management</title>
</head>
<body>
    <div class="container">
        
        <div class="top">
            <div><img class="logo" src="../fruitcart-logo.png" alt="logo"></div>
            <div class="emp-dash"><h1>Employee Management</h1></div>
            <div>
                <button class="back" onclick="window.location.href='owner_dashboard.php'">Back</button>
            </div>
        </div>

        <div class="content">
            
            <div class="display">
                <div class="search-div">
                    <input type="text" id="search-input" placeholder="Search employee" class="search-input">
                </div>

                <div class="employee-table" id="employee-table">
                    <!-- employee details will be dynamically loaded here -->
                </div>
            </div>

            <div class="forms">
                <h2>Add Employee</h2>
                <form method="POST" action="">
                    <label for="name">Name:</label><br>
                    <input type="text" name="name" required><br>
                    <label for="username">Username:</label><br>
                    <input type="text" name="username" required><br>
                    <label for="password">Password:</label><br>
                    <input type="password" name="password" required><br>
                    <button type="submit" name="add">Add Employee</button>
                </form>
            </div>



        </div>

    </div>

    <script>
        function listEmployees() {
            const searchValue = this.value || " ";

            // Create an AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'search_employees.php?search=' + searchValue, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Update the product grid with the search results
                    document.getElementById('employee-table').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        listEmployees();
        document.getElementById('search-input').addEventListener('input', listEmployees);
    </script>


</body>
</html>
