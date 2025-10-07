<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Issue Details Edit and Cancel Page</title>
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

        /* Example colors for Status */
        .status-open {
            background-color: #d1ecf1; /* Light cyan */
            color: #0c5460;
        }
        .status-closed {
            background-color: #d4edda; /* Light green */
            color: #155724;
        }
        .status-pending {
            background-color: #fff3cd; /* Light yellow */
            color: #856404;
        }
        .status-resolved {
            background-color: #cce5ff; /* Light blue */
            color: #004085;
        }
    </style>
</head>

<body>
    <h1><center>ISSUE DETAILS EDIT AND CANCEL PAGE</center></h1>
    <div class="d-flex justify-content-between align-items-center">
        <a href="suppdas.php" class="text-decoration-none">← Back to Home Page</a>
    </div>
    <?php
    $con = mysqli_connect("localhost", "root", "", "support");
    if (mysqli_connect_error()) {
        echo "failed to connect mysql" . mysqli_connect_error();
    }
    echo "<br>";
    echo "<center>";
    $sql1 = "SELECT * FROM supports";

    $results = mysqli_query($con, $sql1);
    echo "<table class='table-custom'>";
    echo "<thead><tr>";
    echo "<th>SUPPLIER ID</th>";
    echo "<th>CUSTOMER ID</th>";
    echo "<th>DATE</th>";
    echo "<th>EMAIL</th>";
    echo "<th>ISSUE DESCRIPTION</th>";
    echo "<th>STATUS</th>";
    echo "<th>Actions</th>";
    echo "</tr></thead><tbody>";

    while ($row = mysqli_fetch_array($results)) {
        $statusClass = '';
        switch (strtolower($row['Status'])) {
            case 'open':
                $statusClass = 'status-open';
                break;
            case 'closed':
                $statusClass = 'status-closed';
                break;
            case 'pending':
                $statusClass = 'status-pending';
                break;
            case 'resolved':
                $statusClass = 'status-resolved';
                break;
            default:
                $statusClass = ''; // No class for unknown types
                break;
        }

        echo "<tr>";
        echo "<td>" . $row['supp_id'] . "</td>";
        echo "<td>" . $row['cust_id'] . "</td>";
        echo "<td>" . $row['Date'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['iss_des'] . "</td>";
        echo "<td class='$statusClass'>" . $row['Status'] . "</td>";
        echo "<td>";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='supp_id' value='" . $row['supp_id'] . "'>";
        echo "<button type='submit' name='edit' class='btn btn-custom btn-edit'>Edit</button>";
        echo "</form>";
        echo "&nbsp";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='supp_id' value='" . $row['supp_id'] . "'>";
        echo "<button type='submit' name='cancel' class='btn btn-custom btn-cancel'>Cancel</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";

    if (isset($_POST['cancel'])) {
        $supp_id = mysqli_real_escape_string($con, $_POST['supp_id']);
        $sql2 = "DELETE FROM supports WHERE supp_id='$supp_id'";

        if (mysqli_query($con, $sql2)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }

    if (isset($_POST['edit'])) {
        $supp_id = mysqli_real_escape_string($con, $_POST['supp_id']);
        $sql_edit = "SELECT * FROM supports WHERE supp_id = '$supp_id'";
        $edit_result = mysqli_query($con, $sql_edit);
        $edit_row = mysqli_fetch_assoc($edit_result);

        if ($edit_row) {
            ?>
            <div class="container form-container mt-5">
                <h2>Edit Issue Details</h2>
                <form method="post">
                    <input type="hidden" name="supp_id" value="<?php echo $edit_row['supp_id']; ?>">
                    <div class="mb-3">
                        <label>Customer ID:</label>
                        <input type="text" name="cust_id" class="form-control" value="<?php echo $edit_row['cust_id']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Date:</label>
                        <input type="date" name="Date" class="form-control" value="<?php echo $edit_row['Date']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $edit_row['email']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Issue Description:</label>
                        <textarea name="iss_des" class="form-control"><?php echo $edit_row['iss_des']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Status:</label>
                        <input type="text" name="Status" class="form-control" value="<?php echo $edit_row['Status']; ?>">
                    </div>
                    <button type="submit" name="update" class="btn btn-success">Update</button>
                </form>
            </div>
            <?php
        }
    }

    if (isset($_POST['update'])) {
        $supp_id = mysqli_real_escape_string($con, $_POST['supp_id']);
        $cust_id = mysqli_real_escape_string($con, $_POST['cust_id']);
        $Date = mysqli_real_escape_string($con, $_POST['Date']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $iss_des = mysqli_real_escape_string($con, $_POST['iss_des']);
        $Status = mysqli_real_escape_string($con, $_POST['Status']);

        $sql3 = "UPDATE supports SET cust_id='$cust_id', Date='$Date', email='$email', iss_des='$iss_des', Status='$Status' WHERE supp_id='$supp_id'";
        if (mysqli_query($con, $sql3)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }
    ?>
</body>
</html>