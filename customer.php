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
</header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 shadow-sm rounded">
                    

                    <center><h1 class="mb-4">Customer details</h1></center>

                    <form action="" method="POST">
                         
                        <div class="mb-3"> 
                            <div class="mb-3">
                                  <label for="customer-id" class="form-label">Customer ID</label>
                                 <input type="text" class="form-control" id="cust_id" value="<?php 
                                        function generateCustomerId()
                                        {
                                           $prefix="CUST";
                                           $randomNumber=rand(1000,9999);
                                           return$prefix."-".$randomNumber;
                                        }
                                        $cust_id=generateCustomerId();
                                        echo $cust_id; ?>"readonly>
                            </div>
                            <h2 class="h5 mb-3">Contact information</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="full-name" class="form-label">Full name *</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6">
                                    <label for="phone-number" class="form-label">Phone number *</label>
                                    <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="Enter your phone number">
                                </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label">E-mail *</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your e-mail">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h2 class="h5 mb-3">Address</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="street-address" class="form-label">Street address *</label>
                                    <input type="text" class="form-control" id="street_address" name="street_address" placeholder="Enter your street address">
                                </div>
                                <div class="col-md-6">
                                    <label for="postal-code" class="form-label">Postal code *</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code" placeholder="Enter your postal code">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="shipping-type" class="form-label">Shipping method*</label>
                            <select class="form-select" id="shipping-type" name="shipp_method">
                                <option value="Select Shipping Method">Select Shipping Method</option>
                                <option value="Free Shipping">Free Shipping</option>
                                <option value="Regular Shipping">Regular Shipping</option>
                                <option value="Express Shipping">Express Shipping</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="customer-type" class="form-label">Customer Type*</label>
                            <select class="form-select" id="customer-type" name="cust_type">
                                <option value="Select Customer Type">Select Customer Type</option>
                                <option value="Regular Customer">Regular Customer</option>
                                <option value="New Customer">New Customer</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                                    <label for="city" class="form-label">City *</label>
                                    <select class="form-select" id="city" name="city">
                                        <option selected>Select your city</option>
                                        <option value="Madurai">Madurai</option>
                                        <option value="Coimbatore">Coimbatore</option>
                                        <option value="Palakkad">Palakkad</option>
                                        <option value="Chennai">Chennai</option>
                                        <option value="Kochin">Kochin</option>
                                        <option value="Bangalore">Bangalore</option>
                                        <option value="Trissur">Trissur</option>
                                        <option value="Trichy">Trichy</option>
                                    </select>
                        </div>
                       <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary" name="btn1">Submit Customer Details</button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="ordedas.php" class="text-decoration-none">← Back to home page</a>
                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
$con=mysqli_connect("localhost","root","","customer");
if(mysqli_connect_error())
{

echo "failed to connect mysql".mysqli_connect_error();
}

if(isset($_POST['btn1']))
{
$full_name=mysqli_real_escape_string($con,$_POST['full_name']);
$phone_number= mysqli_real_escape_string($con,$_POST['phone_number']);
$email= mysqli_real_escape_string($con,$_POST['email']);
$street_address=mysqli_real_escape_string($con,$_POST['street_address']);
$postal_code=mysqli_real_escape_string($con,$_POST['postal_code']);
$shipp_method=mysqli_real_escape_string($con,$_POST['shipp_method']);
$cust_type=mysqli_real_escape_string($con,$_POST['cust_type']);
$city=mysqli_real_escape_string($con,$_POST['city']);

$sql1 = "insert into customers values ('$cust_id','$full_name','$phone_number','$email','$street_address','$postal_code','$shipp_method','$cust_type','$city')";

if (mysqli_query($con,$sql1))
{
echo "Customer Details Inserted";
}
}?>
</body>
</html>