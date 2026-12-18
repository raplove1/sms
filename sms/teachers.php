<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $stmt = $conn->prepare("DELETE FROM teachers WHERE id = ?");
        $stmt->bind_param("i", $_POST['delete_id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO teachers (name, email, phone, subject, qualification) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['subject'], $_POST['qualification']);
    }
    $stmt->execute();
    header("Location: teachers.php");
    exit;
}

$teachers = $conn->query("SELECT * FROM teachers ORDER BY name");
include 'header.php';
?>
<h1>Teachers</h1>

<form method="post" class="card form">
  <h3>Add Teacher</h3>
  <input type="text" name="name" placeholder="Full name" required>
  <input type="email" name="email" placeholder="Email">
  <input type="text" name="phone" placeholder="Phone">
  <input type="text" name="subject" placeholder="Subject (e.g. Mathematics)">
  <input type="text" name="qualification" placeholder="Qualification (e.g. M.Sc., B.Ed.)">
  <button type="submit">Add Teacher</button>
</form>

<table>
  <tr><th>ID</th><th>Name</th><th>Subject</th><th>Qualification</th><th>Email</th><th>Phone</th><th>Action</th></tr>
  <?php while ($t = $teachers->fetch_assoc()): ?>
  <tr>
    <td><?= $t['id'] ?></td>
    <td><?= e($t['name']) ?></td>
    <td><?= e($t['subject']) ?></td>
    <td><?= e($t['qualification']) ?></td>
    <td><?= e($t['email']) ?></td>
    <td><?= e($t['phone']) ?></td>
    <td>
      <form method="post" onsubmit="return confirm('Delete this teacher?')">
        <input type="hidden" name="delete_id" value="<?= $t['id'] ?>">
        <button class="danger small">Delete</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>