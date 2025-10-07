<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Billing Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-secondary">

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 shadow-sm rounded">
                    <center><h1 class="mb-4">Payment and Billing details</h1></center>

                    <form method="post">
                        <div class="mb-3">
                            <label for="order-id" class="form-label">Order ID</label>
                            <select class="form-select" id="order-id" name="order_id" required>
                                <option value="">Select Order ID</option>
                                <?php
                                $con = mysqli_connect("localhost", "root", "", "ORDER");
                                if (mysqli_connect_error()) {
                                    echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                } else {
                                    $order_query = "SELECT order_id FROM ordering";
                                    $order_result = mysqli_query($con, $order_query);
                                    while ($order_row = mysqli_fetch_assoc($order_result)) {
                                        echo "<option value='" . $order_row['order_id'] . "'>" . $order_row['order_id'] . "</option>";
                                    }
                                    mysqli_close($con);
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="Material-id" class="form-label">Material ID</label>
                            <select class="form-select" id="Material-id" name="mat_id" required>
                                <option value="">Select Material ID</option>
                                <?php
                                $con = mysqli_connect("localhost", "root", "", "Materials");
                                if (mysqli_connect_error()) {
                                    echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                } else {
                                    $mat_query = "SELECT mat_id FROM Material";
                                    $mat_result = mysqli_query($con, $mat_query);
                                    while ($mat_row = mysqli_fetch_assoc($mat_result)) {
                                        echo "<option value='" . $mat_row['mat_id'] . "'>" . $mat_row['mat_id'] . "</option>";
                                    }
                                    mysqli_close($con);
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="Date" class="form-label">Date*</label>
                            <input type="date" class="form-control" id="Date" name="Date" placeholder="Enter Date" required>
                        </div>
                        <div class="mb-3">
                            <label for="total-amount" class="form-label">Total Amount*</label>
                            <input type="number" class="form-control" id="total-amount" name="total_amount" placeholder="Enter Total Amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="paid-amount" class="form-label">Paid Amount*</label>
                            <input type="number" class="form-control" id="paid-amount" name="paid_amount" placeholder="Enter Paid Amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="pay-stst" class="form-label">Payment Status*</label>
                            <select class="form-select" id="pay-stst" name="pay_stst" required>
                                <option value="Select Payment status">Select payment status</option>
                                <option value="Pending">Pending</option>
                                <option value="SuccessFul">SuccessFul</option>
                                <option value="Failed">Failed</option>
                                <option value="Refund">Refund</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary" name="btn1">Submit Billing</button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="billdas.php" class="text-decoration-none">← Back to Home Page</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    $con = mysqli_connect("localhost", "root", "", "billing");
    if (mysqli_connect_error()) {
        echo "Failed to connect mysql" . mysqli_connect_errno();
    }

    if (isset($_POST['btn1'])) {
        $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
        $mat_id = mysqli_real_escape_string($con, $_POST['mat_id']);
        $Date = mysqli_real_escape_string($con, $_POST['Date']);
        $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']);
        $paid_amount = mysqli_real_escape_string($con, $_POST['paid_amount']);
        $pay_stst = mysqli_real_escape_string($con, $_POST['pay_stst']);

        // Calculate pending/advance amount
        $pending_amount = $total_amount - $paid_amount;

        $sql1 = "INSERT INTO bill VALUES ('$order_id', '$mat_id', '$Date', '$total_amount', '$pending_amount', '$pay_stst')";

        if (mysqli_query($con, $sql1)) {
            // Calculate overall balance
             $balance_query = "SELECT overall_balance FROM overall_balance WHERE order_id = '$order_id'";
            $balance_result = mysqli_query($con, $balance_query);
            if(mysqli_num_rows($balance_result) > 0){
                $balance_row = mysqli_fetch_assoc($balance_result);
                $current_balance = $balance_row['overall_balance'];
                $new_balance = $current_balance + $pending_amount;
                $update_balance_query = "UPDATE overall_balance SET overall_balance = '$new_balance' WHERE order_id = '$order_id'";
                mysqli_query($con, $update_balance_query);
            } else {
                $new_balance = $pending_amount;
                $insert_balance_query = "INSERT INTO overall_balance (order_id, overall_balance) VALUES ('$order_id', '$pending_amount')";
                mysqli_query($con, $insert_balance_query);
            }
            echo "Record Inserted. Pending/Advance amount is: $pending_amount . Overall balance is: $new_balance'";
        } else {
            echo "Error: " . mysqli_error($con) . "')";
        }
        mysqli_close($con);
    }
    ?>
</body>
</html>