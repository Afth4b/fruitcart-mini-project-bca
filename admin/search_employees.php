<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="emp_management.css" type="text/css">
</head>
<body>

<?php
include("../connection.php");

$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';

if ($searchQuery) {
    $query = "SELECT * FROM employees WHERE name LIKE '%$searchQuery%' AND  status = 1";
} else {
    $query = "SELECT * FROM employees WHERE status = 1";
}

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    echo '
        <div class="employee-list">
            <table class="employee-table">
                <thead>
                    <tr>
                        <th>employee ID</th>
                        <th>employee Name</th>
                        <th>username</th>
                        <th>hire-date</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>';
                
    while ($row = mysqli_fetch_assoc($result)) {
        // Correcting the image source generation by using echo
        echo '
        <tr>
            <td>' . $row['employee_id'] . '</td>
            <td>' . $row['name'] . '</td>
            <td>' . $row['username'] . '</td>
            <td>' . $row['hire_date'] . '</td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="' . $row['employee_id'] . '">
                    <button style="width:80px;background-color: red" name="empdel" type="submit">Delete</button>
                </form>
                <form method="POST" action="edit_employee.php" style="display:inline;">
                    <button style="width:80px" name="empedit" type="submit" value="' . $row['employee_id'] . '">Edit</button>
                </form>
            </td>
        </tr>';

    }

    echo '
                </tbody>
            </table>
        </div>';
} else {
    echo '
        <div class="employee-list">
            <table class="employeet-table">
                <thead>
                    <tr>
                        <th>employee ID</th>
                        <th>employee Name</th>
                        <th>username</th>
                        <th>hire-date</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                <td colspan="5">No employee available.</td>';
}
?>



</body>
</html>
