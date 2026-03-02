<?php
include "../config/db.php";

/* =========================
   SESSION CHECK
========================= */
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit();
}

/* =========================
   GET PRODUCTS
========================= */
$stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Dashboard</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* ===== BODY & CONTAINER ===== */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 25px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            color: white;
        }

        h2 {
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-update {
            background: #ff7eb3;
            color: white;
            margin-bottom: 20px;
        }

        .btn-update:hover {
            background: #ff4e8a;
            transform: scale(1.05);
        }

        .btn-logout {
            background: #ff4e8a;
            color: white;
            margin-top: 20px;
        }

        .btn-logout:hover {
            background: #ff2a5c;
            transform: scale(1.05);
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.85);
            color: #333;
            border-radius: 15px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background: rgba(255,255,255,0.25);
        }

        tr:nth-child(even) {
            background: rgba(255,255,255,0.15);
        }

        tr:hover {
            background: rgba(255,255,255,0.25);
            cursor: pointer;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            th, td {
                padding: 12px;
            }

            .container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h2>✨ Welcome, <?= htmlspecialchars($_SESSION["name"]) ?>!</h2>

    <!-- Update Profile Button -->
    <div style="text-align:right;">
        <a href="profile.php"><button class="btn btn-update">Update Profile</button></a>
    </div>

    <!-- PRODUCTS TABLE -->
    <table>
        <tr>
            <th>Product</th>
            <th>Description</th>
            <th>Price</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row["product_name"]) ?></td>
            <td><?= htmlspecialchars($row["description"]) ?></td>
            <td>₱<?= htmlspecialchars($row["price"]) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- LOGOUT BUTTON -->
    <div style="text-align:right;">
        <a href="../user/login.php"><button class="btn btn-logout">Logout</button></a>
    </div>

</div>

</body>
</html>