<?php

include("../connection.php"); 

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role']; // Get the selected role (owner or employee)

    // Determine the query based on the role
    if ($role == 'owner') {
        // If the role is owner, check the owners table
        $query = "SELECT * FROM owners WHERE username = ? LIMIT 1";
    } else {
        // If the role is employee, check the employees table
        $query = "SELECT * FROM employees WHERE username = ? LIMIT 1";
    }

    // Prepare the SQL statement
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        
        // Verify the password
        if (password_verify($password, $row['password'])) {
            // Start session and set session variables
            session_start();
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            // If the role is employee, set employee_id in the session
            if ($role == 'employee') {
                $_SESSION['employee_id'] = $row['employee_id']; // Store employee_id from the database
            }

            // Redirect based on role
            if ($role == 'owner') {
                header("Location: ../admin/owner_dashboard.php");
                exit();
            } else {
                header("Location: ../employee/employee_dashboard.php");
                exit();
            }
        } else {
            echo "<script>alert('Invalid Password. Please try again.');</script>";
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
    <link rel="stylesheet" type="text/css" href="shop-login.css">
</head>
<body>
    <div class="login_container">
        <form class="login_form" action="" method="post">
            <div class="logo-container">
                <img class="logo-fruitcart" src="../fruitcart-logo.png" alt="logo">
            </div>
            <h1>Login</h1>
            <label for="username">User name:</label><br>
            <input class="text_input" type="text" id="username" name="username" required><br>

            <label for="password">Password:</label><br>
            <input class="text_input" type="password" id="password" name="password" required><br>

            <label for="role">Select Role:</label><br>
            <select class="text_input" name="role" id="role" required>
                <option value="owner">Owner</option>
                <option value="employee">Employee</option>
            </select><br>

            <button type="submit" name="submit">Login</button>
        </form>
    </div>
</body>
</html>
