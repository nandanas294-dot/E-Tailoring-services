<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creative Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6; /* Light background */
        }

        .sidebar {
            background-color: #343a40; /* Dark sidebar */
            color: white;
            height: 100vh; /* Full viewport height */
            padding-top: 20px;
            position: fixed; /* Fixed position for full height */
            top: 0; /* Align to top */
            left: 0; /* Align to left */
            width: 250px; /* Adjust sidebar width as needed */
        }

        .sidebar a {
            color: white;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #555;
        }

        .content {
            padding: 20px;
            margin-left: 250px; /* Adjust margin to match sidebar width */
            width: calc(100% - 250px); /* Adjust width to match content area */
        }

        .card-custom {
            border: none;
            border-radius: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-header-custom {
            background-color: #007bff; /* Primary blue */
            color: white;
            border-radius: 10px 10px 0 0;
        }

        .card-body-custom {
            background-color: white;
            border-radius: 0 0 10px 10px;
        }

        .card-success .card-header-custom {
            background-color: #28a745; /* Success green */
        }

        .card-warning .card-header-custom {
            background-color: #ffc107; /* Warning yellow */
        }

        .card-danger .card-header-custom {
            background-color: #dc3545; /* Danger red */
        }

        .card-info .card-header-custom {
            background-color: #17a2b8; /* Info teal */
        }

        .stat-card {
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .center-heading {
            text-align: center;
            margin-bottom: 20px;
        }

        .content-section {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar">
            <div class="sidebar-sticky">
                <ul class="nav flex-column">
                    <h2>DashBoard</h2>
                    <li class="nav-item">
                        <a class="nav-link active" href="order.php">Ordering Page</a>
                    </li>
                   <li class="nav-item">
                        <a class="nav-link" href="customer.php">Customer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="oredi.php">Order Edit / Cancel Page</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="custedi.php">Customer Edit Page</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tracking.php">Tracking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="payment.php">Payment Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="payedi.php">Payment Edit/Cancel Page</a>
                    </li>
                </ul>
            </div>
        </nav>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4 content">
            <div class="center-heading">
                <h1 class="h2">DREAMS DRESS MAKING</h1>
            </div>

            <div class="content-section">
                  <h2>Ordering Details</h2>
                <p>Content related to the ordering page.</p>
                <hr>
                <p>Additional details about the ordering process.</p>
            </div>

            <div class="content-section">
                 <h2>Ordering Edit / Cancel Page</h2>
                <p>Content related to order editing and cancellation.</p>
                <hr>
                <p>Information about editing or canceling orders.</p>
            </div>

            <div class="content-section">
                <h2>Tracking Orders</h2>
                <p>Content related to tracking orders.</p>
                <hr>
                <p>Details about how to track your order.</p>
            </div>

            <div class="content-section">
                <h2>Customer Details</h2>
                <p>Content related to customer management.</p>
                <hr>
                <p>Information about customer details and interactions.</p>
            </div>

            <div class="content-section">
                  <h2>Customer Edit / Cancel Page</h2>
                <p>Content related to customer edit.</p>
                <hr>
                <p>Information about editing.</p>
            </div>

            <div class="content-section">
                <h2>Tailoring Services</h2>
                <p>At Dreams Dress Making, we offer a wide range of tailoring services to meet your needs. Whether you need custom-made clothing, alterations, or repairs, our experienced tailors are here to help.</p>
                <p>Our services include:</p>
                <ul>
                    <li>Custom dress making</li>
                    <li>Alterations for all types of clothing</li>
                    <li>Repairs and mending</li>
                    <li>Bridal wear and formal attire</li>
                    <li>And much more!</li>
                </ul>
                <p>We pride ourselves on our attention to detail and commitment to quality. Contact us today to discuss your tailoring needs.</p>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>