<?php
session_start();

if(isset($_SESSION["admin_loggedin"]) && $_SESSION["admin_loggedin"] === true){
    header("location: admin_dashboard.php#dashboard");
    exit;
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Hardcoded admin credentials (change as needed)
    if($username === "admin" && $password === "admin123"){
        $_SESSION["admin_loggedin"] = true;
        $_SESSION["admin_username"] = $username;
        header("location: admin_dashboard.php#dashboard");
        exit;
    } else {
        $error = "Invalid admin username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | The Tiles Studio</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { font: 14px sans-serif; background: url('Images/login.jpg') no-repeat; background-size: 100%; }
        #box { background-color: grey; margin: auto; width: 400px; padding: 20px; margin-top: 80px; }
        .wrapper { width: 360px; padding: 20px; }
        @media (max-width: 450px){
            #box { width: calc(100% - 3rem); margin-top: 3rem; }
            .wrapper { width: 100%; padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div id="box">
        <div class="wrapper">
            <h2>Admin Login</h2>
            <p>The Tiles Studio — Admin Panel</p>
            <?php if(!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form action="" method="post">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn btn-danger btn-block" value="Login as Admin">
                </div>
                <p><a href="login.php">User Login</a></p>
            </form>
            <p><a href="home.php" class="btn btn-secondary">Back to Home</a></p>
        </div>
    </div>
</body>
</html>
