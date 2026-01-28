<?php
session_start();
include("../connection.php");

// Customer deletion
if (isset($_POST['custdel'])) {
    $id = $_POST['id'];
    if (!empty($id)) {
        $sql = "UPDATE customers SET status = 0 WHERE customer_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<script>alert('Customer deleted successfully!');</script>";
            echo "<script>window.location.replace('customer_management.php');</script>";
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
    <title>Customer Management</title>
    <link rel="stylesheet" href="customer_management.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="container">
        
        <div class="top">
            <div><img class="logo" src="../fruitcart-logo.png" alt="logo"></div>
            <div class="cust-dash"><h1>Customer Management</h1></div>
            <div>
                <button class="back" onclick="window.location.href='owner_dashboard.php'">Back</button>
            </div>
        </div>

        <div class="display">
                <div class="search-div">
                    <input type="text" id="search-input" placeholder="Search Customer" class="search-input">
                </div>

                <div class="customer-table" id="customer-table">
                    <!--customer details will be dynamically loaded here -->
                </div>
        </div>

    </div>
 
    <script>
        function listCustomers() {
            const searchValue = this.value || " ";

            // Create an AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'search_customers.php?search=' + searchValue, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Update the customer grid with the search results
                    document.getElementById('customer-table').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        listCustomers();
        document.getElementById('search-input').addEventListener('input', listCustomers);
    </script>
    
</body>
</html>