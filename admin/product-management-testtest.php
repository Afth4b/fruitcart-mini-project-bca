<?php
session_start(); // Start the session
include("../connection.php");

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
}

// Product insertion
if (isset($_POST['add'])) {
    // Retrieve form data
    $product_name = $_POST['product_name'];
    $price_per_kg = $_POST['price_per_kg'];
    $quantity_in_stock = $_POST['quantity_in_stock'];
    $low_stock_threshold = $_POST['low_stock_threshold'];

    // Handle image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $image_tmp = $_FILES['product_image']['tmp_name'];
        $image_name = basename($_FILES['product_image']['name']); // Get the image file name
        // Get the directory of the current file
$currentDir = dirname(__FILE__);

// Define the uploads directory as an absolute path
$uploads_dir = $currentDir . '/../uploads';

// Create the uploads directory if it doesn't exist
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0755, true);
}

$image_path = $uploads_dir . '/' . $image_name; // Full path to save the image

// Move the uploaded file to the 'uploads' directory
if (move_uploaded_file($image_tmp, $image_path)) {
    // Store only the relative path in the database
    $image_relative_path = 'uploads/' . $image_name;

    // Insert product data into the database
    $sql = "INSERT INTO products (product_name, price_per_kg, quantity_in_stock, low_stock_threshold, img)
            VALUES (?, ?, ?, ?, ?)";

    // Prepare the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $product_name, $price_per_kg, $quantity_in_stock, $low_stock_threshold, $image_relative_path);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!');</script>";
    } else {
        echo "<script>alert('Error adding product: " . $stmt->error . "');</script>";
    }
} else {
    echo "<script>alert('Error moving image file');</script>";
}
    } else {
        echo "<script>alert('Error uploading image');</script>";
    }
}

// Product deletion
if (isset($_POST['productdel'])) {
    $id = $_POST['id'];
    if (!empty($id)) {
        $sql = "UPDATE products SET status = 0 WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<script>alert('Product deleted successfully!');</script>";
            echo "<script>window.location.replace('product_management.php');</script>";
        } else {
            echo "<script>alert('Error deleting product');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link rel="stylesheet" href="product_management.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="top">
            <div><img class="logo" src="../fruitcart-logo.png" alt="logo"></div>
            <div class="prd-dash"><h1>Product Management</h1></div>
            <div>
                <button class="back" onclick="window.location.href='owner_dashboard.php'">Back</button>
            </div>
        </div>

        <div class="navbar">
            <button class="emp_button" id="addProduct">Add Product</button>
            <button class="emp_button" id="searchProduct">Search Product</button>
        </div>

        <div class="content">

        <?php
            // Display products
            if (isset($_POST['search'])) {
                $search_term = $_POST['search_term'];

                // Search query for product name or ID
                $sql = "SELECT * FROM products WHERE quantity_in_stock > 0 AND status = 1 AND product_name LIKE ?";
                $stmt = $conn->prepare($sql);
                $search_term_wildcard = '%' . $search_term . '%';
                $stmt->bind_param("s", $search_term_wildcard); // 's' for string
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                // Display all products if no search is done
                $sql = "SELECT * FROM products WHERE quantity_in_stock > 0 AND status = 1";
                $result = mysqli_query($conn, $sql);
            }
        ?>

            <div class="table-section">
                <!-- products table -->
                <h2>Product List</h2>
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
                    <tbody>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['product_id']}</td>
                <td>{$row['product_name']}</td>
                <td>{$row['price_per_kg']}</td>
                <td>{$row['quantity_in_stock']}</td>
                <td>{$row['low_stock_threshold']}</td>
                <td><img src=\"../{$row['img']}\" width='50' height='50'></td>

                
                <td>
                    <form method='POST' style='display:inline;'>
                        <input type='hidden' name='id' value=\"{$row['product_id']}\">
                        <button style='width:80px;background-color:red;' name='productdel' type='submit'>Delete</button>
                    </form>
                    <form method='POST' action='edit_product.php' style='display:inline;'>
                        <button style='width:80px;' name='prdedit' type='submit' value=\"{$row['product_id']}\">Edit</button>
                    </form>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No products available</td></tr>";
    }
    ?>
</tbody>
                </table>
            </div>

            <div class="forms">
                <!-- Add product form -->
                <div id="productAdd" class="form-section" style="display:none;">
                    <h2>Add New Product</h2>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <label for="product_name">Product Name:</label>
                        <input type="text" id="product_name" name="product_name" required><br>

                        <label for="price_per_kg">Price per Kg:</label>
                        <input type="number" id="price_per_kg" name="price_per_kg" step="0.01" required><br>

                        <label for="quantity_in_stock">Quantity in Stock:</label>
                        <input type="number" id="quantity_in_stock" name="quantity_in_stock" required><br>

                        <label for="low_stock_threshold">Low Stock Threshold:</label>
                        <input type="number" id="low_stock_threshold" name="low_stock_threshold"><br>

                        <label for="product_image">Product Image:</label>
                        <input class="browse" type="file" id="product_image" name="product_image" accept="image/*" required><br>

                        <button type="submit" name="add">Add Product</button>
                    </form>
                </div>

                <!-- Search product form -->
                <div id="productSearch" class="form-section" style="display:none;">
                    <h2>Search Product</h2>
                    <form action="" method="POST">
                        <label for="search_term">Product Name or ID:</label>
                        <input type="text" id="search_term" name="search_term" ><br>
                        <button type="submit" name="search">Search Product</button>
                        <button type="submit" name="display_all">Display All</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle between add and search product forms
        document.getElementById('addProduct').onclick = function() {
            document.getElementById('productAdd').style.display = 'block';
            document.getElementById('productSearch').style.display = 'none';
        };

        document.getElementById('searchProduct').onclick = function() {
            document.getElementById('productSearch').style.display = 'block';
            document.getElementById('productAdd').style.display = 'none';
        };
    </script>
</body>
</html>
