<?php
// Start the session
session_start();
include("../connection.php"); // Include database connection

// Check if bill data is received
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bill_data'])) {
    // Decode the JSON data from the POST request
    $billData = json_decode($_POST['bill_data'], true);
    $customerName = $_POST['customer_name'] ?? 'Unknown';
    $mobileNumber = $_POST['mobile_number'] ?? 'Unknown';

    // Fetch employee name using the session's employee_id
    $employeeId = $_SESSION['employee_id']; // Assuming employee_id is stored in the session
    $employeeName = "Unknown Employee"; // Default value in case the query fails

    $employeeQuery = "SELECT name FROM employees WHERE employee_id = ?";
    $stmt = $conn->prepare($employeeQuery);
    $stmt->bind_param("i", $employeeId);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $employeeName = $row['name'];
        }
    }
    $stmt->close();

    // Calculate total amount
    $totalAmount = 0;
    foreach ($billData as $item) {
        $totalAmount += $item['total_price'];
    }

    // Insert the bill into the `sales` table
    $saleType = "manual"; // Sale type for manually generated bills

    $insertSaleQuery = "INSERT INTO sales (customer_name, mobile_number, total_amount, employee_id) 
                        VALUES (?, ?,?, ?)";
    $stmt = $conn->prepare($insertSaleQuery);
    $stmt->bind_param("ssdi", $customerName, $mobileNumber, $totalAmount, $employeeId);

    if ($stmt->execute()) {
        $saleId = $stmt->insert_id; // Get the sale ID for the inserted bill

        // Insert each item into the `sales_details` table
        foreach ($billData as $item) {
            $productId = $item['product_id'];
            $quantity = $item['quantity'];
            $totalPrice = $item['total_price'];

            $insertSaleDetailsQuery = "INSERT INTO sales_details (sale_id, product_id, quantity, total_price) 
                                       VALUES (?, ?, ?, ?)";
            $detailsStmt = $conn->prepare($insertSaleDetailsQuery);
            $detailsStmt->bind_param("iiid", $saleId, $productId, $quantity, $totalPrice);
            $detailsStmt->execute();

            // Update product stock
            $updateStockQuery = "UPDATE products SET quantity_in_stock = quantity_in_stock - ? WHERE product_id = ?";
            $updateStmt = $conn->prepare($updateStockQuery);
            $updateStmt->bind_param("ii", $quantity, $productId);
            $updateStmt->execute();
        }

        // Display success message
        
    }
    $stmt->close();
} else {
    // Redirect if the required data is not provided
    header("Location: employee_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bill.css">
    <title>Bill Receipt</title>
</head>
<body>
<div style="text-align: right; margin-top: 10px; margin-right: 20px;">
<a href="employee_dashboard.php?refresh=true" style="background-color: #4CAF50; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold;">Back</a>

    </div>
    <div id="printid">
        <h1 style="text-align: center;">Fruit Cart Billing System</h1>
        <h2 style="text-align: center;">Bill Receipt</h2>
        <div style="margin-bottom: 20px;">
            <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($customerName); ?></p>
            <p><strong>Mobile Number:</strong> <?php echo htmlspecialchars($mobileNumber); ?></p>
            <p><strong>Employee Name:</strong> <?php echo htmlspecialchars($employeeName); ?></p>
        </div>
        <table border="1" style="width: 100%; border-collapse: collapse; text-align: center;">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price per Kg</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($billData as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_id']); ?></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>₹<?php echo htmlspecialchars($item['price_per_kg']); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td>₹<?php echo htmlspecialchars($item['total_price']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3 style="text-align: right; margin-top: 20px;">Total Amount: ₹<?php echo number_format($totalAmount, 2); ?></h3>
    </div>
    <button onclick="printDiv('printid')" style="margin-top: 20px;">Print Bill</button>
    <?php if (isset($successMessage)): ?>
        <p style="color: green; text-align: center;"><?php echo $successMessage; ?></p>
    <?php elseif (isset($errorMessage)): ?>
        <p style="color: red; text-align: center;"><?php echo $errorMessage; ?></p>
    <?php endif; ?>
</body>
<script>
    function printDiv(divId) {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF();

        html2canvas(document.getElementById(divId), { scale: 2 }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const imgWidth = 190;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;

            pdf.addImage(imgData, 'PNG', 10, 10, imgWidth, imgHeight);
            pdf.save("GeneratedBill.pdf");
        });
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</html>
