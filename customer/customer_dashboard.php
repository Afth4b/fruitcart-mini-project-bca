<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../login/customer_login.php"); // Redirect to login if session is not set
    exit;
}

$currentDateTime = date('Y-m-d H:i:s');

// Fetch customer details
$sql = "SELECT * FROM customers WHERE customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();

// Update customer details
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $customer_id = $_SESSION['id'];

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE customers SET name = ?, email = ?, mobile_number = ?, password = ? WHERE customer_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssssi", $name, $email, $phone, $hashed_password, $customer_id);
    } else {
        $update_sql = "UPDATE customers SET name = ?, email = ?, mobile_number = ? WHERE customer_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssi", $name, $email, $phone, $customer_id);
    }

    if ($update_stmt->execute()) {
        $_SESSION['name'] = $name;
        header("Location: cust-profile.php");
        exit;
    } else {
        echo "<script>alert('Error updating details: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="customer_dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>Customer Dashboard</title>
</head>
<body>
<div class="container">
    <header class="top">
        <div><img class="logo" src="../fruitcart-logo.png" alt="Fruit Cart Logo"></div>
        <div class="own-dash"><h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1></div>
        <p>Date & Time : <?php echo $currentDateTime; ?></p>
        <div>
            <button class="logout" onclick="window.location.href='../logout.php'">Logout</button>
        </div>
    </header>
</div>

<div class="navbar">
    <ul>
        <li><button class="navbar-button" onclick="showSection('home')">Home</button></li>
        <li><button class="navbar-button" onclick="showSection('profile')">Profile</button></li>
        <li><button class="navbar-button" onclick="showSection('about')">About</button></li>
    </ul>
</div>

<div class="content">
    <div class="home" id="home" style="display:none;">
        <form class="search-form" action="">
            <input type="text" class="search-bar" id="search-input" placeholder="Search product">
            <button class="cart-button" type="button" onclick="window.location.href='cart.php'">
                <img class="cart-image" src="../db/cart.svg" alt="View Cart"> View Cart
            </button>

        </form>
        <div class="product-grid" id="product-grid">
            <!-- Products will be dynamically loaded here -->
        </div>
    </div>

    <div id="profile" style="display:none;">
        <div class="profile">
            <div class="profile-pic">
                <img class="pro-pic" src="../db/propic.svg" alt="Profile Picture">
            </div>
            <div class="profile-details">
                <form method="POST" action="">
                    <label for="name">Name:</label><br>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required><br>

                    <label for="email">E-mail:</label><br>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required><br>

                    <label for="phone">Phone Number:</label><br>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($customer['mobile_number']); ?>" required><br>

                    <label for="password">Password:</label><br>
                    <input type="password" name="password" placeholder="Enter new password (leave blank to keep current password)"><br>

                    <button type="submit" name="update">Edit details</button>
                </form>
            </div>
        </div>
    </div>

    <div class="about" id="about" style="display:none;">
        <h1>About Fruit Cart</h1>
        <p>Welcome to Fruit Cart! We are dedicated to providing the freshest fruits at the best prices.</p>
        <ul>
            <li>Quality: We prioritize quality in every product we offer.</li>
            <li>Customer Satisfaction: Our customers are at the heart of everything we do.</li>
            <li>Community: We believe in giving back to the community that supports us.</li>
        </ul>
        <p>Contact us for any questions or feedback through our contact page.</p>
        <p>© 2024 Fruit Cart. All rights reserved.</p>
    </div>
</div>

<script>
    document.getElementById('search-input').addEventListener('input', listProducts);

    function showSection(section) {
        document.getElementById('home').style.display = 'none';
        document.getElementById('profile').style.display = 'none';
        document.getElementById('about').style.display = 'none';
        document.getElementById(section).style.display = 'block';
    }

    function listProducts() {
        const searchValue = document.getElementById('search-input').value;
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'customer-productSearch.php?search=' + encodeURIComponent(searchValue), true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                document.getElementById('product-grid').innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    }

    window.onload = function() {
        showSection('home');
        listProducts();
    };

    function addToCart(productId, productName, pricePerKg) {
    const quantity = document.getElementById('quantity-' + productId).value;

    if (quantity <= 0) {
        alert('Please enter a valid quantity');
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'save-to-cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            alert(`${productName} has been added to the cart.`);
        }
    };
    xhr.send(`productId=${productId}&quantity=${quantity}`);
    }


</script>
</body>
</html>
