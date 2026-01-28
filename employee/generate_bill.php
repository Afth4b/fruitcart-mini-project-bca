<?php
if (isset($_GET['total'])) {
    $total_price = $_GET['total'];
} else {
    $total_price = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Summary</title>
</head>
<body>

<h1>Bill Generated</h1>
<p>Total Amount: ₹<?php echo number_format($total_price, 2); ?></p>

<!-- Add print functionality if needed -->
<button onclick="window.print()">Print Bill</button>

</body>
</html>
