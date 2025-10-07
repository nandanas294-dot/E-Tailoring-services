<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Billing Details Edit and Cancel Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        .color-box {
            width: 30px;
            height: 30px;
            border: 1px solid #ccc;
            display: inline-block;
            vertical-align: middle;
            margin-left: 5px;
        }
        .table-custom {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        .table-custom th, .table-custom td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table-custom th {
            background-color: #343a40; /* Dark background for header */
            color: white; /* White text for header */
        }

        .table-custom tr:nth-child(even) {
            background-color: #f8f9fa; /* Light gray for even rows */
        }

        .table-custom tr:hover {
            background-color: #e0f7fa; /* Light blue on hover */
        }

        .btn-custom {
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 0.9rem;
        }

        .btn-edit {
            background-color: #28a745; /* Green */
            color: white;
            border: none;
        }

        .btn-cancel {
            background-color: #dc3545; /* Red */
            color: white;
            border: none;
        }
        .form-container {
          background-color: #f8f9fa;
          padding: 20px;
          border-radius: 8px;
          margin-top: 20px;
          box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .payment-pending {
          background-color: #fff3cd; /* Light yellow */
          color: #856404; /* Darker yellow text */
        }
        .payment-success {
          background-color: #d4edda; /* Light green */
          color: #155724; /* Darker green text */
        }
        .payment-failed {
          background-color: #f8d7da; /* Light red */
          color: #721c24; /* Darker red text */
        }
        .payment-refund {
          background-color: #cce5ff; /* Light blue */
          color: #004085; /* Darker blue text */
        }
        .payment-cancelled {
          background-color: #e2e3e5; /* Light grey */
          color: #383d41; /* Darker grey text */
        }

    </style>
</head>

<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">BILLING DETAILS EDIT AND CANCEL PAGE</h1>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="billdas.php" class="text-decoration-none">← Back to Home Page</a>
        </div>
        <?php
        $con = mysqli_connect("localhost", "root", "", "billing");
        if (mysqli_connect_error()) {
            echo "failed to connect mysql" . mysqli_connect_error();
        }
        echo "<br>";
        echo "<center>";
        $sql1 = "SELECT * FROM bill";

        $results = mysqli_query($con, $sql1);
        echo "<table class='table-custom'>";
        echo "<thead><tr>";
        echo "<th>ORDER ID</th>";
        echo "<th>MATERIAL ID</th>";
        echo "<th>DATE</th>";
        echo "<th>TOTAL AMOUNT</th>";
        echo "<th>PENDING AMOUNT</th>";
        echo "<th>PAYMENT STATUS</th>";
        echo "<th>Actions</th>";
        echo "</tr></thead><tbody>";

        while ($row = mysqli_fetch_array($results)) {
            $paymentStatusClass = '';
            switch ($row['pay_stst']) {
                case 'Pending':
                    $paymentStatusClass = 'payment-pending';
                    break;
                case 'SuccessFul':
                    $paymentStatusClass = 'payment-success';
                    break;
                case 'Failed':
                    $paymentStatusClass = 'payment-failed';
                    break;
                case 'Refund':
                    $paymentStatusClass = 'payment-refund';
                    break;
                case 'Cancelled':
                    $paymentStatusClass = 'payment-cancelled';
                    break;
            }

            echo "<tr>";
            echo "<td>" . $row['order_id'] . "</td>";
            echo "<td>" . $row['mat_id'] . "</td>";
            echo "<td>" . $row['Date'] . "</td>";
            echo "<td>" . $row['total_amount'] . "</td>";
            echo "<td>" . $row['pending_amount'] . "</td>";
            echo "<td class='$paymentStatusClass'>" . $row['pay_stst'] . "</td>";
            echo "<td>";
            echo "<form method='post' style='display:inline;'>";
            echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
            echo "<button type='submit' name='edit' class='btn btn-custom btn-edit'>Edit</button>";
            echo "</form>";
            echo "&nbsp";
            echo "<form method='post' style='display:inline;'>";
            echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
            echo "<button type='submit' name='cancel' class='btn btn-custom btn-cancel'>Cancel</button>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";

        if (isset($_POST['cancel'])) {
            $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
            $sql2 = "DELETE FROM bill WHERE order_id='$order_id'";

            if (mysqli_query($con, $sql2)) {
                echo "<script>window.location.href=window.location.href;</script>";
            }
        }

        if (isset($_POST['edit'])) {
            $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
            $sql_edit = "SELECT * FROM bill WHERE order_id = '$order_id'";
            $edit_result = mysqli_query($con, $sql_edit);
            $edit_row = mysqli_fetch_assoc($edit_result);

            if ($edit_row) {
                ?>
                <div class="container form-container mt-5">
                    <h2>Edit Billing Details</h2>
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?php echo $edit_row['order_id']; ?>">
                        <div class="mb-3">
                            <label>Material ID:</label>
                            <input type="text" name="mat_id" class="form-control" value="<?php echo $edit_row['mat_id']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Date:</label>
                            <input type="date" name="Date" class="form-control" value="<?php echo $edit_row['Date']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Total Amount:</label>
                            <input type="number" name="total_amount" class="form-control" value="<?php echo $edit_row['total_amount']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Pending Amount:</label>
                            <input type="number" name="pending_amount" class="form-control" value="<?php echo $edit_row['pending_amount']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Payment Status:</label>
                            <select class="form-select" name="pay_stst">
                                <option value="Pending" <?php if ($edit_row['pay_stst'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="SuccessFul" <?php if ($edit_row['pay_stst'] == 'SuccessFul') echo 'selected'; ?>>SuccessFul</option>
                                <option value="Failed" <?php if ($edit_row['pay_stst'] == 'Failed') echo 'selected'; ?>>Failed</option>
                                <option value="Refund" <?php if ($edit_row['pay_stst'] == 'Refund') echo 'selected'; ?>>Refund</option>
                                <option value="Cancelled" <?php if ($edit_row['pay_stst'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" name="update" class="btn btn-success">Update</button>
                    </form>
                </div>
                <?php
            }
        }

        if (isset($_POST['update'])) {
            $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
            $mat_id = mysqli_real_escape_string($con, $_POST['mat_id']);
            $Date = mysqli_real_escape_string($con, $_POST['Date']);
            $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']);
            $pending_amount = mysqli_real_escape_string($con, $_POST['pending_amount']);
            $pay_stst = mysqli_real_escape_string($con, $_POST['pay_stst']);

            $sql3 = "UPDATE bill SET mat_id='$mat_id', Date='$Date', total_amount='$total_amount', pending_amount='$pending_amount', pay_stst='$pay_stst' WHERE order_id='$order_id'";
            if (mysqli_query($con, $sql3)) {
                echo "<script>window.location.href=window.location.href;</script>";
            }
        }
        ?>
    </div>
</body>
</html>