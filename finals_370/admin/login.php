<?php
include "../config/db.php";

/* =========================
   IF ALREADY LOGGED IN
========================= */
if (isset($_SESSION["user_id"]) && $_SESSION["role"] === "admin") {
    header("Location: products.php");
    exit();
}

$error = "";

/* =========================
   LOGIN PROCESS
========================= */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = htmlspecialchars(trim($_POST["email"]));
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin["password"])) {

                // Set session
                $_SESSION["user_id"] = $admin["id"];
                $_SESSION["role"] = $admin["role"];
                $_SESSION["name"] = $admin["full_name"];

                header("Location: products.php");
                exit();

            } else {
                $error = "Invalid password.";
            }

        } else {
            $error = "Admin account not found.";
        }
    }
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="container">

    <h2>🔐 Admin Login</h2>

    <?php if (!empty($error)): ?>
        <p style="color: #ffdddd; background:#ff4b5c; padding:8px; border-radius:8px;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="email" name="email" placeholder="Admin Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>

    </form>

</div>