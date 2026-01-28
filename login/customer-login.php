<?php
session_start(); // Start the session

include("../connection.php"); // Include your connection.php

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // query for fetching details from customers
    $query = "SELECT * FROM customers WHERE email = ? LIMIT 1";

    // prepare the SQL statement
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute(); // Corrected from ':' to ';'
    $result = $stmt->get_result();

    // check if customer exists
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // verify the password
        if (password_verify($password, $row['password'])) {
            // session
            $_SESSION['name'] = $row['name'];
            $_SESSION['id'] = $row['customer_id'];

            header("Location: ../customer/customer_dashboard.php"); // Corrected header syntax
            exit();
        } else {
            echo "<script>alert('Invalid password....Please try again..!!');</script>";
        }
    } else {
        echo "<script>alert('User not found. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fruit-cart Login</title>
    <link rel="stylesheet" type="text/css" href="customer-login.css">
</head>
<body>
    <div class="login_container">
        <form class="login_form" action="" method="post">
            <div class="logo-container">
                <img class="logo-fruitcart" src="../fruitcart-logo.png" alt="logo">
            </div>
            <h1>Customer Login</h1>
            <label for="username">E-mail:</label><br>
            <input class="text_input" type="text" name="email" required><br>

            <label for="password">Password:</label><br>
            <input class="text_input" type="password" id="password" name="password" required><br>

            <button class="login" type="submit" name="submit">Login</button>
            
            <a href="customer-registration.php">No account yet? click here to signup</a>
        </form>
    </div>
</body>
</html>
