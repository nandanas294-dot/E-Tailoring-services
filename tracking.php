<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Tracking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        .tracking-list {
            list-style: none;
            padding: 0;
        }

        .tracking-list li {
            position: relative;
            padding-left: 30px;
            margin-bottom: 20px;
        }

        .tracking-list li::before {
            content: '';
            position: absolute;
            top: 5px;
            left: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #ddd;
            z-index: 1;
        }

        .tracking-list li.completed::before {
            background-color: #28a745; /* Green for completed */
        }

        .tracking-list li::after {
            content: '';
            position: absolute;
            top: 25px;
            left: 10px;
            width: 2px;
            height: calc(100% - 25px);
            background-color: #ddd;
        }

        .tracking-list li:last-child::after {
            display: none;
        }
    </style>
</head>
<body class="bg-secondary">
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 shadow-sm rounded">
                    <center><h1 class="mb-4">Track Your Order</h1></center>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="order-id" class="form-label">Order ID</label>
                            <input type="text" class="form-control" id="order-id" name="order_id" placeholder="Enter your Order ID">
                        </div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary" name="track">Track Order</button>
                        </div>
                         <div class="d-flex justify-content-between align-items-center">
                            <a href="pg4.php" class="text-decoration-none">← Back to Home Page</a>
                        </div>
                    </form>
                    <?php
                    $con = mysqli_connect("localhost", "root", "", "ORDER");
                    if (mysqli_connect_error()) {
                        echo "failed to connect mysql" . mysqli_connect_error();
                    }

                    if (isset($_POST['track'])) {
                        $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
                        $sql = "SELECT * FROM ordering WHERE order_id = '$order_id'";
                        $result = mysqli_query($con, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            $row = mysqli_fetch_assoc($result);

                            echo "<div class='mt-4'>";
                            echo "<center><h3>ORDER TRACKING</h3></center>";
                            echo "<ul class='tracking-list'>";

                            // Simulate different tracking statuses based on order ID (for demonstration)
                            $trackingStatus = rand(1, 4); // Simulate random tracking status

                            if ($trackingStatus >= 1) {
                                echo "<li class='completed'>Order Placed</li>";
                            } else {
                                echo "<li>Order Placed</li>";
                            }
                            if ($trackingStatus >= 2) {
                                echo "<li class='completed'>Processing Order</li>";
                            } else {
                                echo "<li>Processing Order</li>";
                            }
                            if ($trackingStatus >= 3) {
                                echo "<li class='completed'>Order Shipped</li>";
                            } else {
                                echo "<li>Order Shipped</li>";
                            }
                            if ($trackingStatus >= 4) {
                                echo "<li class='completed'>Order Delivered</li>";
                            } else {
                                echo "<li>Order Delivered</li>";
                            }

                            echo "</ul>";

                            echo "<center><h3>ORDER DETAILS</h3></center>";
                            
                            echo "<p><strong>Order ID:</strong> " . $row['order_id'] . "</p>";
                            echo "<p><strong>Order Name:</strong> " . $row['order_name'] . "</p>";
                            echo "<p><strong>Dress Type:</strong> " . $row['dress_type'] . "</p>";
                            echo "<p><strong>Fabric Type:</strong> " . $row['fabric_type'] . "</p>";
                            echo "<p><strong>Color:</strong> " . $row['color'] . "</p>";
                            echo "<p><strong>Bust:</strong> " . $row['bust'] . " inches</p>";
                            echo "<p><strong>Waist:</strong> " . $row['waist'] . " inches</p>";
                            echo "<p><strong>Hips:</strong> " . $row['hips'] . " inches</p>";
                            echo "<p><strong>Shoulder:</strong> " . $row['shoulder'] . " inches</p>";
                            echo "<p><strong>Length:</strong> " . $row['length'] . " inches</p>";
                            
                            echo "</div>";
                        } else {
                            echo "<div class='mt-4 alert alert-danger' role='alert'>Order ID not found.</div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>