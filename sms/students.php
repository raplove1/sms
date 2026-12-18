<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $_POST['delete_id']);
    $stmt->execute();
    header("Location: students.php");
    exit;
}

$q = trim($_GET['q'] ?? '');
$like = "%$q%";
$stmt = $conn->prepare("SELECT s.*, c.name AS course, cl.name AS class_name
                        FROM students s
                        LEFT JOIN courses c ON c.id = s.course_id
                        LEFT JOIN classes cl ON cl.id = s.class_id
                        WHERE s.name LIKE ? OR s.email LIKE ?
                        ORDER BY s.id DESC");
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$students = $stmt->get_result();

include 'header.php';
?>
<h1>Students</h1>

<div class="toolbar">
  <form method="get">
    <input type="text" name="q" placeholder="Search name or email" value="<?= e($q) ?>">
    <button>Search</button>
  </form>
  <a class="btn" href="student_form.php">+ Add Student</a>
</div>

<table>
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Class</th><th>Course</th><th>Actions</th></tr>
  <?php while ($s = $students->fetch_assoc()): ?>
  <tr>
    <td><?= $s['id'] ?></td>
    <td><?= e($s['name']) ?></td>
    <td><?= e($s['email']) ?></td>
    <td><?= e($s['phone']) ?></td>
    <td><?= e($s['class_name'] ?? '—') ?></td>
    <td><?= e($s['course'] ?? '—') ?></td>
    <td class="actions">
      <a class="btn small" href="student_form.php?id=<?= $s['id'] ?>">Edit</a>
      <form method="post" onsubmit="return confirm('Delete this student?')">
        <input type="hidden" name="delete_id" value="<?= $s['id'] ?>">
        <button class="danger small">Delete</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>