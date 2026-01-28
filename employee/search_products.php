<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="product_table.css" type="text/css">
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

if ($result && mysqli_num_rows($result) > 0) {
    echo '
        <div class="product-card">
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
                
    while ($row = mysqli_fetch_assoc($result)) {
        // Correcting the image source generation by using echo
        echo '
            <tr>
                <td>' . $row['product_id'] . '</td>
                <td>' . $row['product_name'] . '</td>
                <td>' . $row['price_per_kg'] . '</td>
                <td>' . $row['quantity_in_stock'] . '</td>
                <td>' . $row['low_stock_threshold'] . '</td>
                <td><img src="../' . $row['img'] . '" width="50" height="50"></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input 
                            placeholder="Quantity" 
                            style="width: 80px; height: 30px; border: 1px solid green;" 
                            type="number" 
                            name="quantity" 
                            id="quantity-' . $row['product_id'] . '" 
                            min="1" 
                            max="' . $row['quantity_in_stock'] . '">
                        <button 
                            style="width:80px; background-color: #4aad4e;" 
                            type="button" 
                            onclick="addToBill(' . $row['product_id'] . ', \'' . $row['product_name'] . '\', ' . $row['price_per_kg'] . ')">
                            Add item
                        </button>
                    </form>
                </td>
            </tr>';
    }

    echo '
                </tbody>
            </table>
        </div>';
} else {
    echo "<p>No products available</p>";
}
?>

<script>
    function addToBill(productId, productName, pricePerKg) {
        const quantityInput = document.getElementById("quantity-" + productId);
        const quantity = quantityInput ? quantityInput.value : 0;

        if (quantity <= 0) {
            alert("Please enter a valid quantity.");
            return;
        }

        alert("Added " + productName + " to the bill with quantity: " + quantity);
        // Additional logic to add item to bill can be implemented here
    }
</script>

</body>
</html>
