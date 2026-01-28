<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="product_management.css" type="text/css">
</head>
<body>

<?php
include("../connection.php");

$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';

if ($searchQuery) {
    $query = "SELECT * FROM products WHERE product_name LIKE '%$searchQuery%' AND quantity_in_stock > 0 AND status = 1";
} else {
    $query = "SELECT * FROM products WHERE quantity_in_stock > 0 AND status = 1";
}


$result = mysqli_query($conn, $query);

echo '
<div class="product-list">
    <table class="product-table">
        <thead>
            <tr>
              <th>Product ID</th>
                <th>Product Name</th>
                <th>Price per Kg</th>
                <th>Quantity in Stock</th>
                <th>Low Stock Threshold</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';

if ($result && mysqli_num_rows($result) > 0) {

                
    while ($row = mysqli_fetch_assoc($result)) {
        // Correcting the image source generation by using echo
        echo '
        <tr>
            <td>' . ($row["product_id"]) . '</td>
            <td>' . ($row["product_name"]) . '</td>
            <td>' . ($row["price_per_kg"]) . '</td>
            <td>' . ($row["quantity_in_stock"]) . '</td>
            <td>' . ($row["low_stock_threshold"]) . '</td>
            <td><img src="../' . ($row["img"]) . '" width="50" height="50"></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="' . ($row["product_id"]) . '">
                    <button style="width:80px;background-color:red;" name="productdel" type="submit">Delete</button>
                </form>
                <form method="POST" action="edit_product.php" style="display:inline;">
                    <button style="width:80px;" name="prdedit" type="submit" value="' . ($row["product_id"]) . '">Edit</button>
                </form>
            </td>
        </tr>';


    }

    echo '
                </tbody>
            </table>
        </div>';
} else {
    echo '<td colspan="7">No products available.</td>';
}
?>



</body>
</html>
