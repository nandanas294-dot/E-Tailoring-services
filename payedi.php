<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Details Edit and Cancel Page</title>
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

        /* Example colors for payment types */
        .payment-type-cash {
            background-color: #d1ecf1; /* Light cyan */
            color: #0c5460;
        }
        .payment-type-card {
            background-color: #cce5ff; /* Light blue */
            color: #004085;
        }
        .payment-type-online {
            background-color: #d4edda; /* Light green */
            color: #155724;
        }
        .payment-type-cheque {
            background-color: #f8d7da; /* Light red */
            color: #721c24;
        }
    </style>
</head>

<body>
    <h1><center>PAYMENT DETAILS EDIT AND CANCEL PAGE</center></h1>
    <div class="d-flex justify-content-between align-items-center">
        <a href="ordedas.php" class="text-decoration-none">← Back to Home Page</a>
    </div>
    <?php
    $con = mysqli_connect("localhost", "root", "", "payment");
    if (mysqli_connect_error()) {
        echo "failed to connect mysql" . mysqli_connect_error();
    }
    echo "<br>";
    echo "<center>";
    $sql1 = "select * from payments";

    $results = mysqli_query($con, $sql1);
    echo "<table class='table-custom'>";
    echo "<thead><tr>";
    echo "<th>PAY ID</th>";
    echo "<th>PAY TYPE</th>";
    echo "<th>QUANTITY</th>";
    echo "<th>PRICE</th>";
    echo "<th>TOTAL</th>";
    echo "<th>Actions</th>";
    echo "</tr></thead><tbody>";

    while ($row = mysqli_fetch_array($results)) {
        $paymentTypeClass = '';
        switch (strtolower($row[1])) {
            case 'cash':
                $paymentTypeClass = 'payment-type-cash';
                break;
            case 'card':
                $paymentTypeClass = 'payment-type-card';
                break;
            case 'online':
                $paymentTypeClass = 'payment-type-online';
                break;
            case 'cheque':
                $paymentTypeClass = 'payment-type-cheque';
                break;
            default:
                $paymentTypeClass = ''; // No class for unknown types
                break;
        }

        echo "<tr>";
        echo "<td>" . $row[0] . "</td>";
        echo "<td class='$paymentTypeClass'>" . $row[1] . "</td>";
        echo "<td>" . $row[2] . "</td>";
        echo "<td>" . $row[3] . "</td>";
        echo "<td>" . $row[4] . "</td>";
        echo "<td>";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='pay_id' value='" . $row[0] . "'>";
        echo "<button type='submit' name='edit' class='btn btn-custom btn-edit'>Edit</button>";
        echo "</form>";
        echo "&nbsp";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='pay_id' value='" . $row[0] . "'>";
        echo "<button type='submit' name='cancel' class='btn btn-custom btn-cancel'>Cancel</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";

    if (isset($_POST['cancel'])) {
        $pay_id = mysqli_real_escape_string($con, $_POST['pay_id']);
        $sql2 = "delete from payments where pay_id='$pay_id'";

        if (mysqli_query($con, $sql2)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }

    if (isset($_POST['edit'])) {
        $pay_id = mysqli_real_escape_string($con, $_POST['pay_id']);
        $sql_edit = "SELECT * FROM payments WHERE pay_id = '$pay_id'";
        $edit_result = mysqli_query($con, $sql_edit);
        $edit_row = mysqli_fetch_assoc($edit_result);

        if ($edit_row) {
            ?>
            <div class="container form-container mt-5">
                <h2>Edit Payment</h2>
                <form method="post">
                    <input type="hidden" name="pay_id" value="<?php echo $edit_row['pay_id']; ?>">
                    <div class="mb-3">
                        <label>PAY TYPE:</label>
                        <input type="text" name="pay_type" class="form-control" value="<?php echo $edit_row['pay_type']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>QUANTITY:</label>
                        <input type="text" name="quantity" class="form-control" value="<?php echo $edit_row['Quantity']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>PRICE:</label>
                        <input type="text" name="price" class="form-control" value="<?php echo $edit_row['price']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>TOTAL:</label>
                        <input type="text" name="total" class="form-control" value="<?php echo $edit_row['total']; ?>">
                    </div>
                    <button type="submit" name="update" class="btn btn-success">Update</button>
                </form>
            </div>
            <?php
        }
    }

    if (isset($_POST['update'])) {
        $pay_id = mysqli_real_escape_string($con, $_POST['pay_id']);
        $pay_type = mysqli_real_escape_string($con, $_POST['pay_type']);
        $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
        $price = mysqli_real_escape_string($con, $_POST['price']);
        $total = mysqli_real_escape_string($con, $_POST['total']);

        $sql3 = "update payments set pay_type='$pay_type', Quantity='$quantity', price='$price', total='$total' where pay_id='$pay_id'";
        if (mysqli_query($con, $sql3)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }
    ?>
</body>
</html>