<?php
session_start();

include 'header.php';
include 'db_config.php';

if (isset($_POST["btnlogin"])) 
{
    $email = $_POST["txtemail"];
    $pw = $_POST["txtpassword"]; // Fixed: match input field name

    $con = mysqli_connect("localhost", "webuserh", "1234");

    // select database
    mysqli_select_db($con, "finalgreen");

    // perform sql operations
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$pw'";

    $ret = mysqli_query($con, $sql);

    if ($row = mysqli_fetch_array($ret)) 
    {
        $_SESSION["uname"] = $row["user_name"]; // Fixed: use data from $row
        $_SESSION["type"] = $row["role_id"];    // Fixed: get actual role_id

        // redirect based on role
        $redirectPages = [
            1 => "index.php",          // customer
            2 => "supplier_dash.php",  // supplier
            3 => "maneger_dash.php",   // manager
            4 => "admin_dash.php"      // admin
        ];
        header("Location: " . ($redirectPages[$row["role_id"]] ?? "login.php"));
        exit();
    }
    else
    {
        echo "<h3> Invalid username or password</h3>";
    }

    // disconnect from server
    mysqli_close($con);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .card {
            margin-top: 2rem;
        }
        .card-header {
            font-size: 1.5rem;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
    </style>
</head>

<body>

    <!-- Login Form -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white text-center">
                        <h2>Login Here</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="txtemail" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="txtpassword" class="form-control" required>
                            </div>
                            <button type="submit" name="btnlogin" class="btn btn-success w-100">Login</button>
                        </form>
                        <p class="mt-3 text-center">Don't have an Account? <a href="signup.php" class="text-success">Sign up</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
</body>

</html>


<?php include 'footer.php'; ?>