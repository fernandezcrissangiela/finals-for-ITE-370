<?php
// admin/products.php  (improved – now has edit capability)
include "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// ── ADD ───────────────────────────────────────
if (isset($_POST["add"])) {
    $name = htmlspecialchars(trim($_POST["name"]));
    $desc = htmlspecialchars(trim($_POST["description"]));
    $price = floatval($_POST["price"]);

    $stmt = $conn->prepare("INSERT INTO products (product_name, description, price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $name, $desc, $price);
    $stmt->execute();
}

// ── DELETE ────────────────────────────────────
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: products.php");
    exit();
}

// ── UPDATE ────────────────────────────────────
if (isset($_POST["update"])) {
    $id   = intval($_POST["id"]);
    $name = htmlspecialchars(trim($_POST["name"]));
    $desc = htmlspecialchars(trim($_POST["description"]));
    $price = floatval($_POST["price"]);

    $stmt = $conn->prepare("UPDATE products SET product_name=?, description=?, price=? WHERE id=?");
    $stmt->bind_param("ssdi", $name, $desc, $price, $id);
    $stmt->execute();
    header("Location: products.php");
    exit();
}

// ── GET ALL PRODUCTS ──────────────────────────
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Products</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; padding:20px; }
        .container { max-width:1100px; margin:auto; }
        table { width:100%; border-collapse:collapse; background:white; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
        th { background:#4a6ee0; color:white; }
        .actions a { margin-right:12px; color:#e74c3c; text-decoration:none; }
        .actions a:hover { text-decoration:underline; }
        form { margin:20px 0; padding:15px; background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(0,0,0,0.1); }
        input, button { padding:10px; margin:6px; border-radius:6px; border:1px solid #ccc; }
        button { background:#2ecc71; color:white; border:none; cursor:pointer; }
        button[name="update"] { background:#f39c12; }
    </style>
</head>
<body>

<div class="container">
    <h2>🛍 Admin – Product Management</h2>

    <!-- ADD FORM -->
    <form method="POST">
        <input type="text" name="name" placeholder="Product name" required>
        <input type="text" name="description" placeholder="Description" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <button type="submit" name="add">Add Product</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row["id"] ?></td>
            <td><?= htmlspecialchars($row["product_name"]) ?></td>
            <td><?= htmlspecialchars($row["description"]) ?></td>
            <td>₱<?= number_format($row["price"], 2) ?></td>
            <td class="actions">
                <a href="?edit=<?= $row["id"] ?>">Edit</a>
                <a href="?delete=<?= $row["id"] ?>" onclick="return confirm('Delete this product?')">Delete</a>
            </td>
        </tr>

        <?php if (isset($_GET["edit"]) && $_GET["edit"] == $row["id"]): 
            $editing = $row;
        ?>
        <tr style="background:#fff3cd;">
            <td colspan="5">
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                    <input type="text" name="name" value="<?= htmlspecialchars($row["product_name"]) ?>" required>
                    <input type="text" name="description" value="<?= htmlspecialchars($row["description"]) ?>" required>
                    <input type="number" step="0.01" name="price" value="<?= $row["price"] ?>" required>
                    <button type="submit" name="update">Save</button>
                    <a href="products.php">Cancel</a>
                </form>
            </td>
        </tr>
        <?php endif; ?>

        <?php endwhile; ?>
    </table>

    <br>
    <a href="users.php">→ Manage Users</a> | 
    <a href="../user/login.php">Logout</a>
</div>

</body>
</html>