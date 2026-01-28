<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cart.css">
    <title>Your Cart</title>
</head>
<body>
    <div class="cart-container">
        <?php
        session_start();
        include("../connection.php");

        // Product from cart deletion
        if (isset($_POST['productDel'])) {  
            $id = $_POST['id'];
            if (!empty($id)) {
                $sql = "DELETE FROM customer_cart WHERE product_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    echo "<script>alert('Product deleted successfully!'); window.location.href = 'cart.php';</script>";
                } else {
                    echo "<script>alert('Error deleting product: " . $stmt->error . "');</script>";
                }
            }
        }

        // Handle Cart Submission
        if (isset($_POST['submitCart'])) {
            $customer_id = $_SESSION['id'];
            // Update cart status to 'Submitted' (You may want to insert this into a sales/orders table as well)
            $sql = "UPDATE customer_cart SET status = 'pending' WHERE customer_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $customer_id);
            if ($stmt->execute()) {
                echo "<script>alert('Cart submitted successfully!'); window.location.href = '../customer/customer_dashboard.php';</script>";
            } else {
                echo "<script>alert('Error submitting cart: " . $stmt->error . "');</script>";
            }
        }

        if (!isset($_SESSION['id'])) {
            header("Location: ../login/customer_login.php");
            exit;
        }

        // Handle Quantity Update
        if (isset($_POST['updateQuantity'])) {
            $newQuantity = $_POST['newQuantity'];
            $productId = $_POST['productId'];

            if (isset($_SESSION['id']) && !empty($newQuantity) && !empty($productId)) {
                $customer_id = $_SESSION['id'];
                $sql = "UPDATE customer_cart SET quantity = ? WHERE customer_id = ? AND product_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iii", $newQuantity, $customer_id, $productId);

                if ($stmt->execute()) {
                    echo "<script>alert('Quantity updated successfully!'); window.location.href = 'cart.php';</script>";
                } else {
                    echo "<script>alert('Error updating quantity: " . $stmt->error . "');</script>";
                }
            }
        }


        // Fetch cart items from the database
        $sql = "SELECT c.product_id, c.product_name, c.quantity, p.price_per_kg, (c.quantity * p.price_per_kg) AS total_price 
        FROM customer_cart AS c
        JOIN products AS p ON c.product_id = p.product_id
        WHERE c.customer_id = ? AND c.status = 'Pending'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_SESSION['id']);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the cart is empty
        if ($result->num_rows === 0) {
            echo "<p class='empty-cart'>Your cart is empty.</p>";
            exit;
        }

        // Display cart items
        echo "<h2 class='cart-title'>Your Cart</h2>";
        echo "<table class='cart-table'>";
        echo "<tr><th>Product ID</th><th>Product</th><th>Quantity</th><th>Price (₹/kg)</th><th>Total Price (₹)</th><th>Actions</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
        <td>{$row['product_id']}</td>
        <td class='product-name'>{$row['product_name']}</td>
        <td class='quantity'>
            <form method='POST' style='display:inline;'>
                <input type='number' name='newQuantity' value='{$row['quantity']}' min='1' required>
                <input type='hidden' name='productId' value='{$row['product_id']}'>
                <button type='submit' name='updateQuantity' class='update-btn'>Update</button>
            </form>
        </td>
        <td class='price'>₹{$row['price_per_kg']}</td>
        <td class='total-price'>₹" . number_format($row['total_price'], 2) . "</td>
        <td class='actions'>
            <button class='update-btn' onclick=\"updateQuantity({$row['product_id']})\">Update</button>
            <form method='POST' style='display:inline;'>
                <input type='hidden' name='id' value='{$row['product_id']}'>
                <button class='remove-btn' name='productDel' type='submit'>Remove</button>
            </form>
        </td>
    </tr>";

        }
        echo "</table>";
        ?>

        <!-- Back Button -->
        <div class="cart-actions">

        <button class="backBtn" name="back" type="submit" onclick="window.location.href='../customer/customer_dashboard.php'">Back</button>

            <!-- Submit Cart Button -->
            <form method="POST" style="display:inline;">
                <button class="submit-btn" name="submitCart" type="submit">Submit Cart</button>
            </form>
        </div>
    </div>
</body>
</html>
