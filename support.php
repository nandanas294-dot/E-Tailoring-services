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
                    

                    <center><h1 class="mb-4">Support Center details</h1></center>

                    <form action="" method="POST">
                         
                        <div class="mb-3"> 
                            <div class="mb-3">
                                  <label for="Support-id" class="form-label">Support ID</label>
                                 <input type="text" class="form-control" id="Support-id" name="supp_id" value="<?php 
                                        function generateSupportId()
                                        {
                                           $prefix="SUPP";
                                           $randomNumber=rand(1000,9999);
                                           return$prefix."-".$randomNumber;
                                        }
                                        $supp_id=generateSupportId();
                                        echo $supp_id; ?>"readonly>
                            </div>
                           <div class="mb-3">
                            <label for="cust-id" class="form-label">Customer ID</label>
                            <select class="form-select" id="cust-id" name="cust_id" required>
                                <option value="">Select Customer ID</option>
                                <?php
                                $con = mysqli_connect("localhost", "root", "", "customer");
                                if (mysqli_connect_error()) {
                                    echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                } else {
                                    $cust_query = "SELECT cust_id FROM customers";
                                    $cust_result = mysqli_query($con, $cust_query);
                                    while ($cust_row = mysqli_fetch_assoc($cust_result)) {
                                        echo "<option value='" . $cust_row['cust_id'] . "'>" . $cust_row['cust_id'] . "</option>";
                                    }
                                  mysqli_close($con);
                                }
                                ?>
                            </select>
                             </div>
                        
                            
                            <div class="row g-3">
                                <div class="mb-3">
                                      <label for="Date" class="form-label">Query Date*</label>
                                      <input type="date" class="form-control" id="Date" name="Date" placeholder="Enter Date">
                                 </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label">E-mail *</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your e-mail">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                              <label for="Issue Description" class="form-label">Issue Description*</label>
                              <input type="text" class="form-control" id="Issue Description" name="iss_des" placeholder="Enter Issue Description">
                       </div>
                       <div class="mb-3">
                            <label for="Status" class="form-label">Status*</label>
                            <select class="form-select" id="Status" name="Status">
                                <option value="Select Status">Select Status</option>
                                <option value="Opened">Opened</option>
                                <option value="Closed">Closed</option>
                                
                            </select>
                        </div>
                       <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary" name="btn1">Submit Support center Details</button>
                        </div>
                        
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="suppdas.php" class="text-decoration-none">← Back to ordering details</a>
                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
$con=mysqli_connect("localhost","root","","support");
if(mysqli_connect_error())
{

echo "failed to connect mysql".mysqli_connect_error();
}

if(isset($_POST['btn1']))
{
$cust_id= mysqli_real_escape_string($con,$_POST['cust_id']);
$Date= mysqli_real_escape_string($con,$_POST['Date']);
$email=mysqli_real_escape_string($con,$_POST['email']);
$iss_des=mysqli_real_escape_string($con,$_POST['iss_des']);
$Status=mysqli_real_escape_string($con,$_POST['Status']);


$sql1 = "insert into supports values ('$supp_id','$cust_id','$Date','$email','$iss_des','$Status')";

if (mysqli_query($con,$sql1))
{
echo "Query Details Inserted";
}
}?>
</body>
</html>