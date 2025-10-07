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
                    <center><h1 class="mb-4">Tailors Details</h1></center>
                    <form action="" method="POST">
                        <div class="mb-3">
                                    <label for="tailor-id" class="form-label">Tailor ID</label>
                                    <input type="text" class="form-control" id="tailor-id" name="tailor_id" value="<?php 
                                        function generateTailorId()
                                        {
                                           $prefix="TAI";
                                           $randomNumber=rand(1000,9999);
                                           return$prefix."-".$randomNumber;
                                        }
                                        $tailor_id=generateTailorId();
                                        echo $tailor_id; ?>"readonly>
                         </div>
                        <div class="mb-3">
                            <label for="full-name" class="form-label">Full Name*</label>
                            <input type="text" class="form-control" id="full-name" name="full_name" placeholder="Enter Full Name">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role*</label>
                            <select class="form-select" id="role" name="role">
                                <option value="Select Role">Select Role</option>
                                <option value="Tailors<">Tailors</option>
                                <option value="Pattern Maker">Pattern Maker</option>
                                <option value="Cutter">Cutter</option>
                                <option value="Finisher">Finisher</option>
                                <option value="Customer Service Representative">Customer Service Representative</option>
                                <option value="Alterations Specialist">Alterations Specialist</option>
                                <option value="Embroiderer">Embroiderer</option>
                            </select>
                        </div>
                       
                        <div class="mb-3">
                            <label for="mail-id" class="form-label">Email*</label>
                            <input type="text" class="form-control" id="mail-id" name="email" placeholder="Enter mail id">
                        </div>
                        <div class="col-md-6">
                              <label for="phone-number" class="form-label">Phone number *</label>
                              <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="Enter your phone number">
                        </div>
                        <div class="mb-3">
                            <h2 class="h5 mb-3">Address</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="street-address" class="form-label">Street address *</label>
                                    <input type="text" class="form-control" id="street_address" name="street_address" placeholder="Enter your street address">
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
                                <div class="col-md-6">
                                    <label for="postal-code" class="form-label">Postal code *</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code" placeholder="Enter your postal code">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                              <label for="salary" class="form-label">Salary *</label>
                              <input type="text" class="form-control" id="salary" name="salary" placeholder="Enter your Salary">
                        </div>
                        <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary" name="btn1">Submit Order</button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="taidas.php" class="text-decoration-none">← Back to Home Page</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
$con=mysqli_connect("localhost","root","","tailors");
if(mysqli_connect_error())
{

echo "failed to connect mysql".mysqli_connect_error();
}

if(isset($_POST['btn1']))
{
$full_name=mysqli_real_escape_string($con,$_POST['full_name']);
$phone_number= mysqli_real_escape_string($con,$_POST['phone_number']);
$role= mysqli_real_escape_string($con,$_POST['role']);
$email= mysqli_real_escape_string($con,$_POST['email']);
$street_address=mysqli_real_escape_string($con,$_POST['street_address']);
$city=mysqli_real_escape_string($con,$_POST['city']);
$postal_code=mysqli_real_escape_string($con,$_POST['postal_code']);
$salary=mysqli_real_escape_string($con,$_POST['salary']);


$sql1 = "insert into tailor values ('$tailor_id','$full_name','$phone_number','$role','$email','$street_address','$city','$postal_code','$salary')";

if (mysqli_query($con,$sql1))
{
echo "Tailor Details Inserted";
}
}?>
</body>
</html>