<?php
session_start();
include('../includes/db.php');

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM admins WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SupportCircle</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <h1>💖 SupportCircle</h1>
            <p class="subtitle">Admin Login</p>

            <?php if($error != "") { ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Enter Admin Email" required>
                <input type="password" name="password" placeholder="Enter Password" required>
                <button type="submit" name="login">Login to Dashboard</button>
            </form>

            <div class="demo-info">
                <p><strong>Demo Login</strong></p>
                <p>Email: admin@supportcircle.com</p>
                <p>Password: admin123</p>
            </div>
        </div>
    </div>
</body>
</html>
