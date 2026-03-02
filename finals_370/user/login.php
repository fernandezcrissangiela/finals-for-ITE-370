<?php
include "../config/db.php";

$error = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email = htmlspecialchars(trim($_POST["email"]));
    $password = $_POST["password"];

    /* ENCRYPT EMAIL BEFORE QUERY */
    $encryptedEmail = encryptEmail($email);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role='user'");
    $stmt->bind_param("s",$encryptedEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows==1){
        $user=$result->fetch_assoc();
        if(password_verify($password,$user["password"])){
            $_SESSION["user_id"]=$user["id"];
            $_SESSION["role"]=$user["role"];
            $_SESSION["name"]=$user["full_name"];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 350px;
            padding: 35px;
            border-radius: 20px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            color: white;
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 20px;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 14px;
        }

        .input-group input:focus {
            box-shadow: 0 0 8px rgba(255,255,255,0.6);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #ff7eb3;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #ff4e8a;
            transform: scale(1.05);
        }

        .error {
            background: #ff4b5c;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .footer-text {
            margin-top: 15px;
            font-size: 13px;
        }

        .footer-text a {
            color: #fff;
            text-decoration: underline;
        }

    </style>
</head>
<body>

<div class="login-card">

    <h2>✨ User Login</h2>

    <?php if(!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="btn-login">Login</button>

    </form>

    <div class="footer-text">
        Don’t have an account? <a href="register.php">Register</a>
    </div>

</div>

</body>
</html>