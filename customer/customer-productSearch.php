
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include("../connection.php");

    $searchQuery = $_GET['search'];

    if ($searchQuery) {
        $query = "SELECT * FROM products WHERE product_name LIKE '%$searchQuery%' AND quantity_in_stock > 0 AND status = 1";
    } else {
        $query = "SELECT * FROM products WHERE quantity_in_stock > 0 AND status =1";
    }

    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        echo '
            <div class="product-card">
                <img src="../' . $row['img'] . '" alt="Product Image" class="product-image">
                 
                <h3>' . $row['product_name'] . '</h3>
                <p>Price: ₹' . number_format($row['price_per_kg'], 2) . '/kg</p>
               
                <label for="quantity-' . $row['product_id'] . '">Quantity (kg):</label><br>
                <input type="number" class="quantity" id="quantity-' . $row['product_id'] . '" min="1" max="' . $row['quantity_in_stock'] . '">
                <button class="add-to-cart" onclick="addToCart(' . $row['product_id'] . ', \'' . $row['product_name'] . '\', ' . $row['price_per_kg'] . ')">Add to Cart</button>
            </div>';
    }


    ?>

<script>
    
</script>


</body>
</html>