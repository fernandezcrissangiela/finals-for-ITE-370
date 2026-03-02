<?php
include "../config/db.php";
$result = $conn->query("SELECT * FROM users WHERE role='user'");
?>

<table>
<tr><th>ID</th><th>Name</th><th>Email</th></tr>

<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row["id"]) ?></td>
<td><?= htmlspecialchars($row["full_name"]) ?></td>
<td><?= htmlspecialchars($row["email"]) ?></td>
</tr>
<?php endwhile; ?>
</table>