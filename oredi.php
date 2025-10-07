<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tailoring Order Edit and cancel page</title>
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

        /* Example colors for dress types */
        .dress-type-gown {
            background-color: #d1ecf1; /* Light cyan */
            color: #0c5460;
        }
        .dress-type-dress {
            background-color: #cce5ff; /* Light blue */
            color: #004085;
        }
        .dress-type-suit {
            background-color: #d4edda; /* Light green */
            color: #155724;
        }
        .dress-type-shirt {
            background-color: #f8d7da; /* Light red */
            color: #721c24;
        }
        .dress-type-pant {
            background-color: #e2e3e5; /* Light grey */
            color: #383d41;
        }

        /* Example colors for fabric types */
        .fabric-type-cotton {
            background-color: #f0fff0; /* Light green */
            color: #2e8b57;
        }
        .fabric-type-silk {
            background-color: #fff0f5; /* Light pink */
            color: #c71585;
        }
        .fabric-type-wool {
            background-color: #f5f5f5; /* Light gray */
            color: #696969;
        }
        .fabric-type-linen {
            background-color: #fafad2; /* Light yellow */
            color: #808000;
        }
        .fabric-type-synthetic {
            background-color: #e6e6fa; /* Light purple */
            color: #483d8b;
        }
    </style>
</head>

<body>
    <h1><center>ORDERING DETAILS EDIT AND CANCEL PAGE</center></h1>
    <div class="d-flex justify-content-between align-items-center">
        <a href="ordedas.php" class="text-decoration-none">← Back to Home Page</a>
    </div>
    <?php
    $con = mysqli_connect("localhost", "root", "", "ORDER");
    if (mysqli_connect_error()) {
        echo "failed to connect mysql" . mysqli_connect_error();
    }
    echo "<br>";
    echo "<center>";
    $sql1 = "select * from ordering";

    $results = mysqli_query($con, $sql1);
    echo "<table class='table-custom'>";
    echo "<thead><tr>";
    echo "<th>ORDER ID</th>";
    echo "<th>ORDER NAME</th>";
    echo "<th>DRESS TYPE</th>";
    echo "<th>FABRIC TYPE</th>";
    echo "<th>COLOR</th>";
    echo "<th>BUST</th>";
    echo "<th>WAIST</th>";
    echo "<th>HIP</th>";
    echo "<th>SHOULDER</th>";
    echo "<th>LENGTH</th>";
    echo "<th>Actions</th>";
    echo "</tr></thead><tbody>";

    while ($row = mysqli_fetch_array($results)) {
        $dressTypeClass = '';
        switch (strtolower($row[2])) {
            case 'gown':
                $dressTypeClass = 'dress-type-gown';
                break;
            case 'dress':
                $dressTypeClass = 'dress-type-dress';
                break;
            case 'suit':
                $dressTypeClass = 'dress-type-suit';
                break;
            case 'shirt':
                $dressTypeClass = 'dress-type-shirt';
                break;
            case 'pant':
                $dressTypeClass = 'dress-type-pant';
                break;
            default:
                $dressTypeClass = '';
                break;
        }

        $fabricTypeClass = '';
        switch (strtolower($row[3])) {
            case 'cotton':
                $fabricTypeClass = 'fabric-type-cotton';
                break;
            case 'silk':
                $fabricTypeClass = 'fabric-type-silk';
                break;
            case 'wool':
                $fabricTypeClass = 'fabric-type-wool';
                break;
            case 'linen':
                $fabricTypeClass = 'fabric-type-linen';
                break;
            case 'synthetic':
                $fabricTypeClass = 'fabric-type-synthetic';
                break;
            default:
                $fabricTypeClass = '';
                break;
        }
        
        echo "<tr>";
        echo "<td>" . $row[0] . "</td>";
        echo "<td>" . $row[1] . "</td>";
        echo "<td class='$dressTypeClass'>" . $row[2] . "</td>";
        echo "<td class='$fabricTypeClass'>" . $row[3] . "</td>";
        echo "<td>" . $row[4] . "</td>";
        echo "<td>" . $row[5] . "</td>";
        echo "<td>" . $row[6] . "</td>";
        echo "<td>" . $row[7] . "</td>";
        echo "<td>" . $row[8] . "</td>";
        echo "<td>" . $row[9] . "</td>";
        echo "<td>";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='order_id' value='" . $row[0] . "'>";
        echo "<button type='submit' name='edit' class='btn btn-custom btn-edit'>Edit</button>";
        echo "</form>";
        echo "&nbsp";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='order_id' value='" . $row[0] . "'>";
        echo "<button type='submit' name='cancel' class='btn btn-custom btn-cancel'>Cancel</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";

    if (isset($_POST['cancel'])) {
        $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
        $sql2 = "delete from ordering where order_id='$order_id'";

        if (mysqli_query($con, $sql2)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }

    if (isset($_POST['edit'])) {
        $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
        $sql_edit = "SELECT * FROM ordering WHERE order_id = '$order_id'";
        $edit_result = mysqli_query($con, $sql_edit);
        $edit_row = mysqli_fetch_assoc($edit_result);

        if ($edit_row) {
            ?>
            <div class="container form-container mt-5">
                <h2>Edit Order</h2>
                <form method="post">
                    <input type="hidden" name="order_id" value="<?php echo $edit_row['order_id']; ?>">
                    <div class="mb-3">
                        <label>Order Name:</label>
                        <input type="text" name="order_name" class="form-control" value="<?php echo $edit_row['order_name']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Dress Type:</label>
                        <input type="text" name="dress_type" class="form-control" value="<?php echo $edit_row['dress_type']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Fabric Type:</label>
                        <input type="text" name="fabric_type" class="form-control" value="<?php echo $edit_row['fabric_type']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Color:</label>
                        <input type="text" name="color" class="form-control" value="<?php echo $edit_row['color']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Bust:</label>
                        <input type="text" name="bust" class="form-control" value="<?php echo $edit_row['bust']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Waist:</label>
                        <input type="text" name="waist" class="form-control" value="<?php echo $edit_row['waist']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Hip:</label>
                        <input type="text" name="hips" class="form-control" value="<?php echo $edit_row['hips']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Shoulder:</label>
                        <input type="text" name="shoulder" class="form-control" value="<?php echo $edit_row['shoulder']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Length:</label>
                        <input type="text" name="length" class="form-control" value="<?php echo $edit_row['length']; ?>">
                    </div>
                    <button type="submit" name="update" class="btn btn-success">Update</button>
                </form>
            </div>
            <?php
        }
    }

    if (isset($_POST['update'])) {
        $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
        $order_name = mysqli_real_escape_string($con, $_POST['order_name']);
        $dress_type = mysqli_real_escape_string($con, $_POST['dress_type']);
        $fabric_type = mysqli_real_escape_string($con, $_POST['fabric_type']);
        $color = mysqli_real_escape_string($con, $_POST['color']);
        $bust = mysqli_real_escape_string($con, $_POST['bust']);
        $waist = mysqli_real_escape_string($con, $_POST['waist']);
        $hips = mysqli_real_escape_string($con, $_POST['hips']);
        $shoulder = mysqli_real_escape_string($con, $_POST['shoulder']);
        $length = mysqli_real_escape_string($con, $_POST['length']);

        $sql3 = "update ordering set order_name='$order_name',dress_type='$dress_type',fabric_type='$fabric_type',color='$color',bust='$bust',waist='$waist',hips='$hips',shoulder='$shoulder',length='$length' where order_id='$order_id'";
        if (mysqli_query($con, $sql3)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }
    ?>
</body>
</html>