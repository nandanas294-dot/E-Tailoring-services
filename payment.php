<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-secondary">
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 shadow-sm rounded">
                    <center><h1 class="mb-4">Payment details</h1></center>
                    <form method="post">
                        <div class="mb-3">
                            <div class="mb-3">
                                <label for="payment-id" class="form-label">Payment ID</label>
                                <input type="text" class="form-control" id="pay_id" name="pay_id" value="<?php
                                    function generatePaymentId() {
                                        $prefix = "PAY";
                                        $randomNumber = rand(1000, 9999);
                                        return $prefix . "-" . $randomNumber;
                                    }
                                    $pay_id = generatePaymentId();
                                    echo $pay_id; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="pay-type" class="form-label">Payment Type*</label>
                                <select class="form-select" id="pay-type" name="pay_type">
                                    <option value="Select Payment Type">Select payment Type</option>
                                    <option value="Google pay">Google Pay</option>
                                    <option value="Paypal">Paypal</option>
                                    <option value="Stripe">Stripe</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="Quantity" class="form-label">Quantity*</label>
                                <input type="number" class="form-control" id="Quantity" name="Quantity" placeholder="Enter Quantity">
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Price*</label>
                                <input type="number" class="form-control" id="price" name="price" placeholder="Enter Price">
                            </div>
                            <div class="mb-3">
                                <label for="total" class="form-label">Total Amount</label>
                                <input type="text" class="form-control" id="total" name="total" readonly value="<?php
                                    if(isset($_POST['Quantity']) && isset($_POST['price'])){
                                        echo $_POST['Quantity'] * $_POST['price'];
                                    } else {
                                        echo 0;
                                    }
                                ?>">
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="ordedas.php" class="text-decoration-none">← Back to Home Page</a>
                                <button type="submit" class="btn btn-primary" name="btn1">Submit Payment details</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    $con = mysqli_connect("localhost", "root", "", "payment");
    if (mysqli_connect_error()) {
        echo "failed to connect mysql" . mysqli_connect_error();
    }
    if (isset($_POST['btn1'])) {
        $pay_id = mysqli_real_escape_string($con, $_POST['pay_id']);
        $pay_type = mysqli_real_escape_string($con, $_POST['pay_type']);
        $Quantity = mysqli_real_escape_string($con, $_POST['Quantity']);
        $price = mysqli_real_escape_string($con, $_POST['price']);
        $total = mysqli_real_escape_string($con, $_POST['total']);

        // Corrected SQL INSERT statement with explicit column names
        $sql1 = "INSERT INTO payments VALUES ('$pay_id', '$pay_type', '$Quantity', '$price', '$total')";

        if (mysqli_query($con, $sql1)) {
            echo "Record Inserted";
        } else {
            echo "Error: " . $sql1 . "<br>" . mysqli_error($con);
        }
    }
    ?>
</body>
</html>