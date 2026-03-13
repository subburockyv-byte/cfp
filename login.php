<?php
session_start();
require_once 'db.php'; // your mysqli connection

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"]; // admin or user

    $sql = "SELECT id, name, password, role FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (!password_verify($password, $user["password"])) {
            $error = "Incorrect password.";
        } else {
            // Password correct, set session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["role"] = $user["role"];

            // Redirect based on role
            if ($user["role"] === "admin") {
                header("Location: dashboard.php");
                exit;
            } else { // user
                header("Location: dashboard.php");
                exit;
            }
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body{
            margin:0;
            font-family:Segoe UI;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(270deg,#ffffff,#28a745,#0d6efd);
            background-size:600% 600%;
            animation:bg 10s infinite;
        }
        @keyframes bg{
            0%{background-position:0%}
            50%{background-position:100%}
            100%{background-position:0%}
        }
        form{
            background:white;
            padding:35px;
            width:330px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,.3);
            text-align:center;
        }
        h2{ color:#0d6efd; }
        input, select{
            width:100%;
            padding:12px;
            margin-top:10px;
            border-radius:6px;
            border:1px solid #ccc;
        }
        button{
            width:100%;
            padding:12px;
            margin-top:15px;
            border:none;
            border-radius:6px;
            background:linear-gradient(135deg,#28a745,#0d6efd);
            color:white;
            font-weight:bold;
            cursor:pointer;
        }
        .error{
            margin-top:15px;
            color:red;
            font-weight:bold;
        }
        .signup-link{
            margin-top:15px;
            font-size:14px;
        }
        .signup-link a{
            text-decoration:none;
            font-weight:bold;
            color:#0d6efd;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>
        <button type="submit">Login</button>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <div class="signup-link">
            Don't have an account? <a href="signup.php">Sign up</a>
        </div>
    </form>
</body>
</html>