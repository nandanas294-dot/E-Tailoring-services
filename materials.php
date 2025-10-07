<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tailoring Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        .color-box 
        {
            width: 30px;
            height: 30px;
            border: 1px solid #ccc;
            display: inline-block;
            vertical-align: middle;
            margin-left: 5px;
        }
    </style>
</head>
<body class="bg-secondary">
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 shadow-sm rounded">
                    <center><h1 class="mb-4">Material Details</h1></center>
                    <form action="" method="POST">
                        <div class="mb-3">
                                    <label for="Material-id" class="form-label">Material ID</label>
                                    <input type="text" class="form-control" id="Material-id" name="mat_id" value="<?php 
                                        function generateMaterialId()
                                        {
                                           $prefix="MAT";
                                           $randomNumber=rand(1000,9999);
                                           return$prefix."-".$randomNumber;
                                        }
                                        $mat_id=generateMaterialId();
                                        echo $mat_id; ?>"readonly>
                         </div>
                        <div class="mb-3">
                            <label for="Material-name" class="form-label">Material Name*</label>
                            <input type="text" class="form-control" id="Material-name" name="mat_name" placeholder="Enter Material Name">
                        </div>
                        <div class="mb-3">
                            <label for="Quantity" class="form-label">Quantity*</label>
                            <input type="text" class="form-control" id="Quantity" name="Quantity" placeholder="Enter Quantity">
                        </div>
                        <div class="mb-3">
                                    <label for="Payment-id" class="form-label">Payment ID</label>
                                    <input type="text" class="form-control" id="Payment-id" name="pay_id" value="<?php 
                                        function generatePaymentId()
                                        {
                                           $prefix="PAY";
                                           $randomNumber=rand(1000,9999);
                                           return$prefix."-".$randomNumber;
                                        }
                                        $pay_id=generatePaymentId();
                                        echo $pay_id; ?>"readonly>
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
                            <label for="Date" class="form-label">Date*</label>
                            <input type="date" class="form-control" id="Date" name="Date" placeholder="Enter Date">
                        </div>
                         <div class="mb-3">
                            <label for="Material-type" class="form-label">Material Type*</label>
                            <select class="form-select" id="Material-type" name="mat_type">
                                <option value="Select Material Type">Select Material Type</option>
                                <option value="Cotton Fabrics">Cotton Fabrics</option>
                                <option value="Silk Fabrics">Silk Fabrics</option>
                                <option value="Linen Fabrics">Linen Fabrics</option>
                                <option value="Zippers">Zippers</option>
                                <option value="Buttons">Buttons</option>
                                <option value="Silk Fabrics">Threads</option>
                                <option value="Linen Fabrics">Ribbon and Lace</option>
                                <option value="Zippers">Sewing Needle</option>
                                <option value="Buttons">Sewing Scissors</option>
                                <option value="Silk Fabrics">Tape Measurements</option>
                                <option value="Linen Fabrics">Hangers and Clips</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary" name="btn1">Submit Order</button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="matedas.php" class="text-decoration-none">← Back to Home Page</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php
$con=mysqli_connect("localhost","root","","Materials");
if(mysqli_connect_error())
{

echo "failed to connect mysql".mysqli_connect_error();
}

if(isset($_POST['btn1']))
{
$mat_name=mysqli_real_escape_string($con,$_POST['mat_name']);
$Quantity= mysqli_real_escape_string($con,$_POST['Quantity']);
$pay_id= mysqli_real_escape_string($con,$_POST['pay_id']);
$pay_type=mysqli_real_escape_string($con,$_POST['pay_type']);
$Date=mysqli_real_escape_string($con,$_POST['Date']);
$mat_type=mysqli_real_escape_string($con,$_POST['mat_type']);


$sql1 = "insert into Material values ('$mat_id','$mat_name','$Quantity','$pay_id','$pay_type','$Date','$mat_type')";

if (mysqli_query($con,$sql1))
{
echo "Record Inserted";
}
}
?>
</body>
</html>