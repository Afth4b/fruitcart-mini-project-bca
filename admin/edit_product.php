<?php
include("../connection.php");

if (isset($_POST['prdedit'])) {
    $id = $_POST['prdedit']; // Get the product ID from the form button value

    // Fetch product details based on the ID
    $sql = "SELECT * FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); // 'i' is used for integer values
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Pre-fill the form with the current product details
        $product_name = $row['product_name'];
        $price_per_kg = $row['price_per_kg'];
        $quantity_in_stock = $row['quantity_in_stock'];
        $low_stock_threshold = $row['low_stock_threshold'];
        $image_path = $row['img'];
    } else {
        echo "<script>alert('Product not found.');</script>";
        echo "<script>window.location.replace('product_management.php');</script>";
        exit;
    }
}

// Handle form submission for updating product details
if (isset($_POST['update'])) {
    $id = $_POST['product_id']; // Hidden field for product ID
    $product_name = $_POST['product_name'];
    $price_per_kg = $_POST['price_per_kg'];
    $quantity_in_stock = $_POST['quantity_in_stock'];
    $low_stock_threshold = $_POST['low_stock_threshold'];

    // Handle image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $image_tmp = $_FILES['product_image']['tmp_name'];
        $image_name = $_FILES['product_image']['name'];
        $image_path = 'uploads/' . $image_name;

        // Move the uploaded file to the permanent location
        if (move_uploaded_file($image_tmp, $image_path)) {
            // Update product details with image
            $sql = "UPDATE products SET product_name = ?, price_per_kg = ?, quantity_in_stock = ?, low_stock_threshold = ?, img = ? WHERE product_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssissi", $product_name, $price_per_kg, $quantity_in_stock, $low_stock_threshold, $image_path, $id);
        } else {
            echo "<script>alert('Error moving image file');</script>";
        }
    } else {
        // Update product details without image
        $sql = "UPDATE products SET product_name = ?, price_per_kg = ?, quantity_in_stock = ?, low_stock_threshold = ? WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $product_name, $price_per_kg, $quantity_in_stock, $low_stock_threshold, $id);
    }

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Product details updated successfully!');</script>";
        echo "<script>window.location.replace('product_management.php');</script>";
    } else {
        echo "<script>alert('Error updating product: " . $stmt->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="edit_product.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>Edit Product</title>
</head>
<body>
    <div class="container">
        <h1>Edit Product</h1>
        <form method="POST" action="edit_product.php" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
            
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" value="<?php echo $product_name; ?>" required><br>

            <label for="price_per_kg">Price per Kg:</label>
            <input type="number" id="price_per_kg" name="price_per_kg" step="0.01" value="<?php echo $price_per_kg; ?>" required><br>

            <label for="quantity_in_stock">Quantity in Stock:</label>
            <input type="number" id="quantity_in_stock" name="quantity_in_stock" value="<?php echo $quantity_in_stock; ?>" required><br>

            <label for="low_stock_threshold">Low Stock Threshold:</label>
            <input type="number" id="low_stock_threshold" name="low_stock_threshold" value="<?php echo $low_stock_threshold; ?>"><br>

            <label for="product_image">Product Image:</label>
            <input class="browse" type="file" id="product_image" name="product_image" accept="image/*"><br>

            <button type="submit" name="update">Update Product</button>
        </form>
    </div>
</body>
</html>
