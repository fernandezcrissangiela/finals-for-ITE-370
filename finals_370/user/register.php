<?php
// user/register.php
include "../config/db.php";

$error = $success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif (!preg_match("/[A-Za-z].*[0-9]|[0-9].*[A-Za-z]/", $password)) {
        $error = "Password must contain both letters and numbers.";
    } else {
        $enc_email = encryptEmail($email);

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $enc_email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $name, $enc_email, $hashed);

            if ($stmt->execute()) {
                $success = "Account created! You can now <a href='login.php'>log in</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - Your App</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-start: #6366f1;
      --bg-end:   #8b5cf6;
      --card-bg:  rgba(255,255,255,0.09);
      --accent:   #ec4899;
      --accent-hover: #db2777;
      --danger:   #ef4444;
      --success:  #10b981;
    }

    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      min-height: 100vh;
      font-family: 'Inter', system-ui, sans-serif;
      background: linear-gradient(135deg, var(--bg-start), var(--bg-end));
      color: white;
      display: grid;
      place-items: center;
      padding: 1.5rem;
    }

    .register-card {
      width: 100%;
      max-width: 420px;
      padding: 2.5rem 2rem;
      background: var(--card-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-radius: 1.25rem;
      border: 1px solid rgba(255,255,255,0.12);
      box-shadow: 0 20px 50px -15px rgba(0,0,0,0.4);
      transition: transform 0.25s ease;
    }

    .register-card:hover {
      transform: translateY(-4px);
    }

    h1 {
      font-size: 1.85rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      text-align: center;
      letter-spacing: -0.02em;
    }

    .subtitle {
      color: rgba(255,255,255,0.75);
      text-align: center;
      margin-bottom: 2rem;
      font-size: 0.95rem;
    }

    .form-group {
      margin-bottom: 1.4rem;
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
      font-weight: 500;
      color: rgba(255,255,255,0.9);
    }

    input {
      width: 100%;
      padding: 0.9rem 1.1rem;
      border-radius: 0.75rem;
      border: 1px solid rgba(255,255,255,0.18);
      background: rgba(255,255,255,0.07);
      color: white;
      font-size: 0.97rem;
      transition: all 0.2s ease;
    }

    input::placeholder {
      color: rgba(255,255,255,0.45);
    }

    input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(236,72,153,0.25);
      background: rgba(255,255,255,0.12);
    }

    button {
      width: 100%;
      padding: 1rem;
      margin-top: 0.5rem;
      background: var(--accent);
      color: white;
      font-weight: 600;
      font-size: 1rem;
      border: none;
      border-radius: 0.75rem;
      cursor: pointer;
      transition: all 0.25s ease;
    }

    button:hover {
      background: var(--accent-hover);
      transform: translateY(-1px);
    }

    .message {
      padding: 0.9rem;
      border-radius: 0.75rem;
      margin-bottom: 1.5rem;
      font-size: 0.92rem;
      text-align: center;
    }

    .error   { background: rgba(239,68,68,0.22); border: 1px solid rgba(239,68,68,0.4); }
    .success { background: rgba(16,185,129,0.22); border: 1px solid rgba(16,185,129,0.4); }

    .login-link {
      text-align: center;
      margin-top: 1.6rem;
      font-size: 0.94rem;
      color: rgba(255,255,255,0.8);
    }

    .login-link a {
      color: white;
      font-weight: 500;
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .login-link a:hover {
      color: var(--accent);
    }
  </style>
</head>
<body>

<div class="register-card">
  <h1>Create Account</h1>
  <div class="subtitle">Join us and start exploring</div>

  <?php if ($error): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="message success"><?= $success ?></div>
  <?php endif; ?>

  <form method="POST" autocomplete="off">
    <div class="form-group">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" placeholder="John Doe" required value="<?= htmlspecialchars($name ?? '') ?>">
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="you@example.com" required value="<?= htmlspecialchars($email ?? '') ?>">
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="At least 8 characters" required>
    </div>

    <button type="submit">Sign Up</button>
  </form>

  <div class="login-link">
    Already have an account? <a href="login.php">Sign in</a>
  </div>
</div>

</body>
</html>