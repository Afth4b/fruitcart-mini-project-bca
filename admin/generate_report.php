<?php
require_once '../connection.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportType = $_POST['report_type'];
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];

    echo "<div style='display: flex; justify-content: space-between; align-items: center; padding: 20px; margin: 2px; box-shadow: 5px 5px 14px rgb(34, 139, 34);'>
    <div><img src='../fruitcart-logo.png'  style='width: 85px;'></div>
    <div style='color:rgb(34, 139, 34); display: flex; align-items: center;'><h1>Sales Report</h1></div>
    <div>
        <button style='background: linear-gradient(to bottom, #66bb6a, rgb(34, 139, 34)); color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; font-size: 15px;' 
                onclick='window.location.href=\"sales_report.php\"'>Back</button>
    </div>
    </div>";

    

    if ($reportType === 'overall') {
        // Generate Overall Report
        $query = "SELECT customer_name, mobile_number, total_amount, sale_date 
                  FROM sales 
                  WHERE sale_date BETWEEN ? AND ? 
                  ORDER BY sale_date ASC";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<h2 style='color:rgb(34, 139, 34);'>Overall Sales Report</h2>";
            echo "<table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>
                    <thead>
                        <tr style='background-color: #f4f4f4;'>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Customer Name</th>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Mobile Number</th>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Total Amount</th>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Sale Date</th>
                        </tr>
                    </thead>
                    <tbody>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['customer_name']}</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['mobile_number']}</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['total_amount']}</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['sale_date']}</td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>No records found for the selected date range.</p>";
        }

        $stmt->close();
    } elseif ($reportType === 'product-wise') {
        // Generate Product-wise Report
        $productId = $_POST['product_id'];
        $query = "SELECT p.product_name, sd.quantity, sd.total_price, s.sale_date 
                  FROM sales_details sd 
                  INNER JOIN products p ON sd.product_id = p.product_id
                  INNER JOIN sales s ON sd.sale_id = s.sale_id
                  WHERE sd.product_id = ? AND s.sale_date BETWEEN ? AND ? 
                  ORDER BY s.sale_date ASC";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("iss", $productId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<h2>Product-wise Sales Report</h2>";
            echo "<table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>
                    <thead>
                        <tr style='background-color: #f4f4f4;'>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Product Name</th>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Quantity Sold</th>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Total Price</th>
                            <th style='padding: 10px; border: 1px solid #ddd;'>Sale Date</th>
                        </tr>
                    </thead>
                    <tbody>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['product_name']}</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['quantity']}</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['total_price']}</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$row['sale_date']}</td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>No records found for the selected date range and product.</p>";
        }

        $stmt->close();
    } else {
        echo "Invalid report type selected.";
    }

    // Print Button
    echo "
    <button style='margin-top: 20px; padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;' 
            onclick='window.print()'>Print Report</button>";
} else {
    echo "<p>Invalid request method.</p>";
}

$conn->close();
?>
