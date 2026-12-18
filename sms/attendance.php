<?php
require 'config.php';
require_login();

$date = $_POST['date'] ?? $_GET['date'] ?? date('Y-m-d');
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE status = VALUES(status)");
    foreach ($_POST['status'] as $sid => $status) {
        $sid = (int)$sid;
        $status = $status === 'Present' ? 'Present' : 'Absent';
        $stmt->bind_param("iss", $sid, $date, $status);
        $stmt->execute();
    }
    $saved = true;
}

$stmt = $conn->prepare("SELECT s.id, s.name, c.name AS course, a.status
                        FROM students s
                        LEFT JOIN courses c ON c.id = s.course_id
                        LEFT JOIN attendance a ON a.student_id = s.id AND a.date = ?
                        ORDER BY s.name");
$stmt->bind_param("s", $date);
$stmt->execute();
$students = $stmt->get_result();

include 'header.php';
?>
<h1>Attendance</h1>
<?php if ($saved): ?><p class="success">Attendance saved for <?= e($date) ?></p><?php endif; ?>

<form method="get" class="toolbar">
  <input type="date" name="date" value="<?= e($date) ?>">
  <button>Load</button>
</form>

<form method="post">
  <input type="hidden" name="date" value="<?= e($date) ?>">
  <table>
    <tr><th>Student</th><th>Course</th><th>Present</th><th>Absent</th></tr>
    <?php while ($s = $students->fetch_assoc()): ?>
    <tr>
      <td><?= e($s['name']) ?></td>
      <td><?= e($s['course'] ?? '—') ?></td>
      <td><input type="radio" name="status[<?= $s['id'] ?>]" value="Present"
                 <?= ($s['status'] ?? 'Present') === 'Present' ? 'checked' : '' ?>></td>
      <td><input type="radio" name="status[<?= $s['id'] ?>]" value="Absent"
                 <?= ($s['status'] ?? '') === 'Absent' ? 'checked' : '' ?>></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <button type="submit">Save Attendance</button>
</form>
<?php include 'footer.php'; ?>