<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-4xl shadow-lg overflow-hidden flex w-full max-w-6xl">
        <div class="w-1/2 hidden md:block">
            <img alt="" class="w-full h-full object-cover" height="800" src="sewing.jpg" width="600"/>
        </div>
        <div class="w-full md:w-1/2 p-8">
            <div class="flex items-center mb-6">
                <img alt="" class="w-8 h-8 mr-2" height="32" src="Thread.jpg" width="32"/>
                <h1 class="text-xl font-bold">Dreams Dress Making</h1>
            </div>
            <h2 class="text-3xl font-bold mb-4">
                Hello,
                <br/>
                Welcome Back
            </h2>
            
            <form action="" method="post">
                <div class="mb-4">
                    <input class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Username" type="text" name="username"/>
                </div>
                <br>
                <div class="mb-4">
                    <input class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Password" type="password" name="password"/>
                </div>
                <br>
                <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600 transition duration-200">Login</button>
            </form>
            <div class="mt-3">
                <a href="design.php" class="btn btn-primary btn-block"></a>
            </div>
        </div>
    </div>
</body>
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Constant values for username and password
    $constant_username = "nandhu";
    $constant_password = "nandhu1805";

    if ($username === $constant_username && $password === $constant_password) {
        $_SESSION['loggedin'] = true;
        header("Location: design.php");
        exit;
    } else {
        $error = "Invalid username or password.";
        echo "<p style='color:red;'>$error</p>";
    }
}
?>
</html>