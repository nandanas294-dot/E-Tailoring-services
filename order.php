<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tailoring Order Details</title>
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
        .scan-image-container {
            position: fixed;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            max-width: 200px;
            z-index: 1000;
        }
        .scan-image {
            width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-secondary">
    <div class="scan-image-container">
        <img src="scan.jpg" alt="" class="scan-image">
    </div>
    <main class="container my-5" style="margin-left: 250px;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 shadow-sm rounded">
                    <center><h1 class="mb-4">Ordering Details</h1></center>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="order-id" class="form-label">Order ID</label>
                            <input type="text" class="form-control" id="order-id" name="order_id" value="<?php
                                function generateOrderId() {
                                    $prefix = "ORD";
                                    $randomNumber = rand(1000, 9999);
                                    return $prefix . "-" . $randomNumber;
                                }
                                $order_id = generateOrderId();
                                echo $order_id; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="order-name" class="form-label">Order Name*</label>
                            <input type="text" class="form-control" id="order-name" name="order_name" placeholder="Enter Order Name">
                        </div>
                        <div class="mb-3">
                            <label for="dress-type" class="form-label">Dress Type*</label>
                            <select class="form-select" id="dress-type" name="dress_type">
                                <option value="Select Dress Type">Select Dress Type</option>
                                <option value="Salwar Suit">Salwar Suit</option>
                                <option value="Lehenga">Lehenga</option>
                                <option value="Blouse">Blouse</option>
                                <option value="Kurti">Kurti</option>
                                <option value="Gown">Gown</option>
                                <option value="Anarkali Suit">Anarkali Suit</option>
                                <option value="Frock">Frock</option>
                                <option value="Midi">Midi</option>
                                <option value="Maxi">Maxi</option>
                                <option value="Jumpsuit">Jumpsuit</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fabric-type" class="form-label">Fabric Type*</label>
                            <select class="form-select" id="fabric-type" name="fabric_type">
                                <option value="Select Fabric Type">Select Fabric Type</option>
                                <option value="Cotton">Cotton</option>
                                <option value="Polyester">Polyester</option>
                                <option value="Crepe">Crepe</option>
                                <option value="Velvet">Velvet</option>
                                <option value="Georgette">Georgette</option>
                                <option value="Chiffon">Chiffon</option>
                                <option value="Rayon">Rayon</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="color" class="form-label">Color*</label>
                            <input type="text" class="form-control" id="color-name" name="color" placeholder="Enter color">
                        </div>
                        <div class="mb-3">
                            <h2 class="h5 mb-3">Measurements (Inches)*</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="bust" class="form-label">Bust*</label>
                                    <input type="number" class="form-control" id="bust" name="bust" placeholder="Bust">
                                </div>
                                <div class="col-md-6">
                                    <label for="waist" class="form-label">Waist*</label>
                                    <input type="number" class="form-control" id="waist" name="waist" placeholder="Waist">
                                </div>
                                <div class="col-md-6">
                                    <label for="hips" class="form-label">Hips*</label>
                                    <input type="number" class="form-control" id="hips" name="hips" placeholder="Hips">
                                </div>
                                <div class="col-md-6">
                                    <label for="shoulder" class="form-label">Shoulder*</label>
                                    <input type="number" class="form-control" id="shoulder" name="shoulder" placeholder="Shoulder">
                                </div>
                                <div class="col-md-6">
                                    <label for="length" class="form-label">Length</label>
                                    <input type="number" class="form-control" id="length" name="length" placeholder="Length">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary" name="btn1">Submit Order</button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="ordedas.php" class="text-decoration-none">← Back to Home Page</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    $con = mysqli_connect("localhost", "root", "", "ORDER");
    if (mysqli_connect_error()) {
        echo "failed to connect mysql" . mysqli_connect_error();
    }

    if (isset($_POST['btn1'])) {
        $order_name = mysqli_real_escape_string($con, $_POST['order_name']);
        $dress_type = mysqli_real_escape_string($con, $_POST['dress_type']);
        $fabric_type = mysqli_real_escape_string($con, $_POST['fabric_type']);
        $color = mysqli_real_escape_string($con, $_POST['color']);
        $bust = mysqli_real_escape_string($con, $_POST['bust']);
        $waist = mysqli_real_escape_string($con, $_POST['waist']);
        $hips = mysqli_real_escape_string($con, $_POST['hips']);
        $shoulder = mysqli_real_escape_string($con, $_POST['shoulder']);
        $length = mysqli_real_escape_string($con, $_POST['length']);

        $sql1 = "insert into ordering values ('$order_id','$order_name','$dress_type','$fabric_type','$color','$bust','$waist','$hips','$shoulder','$length')";

        if (mysqli_query($con, $sql1)) {
            echo "Record Inserted";
        }
    }
    ?>
</body>
</html>