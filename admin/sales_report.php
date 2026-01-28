<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report</title>
    <link rel="stylesheet" href="sales_report.css">
</head>
<body>
    <div class="container">
        <div class="top">
            <div><img class="logo" src="../fruitcart-logo.png" alt="logo"></div>
            <div class="prd-dash"><h1>Sales Report</h1></div>
            <div>
                <button class="back" onclick="window.location.href='owner_dashboard.php'">Back</button>
            </div>
        </div>

        <nav class="navbar">
            <button class="nav-btn" id="overallTab">Overall Report</button>
            <button class="nav-btn" id="productWiseTab">Product Wise Report</button>
        </nav>      

        <div class="report-form">
            <!-- Overall Report Form -->
            <div id="overallReportForm" class="report-section">
                <h2>Generate Overall Sales Report</h2>
                <form method="POST" action="generate_report.php">
                    <label for="start_date">Start Date:</label>
                    <input type="date" id="start_date" name="start_date" required><br>

                    <label for="end_date">End Date:</label>
                    <input type="date" id="end_date" name="end_date" required><br>

                    <input type="hidden" name="report_type" value="overall">
                    <button type="submit">Generate Report</button>
                </form>
            </div>

            <!-- Product-wise Report Form -->
            <div id="productWiseReportForm" class="report-section" style="display:none;">
                <h2>Generate Product-wise Sales Report</h2>
                <form method="POST" action="generate_report.php">
                    <label for="start_date_product">Start Date:</label>
                    <input type="date" id="start_date_product" name="start_date" required><br>

                    <label for="end_date_product">End Date:</label>
                    <input type="date" id="end_date_product" name="end_date" required><br>

                    <label for="product_id">Product:</label>
                    <select name="product_id" id="product_id" required>
                    <?php
                    // Fetch product list from the database
                    require_once '../connection.php'; // Ensure this file establishes the database connection

                    $productOptions = '';
                    $query = "SELECT product_id, product_name FROM products WHERE status = '1'";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $productOptions .= "<option value='{$row['product_id']}'>{$row['product_name']}</option>";
                        }
                    } else {
                        $productOptions = "<option value=''>No Products Available</option>";
                    }

                    echo $productOptions;
                    ?>
                </select><br>


                    <input type="hidden" name="report_type" value="product-wise">
                    <button type="submit">Generate Report</button>
                </form>
            </div>
        </div>

        <div id="reportOutput" class="report-output">
            <!-- Reports will be displayed here -->
        </div>

        <div id="feedbackMessage" class="feedback-message">
            <!-- Error or success messages will appear here -->
        </div>
    </div>

    <script>
        // Switching between Overall and Product-wise Report Forms
        document.getElementById('overallTab').addEventListener('click', function() {
            document.getElementById('overallReportForm').style.display = 'block';
            document.getElementById('productWiseReportForm').style.display = 'none';
        });

        document.getElementById('productWiseTab').addEventListener('click', function() {
            document.getElementById('productWiseReportForm').style.display = 'block';
            document.getElementById('overallReportForm').style.display = 'none';
        });
    </script>
</body>
</html>
