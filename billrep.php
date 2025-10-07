<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing System Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@tailwindcss/browser@latest"></script>
    <style>
        /* Custom styles for the report */
        body {
            font-family: 'Inter', sans-serif;
        }
        .report-container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background-color: #f7fafc;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        }
        .report-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .report-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.5rem;
        }
        .report-date {
            font-size: 0.875rem;
            color: #6b7280;
        }
        .summary-section {
            margin-bottom: 2rem;
        }
        .summary-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 0.5rem;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        .summary-label {
            font-size: 1rem;
            color: #4b5563;
        }
        .summary-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
        }
        .details-section {
            margin-bottom: 2rem;
        }
        .details-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 0.5rem;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        }
        .details-table thead tr {
            background-color: #f0f4f8;
            color: #334155;
            text-align: left;
        }
        .details-table th, .details-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .details-table th {
            font-weight: 600;
        }
        .details-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        .details-table tbody tr:nth-child(even) {
            background-color: #f7fafc;
        }
        .total-section {
            text-align: right;
            font-size: 1.125rem;
            font-weight: 700;
            color: #1e293b;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="report-container">
        <header class="report-header">
            <h1 class="report-title">Billing System Report</h1>
            <p class="report-date">Date: <?php echo date("Y-m-d"); ?></p>
        </header>

        <section class="summary-section">
            <h2 class="summary-title">Summary</h2>
            <?php
            // Connect to the billing database
            $con = mysqli_connect("localhost", "root", "", "billing");
            if (mysqli_connect_error()) {
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                exit();
            }

            // Calculate summary values
            $total_bills_query = "SELECT COUNT(*) as total_bills FROM bill";
            $total_bills_result = mysqli_query($con, $total_bills_query);
            $total_bills_row = mysqli_fetch_assoc($total_bills_result);
            $total_bills = $total_bills_row['total_bills'];

            $total_revenue_query = "SELECT SUM(total_amount) as total_revenue FROM bill";
            $total_revenue_result = mysqli_query($con, $total_revenue_query);
            $total_revenue_row = mysqli_fetch_assoc($total_revenue_result);
            $total_revenue = $total_revenue_row['total_revenue'];

            $total_pending_amount_query = "SELECT SUM(pending_amount) as total_pending_amount FROM bill";
            $total_pending_amount_result = mysqli_query($con, $total_pending_amount_query);
            $total_pending_amount_row = mysqli_fetch_assoc($total_pending_amount_result);
            $total_pending_amount = $total_pending_amount_row['total_pending_amount'];

            $overall_balance_query = "SELECT SUM(overall_balance) as overall_balance FROM overall_balance";
            $overall_balance_result = mysqli_query($con, $overall_balance_query);
            $overall_balance_row = mysqli_fetch_assoc($overall_balance_result);
            $overall_balance = $overall_balance_row['overall_balance'];

            mysqli_close($con);
            ?>
            <div class="summary-item">
                <span class="summary-label">Total Bills:</span>
                <span class="summary-value"><?php echo $total_bills; ?></span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Total Revenue:</span>
                <span class="summary-value"><?php echo number_format($total_revenue, 2); ?></span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Total Pending Amount:</span>
                <span class="summary-value"><?php echo number_format($total_pending_amount, 2); ?></span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Overall Balance:</span>
                <span class="summary-value"><?php echo number_format($overall_balance, 2); ?></span>
            </div>
        </section>

        <section class="details-section">
            <h2 class="details-title">Billing Details</h2>
            <?php
            // Connect to the billing database
            $con = mysqli_connect("localhost", "root", "", "billing");
            if (mysqli_connect_error()) {
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                exit();
            }

            $sql = "SELECT b.order_id, m.mat_id, b.Date, b.total_amount, b.pending_amount, b.pay_stst
                    FROM bill b
                    JOIN materials.material m ON b.mat_id = m.mat_id
                    JOIN ORDER.ordering o ON b.order_id = o.order_id";
            $result = mysqli_query($con, $sql);
            ?>
            <table class="details-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Material ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Pending Amount</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['order_id'] . "</td>";
                            echo "<td>" . $row['mat_id'] . "</td>";
                            echo "<td>" . $row['Date'] . "</td>";
                            echo "<td>" . number_format($row['total_amount'], 2) . "</td>";
                            echo "<td>" . number_format($row['pending_amount'], 2) . "</td>";
                            echo "<td>" . $row['pay_stst'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No billing details found.</td></tr>";
                    }
                    mysqli_close($con);
                    ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
