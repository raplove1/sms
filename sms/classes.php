<?php
require 'config.php';
require_login();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $stmt = $conn->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->bind_param("i", $_POST['delete_id']);
        $stmt->execute();
        header("Location: classes.php");
        exit;
    }

    $id = (int)$_POST['id'];
    try {
        $stmt = $conn->prepare("INSERT INTO classes (id, name) VALUES (?, ?)");
        $stmt->bind_param("is", $id, $_POST['name']);
        $stmt->execute();
        header("Location: classes.php");
        exit;
    } catch (mysqli_sql_exception $ex) {
        $error = "This Class ID or Class name already exists. Please use a different one.";
    }
}

$classes = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM students s WHERE s.class_id = c.id) AS total
                         FROM classes c ORDER BY c.id");
include 'header.php';
?>
<h1>Classes</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="post" class="card inline-form">
  <input type="number" name="id" placeholder="Class ID (e.g. 9)" min="1" required>
  <input type="text" name="name" placeholder="Class name (e.g. Class 9 - A)" required>
  <button type="submit">Add Class</button>
</form>

<table>
  <tr><th>ID</th><th>Class</th><th>Students</th><th>Action</th></tr>
  <?php while ($c = $classes->fetch_assoc()): ?>
  <tr>
    <td><?= $c['id'] ?></td>
    <td><?= e($c['name']) ?></td>
    <td><?= $c['total'] ?></td>
    <td>
      <form method="post" onsubmit="return confirm('Delete this class?')">
        <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
        <button class="danger small">Delete</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>