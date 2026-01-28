    <?php
    include("../connection.php");

    if(isset($_POST['empedit'])){
        $id = $_POST['empedit']; // Get the employee ID from the form button value
        
        // Fetch employee details based on the ID
        $sql = "SELECT * FROM employees WHERE employee_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id); // 'i' is used for integer values
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            // Pre-fill the form with the current employee details
            $name = $row['name'];
            $username = $row['username'];
        } else {
            echo "<script>alert('Employee not found.');</script>";
            echo "<script>window.location.replace('emp_management.php');</script>";
            exit;
        }
    }

    // Handle form submission for updating employee details
    if(isset($_POST['update'])){
        $id = $_POST['employee_id']; // Hidden field for employee ID
        $name = $_POST['name'];
        $username = $_POST['username'];
        $new_password = $_POST['password']; // New password input

        // Validate the form fields
        if(empty($name) || empty($username)) {
            echo "<script>alert('All fields except password are required. Please fill out the form completely.');</script>";
        } else {
            // Prepare SQL for update
            $sql = "UPDATE employees SET name = ?, username = ? WHERE employee_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $name, $username, $id);
            
            // Execute the query to update name, username, and hire date
            if($stmt->execute()){
                // Check if a new password was entered
                if(!empty($new_password)){
                    // Hash the new password
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    // Prepare SQL to update the password
                    $sql_password = "UPDATE employees SET password = ? WHERE employee_id = ?";
                    $stmt_password = $conn->prepare($sql_password);
                    $stmt_password->bind_param("si", $hashed_password, $id);
                    
                    // Execute the query to update the password
                    if($stmt_password->execute()){
                        echo "<script>alert('Password updated successfully!');</script>";
                    } else {
                        echo "<script>alert('Error updating password: " . $stmt_password->error . "');</script>";
                    }
                }

                echo "<script>alert('Employee details updated successfully!');</script>";
                echo "<script>window.location.replace('emp_management.php');</script>";
            } else {
                echo "<script>alert('Error updating employee: " . $stmt->error . "');</script>";
            }
        }
    }

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="edit_employee.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
        <title>Edit Employee</title>
    </head>
    <body>
        <div class="container">
            <h1>Edit Employee</h1>
            <form method="POST" action="edit_employee.php">
                <input type="hidden" name="employee_id" value="<?php echo $id; ?>">
                
                <label for="name">Name:</label><br>
                <input type="text" name="name" value="<?php echo $name; ?>" required><br>

                <label for="username">Username:</label><br>
                <input type="text" name="username" value="<?php echo $username; ?>" required><br>

                <label for="password">New Password (Leave blank if not changing):</label><br>
                <input type="password" name="password"><br>

                <button type="submit" name="update">Update Employee</button>
            </form>
        </div>
    </body>
    </html>
