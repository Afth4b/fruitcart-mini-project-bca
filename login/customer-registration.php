<?php
include("../connection.php");

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile_number = $_POST['mobile_number'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO customers (name, email, password, mobile_number) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $name, $email, $password, $mobile_number);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location.href = 'customer-login.php';</script>";
        exit();
    } else {
        $error_info = $stmt->error_info();
        echo "<script>alert('An error occurred: " . $error_info[2] . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration</title>
    <link rel="stylesheet" type="text/css" href="customer-registration.css">
</head>
<body>
    <div class="form_container">
        <h1>Customer Registration</h1>
        <form action="" method="post">
            <label for="name">Name:</label><br>
            <input class="text_input" type="text" id="name" name="name" required><br>

            <label for="email">E-mail:</label><br>
            <input class="text_input" type="email" id="email" name="email" required><br>

            <label for="mobile_number">Mobile Number:</label><br>
            <input class="text_input" type="number" id="mobile_number" name="mobile_number" required><br>

            <label for="password">Password:</label><br>
            <input class="text_input" type="password" id="password" name="password" required><br>

            <button type="submit" name="register">Register</button>
        </form>
    </div>
</body>
</html>