<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tailor Details Edit and Delete Page</title>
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

        .btn-delete {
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

        /* Example colors for Role */
        .role-manager {
            background-color: #d1ecf1; /* Light cyan */
            color: #0c5460;
        }
        .role-tailor {
            background-color: #cce5ff; /* Light blue */
            color: #004085;
        }
        .role-designer {
            background-color: #d4edda; /* Light green */
            color: #155724;
        }
        .role-assistant {
            background-color: #f8d7da; /* Light red */
            color: #721c24;
        }
    </style>
</head>

<body>
    <h1><center>TAILOR DETAILS EDIT AND DELETE PAGE</center></h1>
    <div class="d-flex justify-content-between align-items-center">
        <a href="taidas.php" class="text-decoration-none">← Back to Home Page</a>
    </div>
    <?php
    $con = mysqli_connect("localhost", "root", "", "tailors");
    if (mysqli_connect_error()) {
        echo "failed to connect mysql" . mysqli_connect_error();
    }
    echo "<br>";
    echo "<center>";
    $sql1 = "select * from tailor";

    $results = mysqli_query($con, $sql1);
    echo "<table class='table-custom'>";
    echo "<thead><tr>";
    echo "<th>Tailor ID</th>";
    echo "<th>Full Name</th>";
    echo "<th>Phone Number</th>";
    echo "<th>Role</th>";
    echo "<th>Email</th>";
    echo "<th>Street Address</th>";
    echo "<th>City</th>";
    echo "<th>Postal Code</th>";
    echo "<th>Salary</th>";
    echo "<th>Actions</th>";
    echo "</tr></thead><tbody>";

    while ($row = mysqli_fetch_array($results)) {
        $roleClass = '';
        switch (strtolower($row['role'])) {
            case 'manager':
                $roleClass = 'role-manager';
                break;
            case 'tailor':
                $roleClass = 'role-tailor';
                break;
            case 'designer':
                $roleClass = 'role-designer';
                break;
            case 'assistant':
                $roleClass = 'role-assistant';
                break;
            default:
                $roleClass = '';
                break;
        }

        echo "<tr>";
        echo "<td>" . $row['tailor_id'] . "</td>";
        echo "<td>" . $row['full_name'] . "</td>";
        echo "<td>" . $row['phone_number'] . "</td>";
        echo "<td class='$roleClass'>" . $row['role'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['street_address'] . "</td>";
        echo "<td>" . $row['city'] . "</td>";
        echo "<td>" . $row['postal_code'] . "</td>";
        echo "<td>" . $row['salary'] . "</td>";
        echo "<td>";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='tailor_id' value='" . $row['tailor_id'] . "'>";
        echo "<button type='submit' name='edit' class='btn btn-custom btn-edit'>Edit</button>";
        echo "</form>";
        echo "&nbsp";
        echo "<form method='post' style='display:inline;'>";
        echo "<input type='hidden' name='tailor_id' value='" . $row['tailor_id'] . "'>";
        echo "<button type='submit' name='delete' class='btn btn-custom btn-delete'>Delete</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";

    if (isset($_POST['delete'])) {
        $tailor_id = mysqli_real_escape_string($con, $_POST['tailor_id']);
        $sql2 = "delete from tailor where tailor_id='$tailor_id'";

        if (mysqli_query($con, $sql2)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }

    if (isset($_POST['edit'])) {
        $tailor_id = mysqli_real_escape_string($con, $_POST['tailor_id']);
        $sql_edit = "SELECT * FROM tailor WHERE tailor_id = '$tailor_id'";
        $edit_result = mysqli_query($con, $sql_edit);
        $edit_row = mysqli_fetch_assoc($edit_result);

        if ($edit_row) {
            ?>
            <div class="container form-container mt-5">
                <h2>Edit Tailor Details</h2>
                <form method="post">
                    <input type="hidden" name="tailor_id" value="<?php echo $edit_row['tailor_id']; ?>">
                    <div class="mb-3">
                        <label>Full Name:</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo $edit_row['full_name']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Phone Number:</label>
                        <input type="text" name="phone_number" class="form-control" value="<?php echo $edit_row['phone_number']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Role:</label>
                        <input type="text" name="role" class="form-control" value="<?php echo $edit_row['role']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $edit_row['email']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Street Address:</label>
                        <input type="text" name="street_address" class="form-control" value="<?php echo $edit_row['street_address']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>City:</label>
                        <input type="text" name="city" class="form-control" value="<?php echo $edit_row['city']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Postal Code:</label>
                        <input type="text" name="postal_code" class="form-control" value="<?php echo $edit_row['postal_code']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Salary:</label>
                        <input type="text" name="salary" class="form-control" value="<?php echo $edit_row['salary']; ?>">
                    </div>
                    <button type="submit" name="update" class="btn btn-success">Update</button>
                </form>
            </div>
            <?php
        }
    }

    if (isset($_POST['update'])) {
        $tailor_id = mysqli_real_escape_string($con, $_POST['tailor_id']);
        $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
        $phone_number = mysqli_real_escape_string($con, $_POST['phone_number']);
        $role = mysqli_real_escape_string($con, $_POST['role']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $street_address = mysqli_real_escape_string($con, $_POST['street_address']);
        $city = mysqli_real_escape_string($con, $_POST['city']);
        $postal_code = mysqli_real_escape_string($con, $_POST['postal_code']);
        $salary = mysqli_real_escape_string($con, $_POST['salary']);

        $sql3 = "update tailor set full_name='$full_name', phone_number='$phone_number', role='$role', email='$email', street_address='$street_address', city='$city', postal_code='$postal_code', salary='$salary' where tailor_id='$tailor_id'";
        if (mysqli_query($con, $sql3)) {
            echo "<script>window.location.href=window.location.href;</script>";
        }
    }
    ?>
</body>
</html>