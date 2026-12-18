<?php
require 'config.php';
require_login();

function one($conn, $sql) { return $conn->query($sql)->fetch_assoc()['v']; }

$students = one($conn, "SELECT COUNT(*) v FROM students");
$teachers = one($conn, "SELECT COUNT(*) v FROM teachers");
$classes  = one($conn, "SELECT COUNT(*) v FROM classes");
$courses  = one($conn, "SELECT COUNT(*) v FROM courses");

$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) v FROM attendance WHERE date = ? AND status = 'Present'");
$stmt->bind_param("s", $today);
$stmt->execute();
$present_today = $stmt->get_result()->fetch_assoc()['v'];

$pct = one($conn, "SELECT ROUND(100 * SUM(status='Present') / COUNT(*), 1) v FROM attendance");
$pct = $pct !== null ? $pct . '%' : 'N/A';

$fee_total = one($conn, "SELECT COALESCE(SUM(amount),0) v FROM fees");
$fee_paid  = one($conn, "SELECT COALESCE(SUM(paid),0) v FROM fees");

$notices = $conn->query("SELECT title, message, posted_on FROM notices ORDER BY posted_on DESC LIMIT 3");

include 'header.php';
?>
<h1>Dashboard</h1>
<div class="cards">
  <div class="card stat"><h3><?= $students ?></h3><p>Students</p></div>
  <div class="card stat"><h3><?= $teachers ?></h3><p>Teachers</p></div>
  <div class="card stat"><h3><?= $classes ?></h3><p>Classes</p></div>
  <div class="card stat"><h3><?= $courses ?></h3><p>Courses</p></div>
  <div class="card stat"><h3><?= $present_today ?></h3><p>Present Today</p></div>
  <div class="card stat"><h3><?= $pct ?></h3><p>Overall Attendance</p></div>
  <div class="card stat"><h3>Rs. <?= number_format($fee_paid) ?></h3><p>Fees Collected</p></div>
  <div class="card stat"><h3>Rs. <?= number_format($fee_total - $fee_paid) ?></h3><p>Fees Pending</p></div>
</div>

<h2>Latest Notices</h2>
<?php while ($n = $notices->fetch_assoc()): ?>
  <div class="notice">
    <h3><?= e($n['title']) ?></h3>
    <p><?= nl2br(e($n['message'])) ?></p>
    <small><?= e($n['posted_on']) ?></small>
  </div>
<?php endwhile; ?>
<?php include 'footer.php'; ?>