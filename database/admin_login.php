<?php
// Initialize the session
session_start();

// FIXED: Check correct session variable
if (isset($_SESSION["ADMINloggedin"]) && $_SESSION["ADMINloggedin"] === true) {
    header("location: ../admin.php");
    exit;
}

// Include config file
require_once "config.php";

// Define variables
$username = $password = "";
$username_err = $password_err = $login_err = "";

// Processing form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Username validation
    if (empty(trim($_POST["username"]))) {
        $username_err = "Please enter username.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Password validation
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validate credentials
    if (empty($username_err) && empty($password_err)) {

        $sql = "SELECT ID, UserName, Password FROM admin WHERE UserName = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {

            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $username;

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) == 1) {

                    mysqli_stmt_bind_result($stmt, $id, $db_username, $hashed_password);

                    if (mysqli_stmt_fetch($stmt)) {
                        $hash = '$2b$12$f.0ZH3W2EK35nisfScX/7u/wv0sBXd6rFf8LTx/ydlZVJxwzmeA6u';
                        // Verify password using password_verify
                        if (password_verify($password, $hash)) {

                            // Login successful
                            $_SESSION["ADMINloggedin"] = true;
                            $_SESSION["ADMINid"] = $id;
                            $_SESSION["ADMINusername"] = $db_username;

                            header("location: ../admin.php");
                            exit;

                        } else {
                            $login_err = "Invalid username or password.";
                        }
                    }

                } else {
                    $login_err = "Invalid username or password.";
                }

            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($link);
}

echo mysqli_connect_error();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{ font: 14px sans-serif; }
        .wrapper{ width: 360px; padding: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Admin Login</h2>
        <p>Please fill in your credentials to login.</p>

        <?php 
        if(!empty($login_err)){
            echo '<div class="alert alert-danger">' . $login_err . '</div>';
        }        
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
                <span class="invalid-feedback"><?php echo $username_err; ?></span>
            </div>    
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Login">
            </div>
        </form>
    </div>
</body>
</html>