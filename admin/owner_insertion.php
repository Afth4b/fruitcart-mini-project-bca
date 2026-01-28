<?php
include("../connection.php"); // Include the database connection file

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password

    // Prepare the SQL statement to insert the owner
    $stmt = $conn->prepare("INSERT INTO owners (name, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $username, $password);

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        echo "<script>alert('owner added successfully!');</script>";
    } else {
        echo "<script>alert('met with an error');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Owner</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f7e0; /* Light green background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form_container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        h1 {
            color: #226B22; /* Dark green for headings */
        }
        .text_input {
            width: calc(100% - 20px);
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #84c684; /* Green border for inputs */
            border-radius: 3px;
            font-size: 16px;
        }
        button[type="submit"] {
            background: linear-gradient(to bottom, #66bb6a, #2e7d32); /* Green gradient */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
        }
        button[type="submit"]:hover {
            background: linear-gradient(to bottom, #2e7d32, #66bb6a); /* Inverse hover effect */
        }
    </style>
</head>
<body>

    <div class="form_container">
        <h1>Add Owner</h1>
        <form action="" method="post">
            <label for="name">Name:</label><br>
            <input class="text_input" type="text" id="name" name="name" required><br>

            <label for="username">Username:</label><br>
            <input class="text_input" type="text" id="username" name="username" required><br>

            <label for="password">Password:</label><br>
            <input class="text_input" type="password" id="password" name="password" required><br>

            <button type="submit" name="submit">Add Owner</button>
        </form>
    </div>

</body>
</html>


