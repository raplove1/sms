<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->bind_param("i", $_POST['delete_id']);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO courses (name, duration) VALUES (?, ?)");
        $stmt->bind_param("ss", $_POST['name'], $_POST['duration']);
        $stmt->execute();
    }
    header("Location: courses.php");
    exit;
}

$courses = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM students s WHERE s.course_id = c.id) AS total
                         FROM courses c ORDER BY c.name");
include 'header.php';
?>
<h1>Courses</h1>

<form method="post" class="card inline-form">
  <input type="text" name="name" placeholder="Course name" required>
  <input type="text" name="duration" placeholder="Duration (e.g. 6 months)">
  <button type="submit">Add Course</button>
</form>

<table>
  <tr><th>Course</th><th>Duration</th><th>Students</th><th>Action</th></tr>
  <?php while ($c = $courses->fetch_assoc()): ?>
  <tr>
    <td><?= e($c['name']) ?></td>
    <td><?= e($c['duration']) ?></td>
    <td><?= $c['total'] ?></td>
    <td>
      <form method="post" onsubmit="return confirm('Delete this course?')">
        <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
        <button class="danger">Delete</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>