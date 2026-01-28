<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="customer_management.css" type="text/css">
</head>
<body>

<?php
include("../connection.php");

$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';

if ($searchQuery) {
    $query = "SELECT * FROM customers WHERE name LIKE '%$searchQuery%' AND  status = 1";
} else {
    $query = "SELECT * FROM customers WHERE status = 1";
}

$result = mysqli_query($conn, $query);

echo '
<div class="customer-list">
    <table class="customer-table">
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Customer Name</th>
                <th>E-mail</th>
                <th>Mobile no</th>
                <th>Joined Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';

if ($result && mysqli_num_rows($result) > 0) {

                
    while ($row = mysqli_fetch_assoc($result)) {
        // Correcting the image source generation by using echo
        echo '
        <tr>
            <td>' . $row['customer_id'] . '</td>
            <td>' . $row['name'] . '</td>
            <td>' . $row['email'] . '</td>
            <td>' . $row['mobile_number'] . '</td>
            <td>' . $row['created_at'] . '</td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="' . $row['customer_id'] . '">
                    <button style="color: white; width: 80px; background-color: red; height: 30px; font-weight: bold;" name="custdel" type="submit">Delete</button>
                </form>
            </td>
        </tr>';

    }

    echo '
                </tbody>
            </table>
        </div>';
} else {
    echo '<td colspan="6">No Customer details available.</td>';
}
?>



</body>
</html>
