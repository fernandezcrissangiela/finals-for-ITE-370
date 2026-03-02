<?php
// user/profile.php
include "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$error = "";
$success = "";

$stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$current_name = $user['full_name'];
$current_email_enc = $user['email'];           // encrypted
$current_email = decryptEmail($current_email_enc);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_name     = htmlspecialchars(trim($_POST["name"] ?? ""));
    $new_email    = trim($_POST["email"] ?? "");
    $new_password = trim($_POST["password"] ?? "");

    // Validate password only if provided
    if (!empty($new_password)) {
        if (strlen($new_password) < 8) {
            $error = "Password must be at least 8 characters.";
        } else if (!preg_match("/[A-Za-z].*[0-9]|[0-9].*[A-Za-z]/", $new_password)) {
            $error = "Password must contain both letters and numbers.";
        } else {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        }
    }

    // Check if email changed → verify uniqueness
    $email_changed = ($new_email !== $current_email);
    $email_ok = true;

    if ($email_changed && !empty($new_email)) {
        $enc_new = encryptEmail($new_email);
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param("si", $enc_new, $user_id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = "Email already in use by another account.";
            $email_ok = false;
        }
    }

    if (empty($error) && $email_ok) {
        $updates = [];
        $types = "";
        $values = [];

        if (!empty($new_name) && $new_name !== $current_name) {
            $updates[] = "full_name = ?";
            $types .= "s";
            $values[] = $new_name;
        }
        if ($email_changed && !empty($new_email)) {
            $enc_new = encryptEmail($new_email);
            $updates[] = "email = ?";
            $types .= "s";
            $values[] = $enc_new;
        }
        if (!empty($new_password)) {
            $updates[] = "password = ?";
            $types .= "s";
            $values[] = $hashed;
        }

        if (!empty($updates)) {
            $query = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
            $types .= "i";
            $values[] = $user_id;

            $stmt = $conn->prepare($query);
            $stmt->bind_param($types, ...$values);

            if ($stmt->execute()) {
                $success = "Profile updated successfully!";
                // Refresh displayed values
                $current_name = $new_name ?: $current_name;
                if ($email_changed) $current_email = $new_email;
            } else {
                $error = "Update failed.";
            }
        } else {
            $success = "No changes were made.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea, #764ba2); color:white; padding:40px; }
        .card { max-width:420px; margin:auto; background:rgba(255,255,255,0.15); backdrop-filter:blur(12px); padding:35px; border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,0.3); }
        input { width:100%; padding:12px; margin:10px 0; border-radius:8px; border:none; }
        button { width:100%; padding:12px; background:#ff7eb3; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; }
        button:hover { background:#ff4e8a; }
        .success { background:#4caf50; padding:10px; border-radius:8px; margin:15px 0; }
        .error   { background:#ff4b5c; padding:10px; border-radius:8px; margin:15px 0; }
    </style>
</head>
<body>

<div class="card">
    <h2>Update Profile</h2>

    <?php if($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($current_name) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($current_email) ?>" required>

        <label>New Password (leave blank to keep current)</label>
        <input type="password" name="password" placeholder="••••••••">

        <button type="submit">Save Changes</button>
    </form>

    <br>
    <a href="dashboard.php" style="color:white;">← Back to Dashboard</a>
</div>

</body>
</html>