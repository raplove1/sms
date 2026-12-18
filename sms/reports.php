<?php
require 'config.php';
require_login();

$rows = $conn->query("
  SELECT cl.id, cl.name,
    (SELECT COUNT(*) FROM students s WHERE s.class_id = cl.id) AS students,
    (SELECT ROUND(100 * SUM(a.status = 'Present') / COUNT(*), 1)
       FROM attendance a JOIN students s ON s.id = a.student_id WHERE s.class_id = cl.id) AS att,
    (SELECT COALESCE(SUM(f.amount), 0)
       FROM fees f JOIN students s ON s.id = f.student_id WHERE s.class_id = cl.id) AS fee_total,
    (SELECT COALESCE(SUM(f.paid), 0)
       FROM fees f JOIN students s ON s.id = f.student_id WHERE s.class_id = cl.id) AS fee_paid
  FROM classes cl ORDER BY cl.name
")->fetch_all(MYSQLI_ASSOC);

$labels = array_column($rows, 'name');
$att    = array_map(fn($r) => (float)($r['att'] ?? 0), $rows);

$class_id = (int)($_GET['class_id'] ?? 0);
$detail = [];
if ($class_id) {
    $stmt = $conn->prepare("
      SELECT s.name,
        (SELECT ROUND(100 * SUM(status = 'Present') / COUNT(*), 1) FROM attendance WHERE student_id = s.id) AS att,
        (SELECT COALESCE(SUM(amount - paid), 0) FROM fees WHERE student_id = s.id) AS pending
      FROM students s WHERE s.class_id = ? ORDER BY s.name");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $detail = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

include 'header.php';
?>
<h1>Reports &amp; Analytics</h1>

<div class="card">
  <h3>Attendance % by Class</h3>
  <canvas id="attChart" height="90"></canvas>
</div>

<h3>Class-wise Summary</h3>
<table>
  <tr><th>Class</th><th>Students</th><th>Attendance</th><th>Total Fees</th><th>Collected</th><th>Pending</th><th>Details</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['name']) ?></td>
    <td><?= $r['students'] ?></td>
    <td><?= $r['att'] !== null ? $r['att'] . '%' : 'N/A' ?></td>
    <td><?= number_format($r['fee_total']) ?></td>
    <td><?= number_format($r['fee_paid']) ?></td>
    <td><?= number_format($r['fee_total'] - $r['fee_paid']) ?></td>
    <td><a class="btn small" href="reports.php?class_id=<?= $r['id'] ?>">View</a></td>
  </tr>
  <?php endforeach; ?>
</table>

<?php if ($class_id): ?>
<h3>Student Details</h3>
<table>
  <tr><th>Student</th><th>Attendance</th><th>Fees Pending</th></tr>
  <?php foreach ($detail as $d): ?>
  <tr>
    <td><?= e($d['name']) ?></td>
    <td><?= $d['att'] !== null ? $d['att'] . '%' : 'N/A' ?></td>
    <td><?= number_format($d['pending']) ?></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$detail): ?><tr><td colspan="3">No students in this class.</td></tr><?php endif; ?>
</table>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('attChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{ label: 'Attendance %', data: <?= json_encode($att) ?>, backgroundColor: '#1e3a8a' }]
  },
  options: { scales: { y: { beginAtZero: true, max: 100 } } }
});
</script>
<?php include 'footer.php'; ?>