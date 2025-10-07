<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Edit and Cancel Page</title>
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

        .form-container {
          background-color: #f8f9fa;
          padding: 20px;
          border-radius: 8px;
          margin-top: 20px;
          box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Example colors for customer types */
        .customer-type-retail {
            background-color: #d1ecf1; /* Light cyan */
            color: #0c5460;
        }
        .customer-type-wholesale {
            background-color: #cce5ff; /* Light blue */
            color: #004085;
        }
        .customer-type-corporate {
            background-color: #d4edda; /* Light green */
            color: #155724;
        }
        .customer-type-individual {
            background-color: #f8d7da; /* Light red */
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">CUSTOMER DETAILS EDIT AND CANCEL PAGE</h1>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="ordedas.php" class="text-decoration-none">← Back to Home Page</a>
        </div>
        <?php
        $con = mysqli_connect("localhost", "root", "", "customer");
        if (mysqli_connect_error()) {
            echo "failed to connect mysql" . mysqli_connect_error();
        }
        echo "<br>";
        echo "<center>";
        $sql1 = "select * from customers";

        $results = mysqli_query($con, $sql1);
        echo "<table class='table-custom'>";
        echo "<thead><tr>";
        echo "<th>CUSTOMER ID</th>";
        echo "<th>FULL NAME</th>";
        echo "<th>PHONE NUMBER</th>";
        echo "<th>EMAIL-ID</th>";
        echo "<th>STREET ADDRESS</th>";
        echo "<th>POSTAL CODE</th>";
        echo "<th>SHIPPING METHOD</th>";
        echo "<th>CUSTOMER TYPE</th>";
        echo "<th>CITY</th>";
        echo "<th>Actions</th>";
        echo "</tr></thead><tbody>";

        while ($row = mysqli_fetch_array($results)) {
            $customerTypeClass = '';
            switch (strtolower($row[7])) {
                case 'retail':
                    $customerTypeClass = 'customer-type-retail';
                    break;
                case 'wholesale':
                    $customerTypeClass = 'customer-type-wholesale';
                    break;
                case 'corporate':
                    $customerTypeClass = 'customer-type-corporate';
                    break;
                case 'individual':
                    $customerTypeClass = 'customer-type-individual';
                    break;
                default:
                    $customerTypeClass = ''; // No class for unknown types
                    break;
            }

            echo "<tr>";
            echo "<td>" . $row[0] . "</td>";
            echo "<td>" . $row[1] . "</td>";
            echo "<td>" . $row[2] . "</td>";
            echo "<td>" . $row[3] . "</td>";
            echo "<td>" . $row[4] . "</td>";
            echo "<td>" . $row[5] . "</td>";
            echo "<td>" . $row[6] . "</td>";
            echo "<td class='$customerTypeClass'>" . $row[7] . "</td>";
            echo "<td>" . $row[8] . "</td>";
            echo "<td>";
            echo "<form method='post' style='display:inline;'>";
            echo "<input type='hidden' name='cust_id' value='" . $row[0] . "'>";
            echo "<button type='submit' name='edit' class='btn btn-custom btn-edit'>Edit</button>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";

        if (isset($_POST['edit'])) {
            $cust_id = mysqli_real_escape_string($con, $_POST['cust_id']);
            $sql_edit = "SELECT * FROM customers WHERE cust_id = '$cust_id'";
            $edit_result = mysqli_query($con, $sql_edit);
            $edit_row = mysqli_fetch_assoc($edit_result);

            if ($edit_row) {
                ?>
                <div class="container form-container mt-5">
                    <h2>Edit Customer Details</h2>
                    <form method="post">
                        <input type="hidden" name="cust_id" value="<?php echo $edit_row['cust_id']; ?>">
                        <div class="mb-3">
                            <label>Full Name:</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo $edit_row['full_name']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Phone Number:</label>
                            <input type="text" name="phone_number" class="form-control" value="<?php echo $edit_row['phone_number']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Mail-id:</label>
                            <input type="text" name="email" class="form-control" value="<?php echo $edit_row['email']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Street address:</label>
                            <input type="text" name="street_address" class="form-control" value="<?php echo $edit_row['street_address']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Postal code:</label>
                            <input type="text" name="postal_code" class="form-control" value="<?php echo $edit_row['postal_code']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Shipping Method:</label>
                            <input type="text" name="shipp_method" class="form-control" value="<?php echo $edit_row['shipp_method']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Customer type:</label>
                            <input type="text" name="cust_type" class="form-control" value="<?php echo $edit_row['cust_type']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>City:</label>
                            <input type="text" name="city" class="form-control" value="<?php echo $edit_row['city']; ?>">
                        </div>
                        <button type="submit" name="update" class="btn btn-success">Update</button>
                    </form>
                </div>
                <?php
            }
        }

        if (isset($_POST['update'])) {
            $cust_id = mysqli_real_escape_string($con, $_POST['cust_id']);
            $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
            $phone_number = mysqli_real_escape_string($con, $_POST['phone_number']);
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $street_address = mysqli_real_escape_string($con, $_POST['street_address']);
            $postal_code = mysqli_real_escape_string($con, $_POST['postal_code']);
            $shipp_method = mysqli_real_escape_string($con, $_POST['shipp_method']);
            $cust_type = mysqli_real_escape_string($con, $_POST['cust_type']);
            $city = mysqli_real_escape_string($con, $_POST['city']);

            $sql3 = "update customers set full_name='$full_name',phone_number='$phone_number',email='$email',street_address='$street_address',postal_code='$postal_code',shipp_method='$shipp_method',cust_type='$cust_type',city='$city' where cust_id='$cust_id'";
            if (mysqli_query($con, $sql3)) {
                echo "<script>window.location.href=window.location.href;</script>";
            } else {
                echo "Error updating record: " . mysqli_error($con);
            }
        }
        ?>
    </div>
</body>
</html>