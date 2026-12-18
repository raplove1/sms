<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $stmt = $conn->prepare("DELETE FROM fees WHERE id = ?");
        $stmt->bind_param("i", $_POST['delete_id']);
    } elseif (isset($_POST['pay_id'])) {
        $stmt = $conn->prepare("UPDATE fees SET paid = LEAST(amount, paid + ?) WHERE id = ?");
        $amt = (float)$_POST['pay_amount'];
        $stmt->bind_param("di", $amt, $_POST['pay_id']);
    } else {
        $due = $_POST['due_date'] !== '' ? $_POST['due_date'] : null;
        $amount = (float)$_POST['amount'];
        $stmt = $conn->prepare("INSERT INTO fees (student_id, title, amount, due_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $_POST['student_id'], $_POST['title'], $amount, $due);
    }
    $stmt->execute();
    header("Location: fees.php");
    exit;
}

$tot = $conn->query("SELECT COALESCE(SUM(amount),0) a, COALESCE(SUM(paid),0) p FROM fees")->fetch_assoc();
$students = $conn->query("SELECT s.id, s.name, cl.name AS class_name
                          FROM students s LEFT JOIN classes cl ON cl.id = s.class_id ORDER BY s.name");
$fees = $conn->query("SELECT f.*, s.name AS sname, cl.name AS cname
                      FROM fees f JOIN students s ON s.id = f.student_id
                      LEFT JOIN classes cl ON cl.id = s.class_id
                      ORDER BY f.id DESC");
include 'header.php';
?>
<h1>Fees</h1>

<div class="cards">
  <div class="card stat"><h3>Rs. <?= number_format($tot['a']) ?></h3><p>Total Fees</p></div>
  <div class="card stat"><h3>Rs. <?= number_format($tot['p']) ?></h3><p>Collected</p></div>
  <div class="card stat"><h3>Rs. <?= number_format($tot['a'] - $tot['p']) ?></h3><p>Pending</p></div>
</div>

<form method="post" class="card form">
  <h3>Add Fee</h3>
  <select name="student_id" required>
    <option value="">-- Select student --</option>
    <?php while ($s = $students->fetch_assoc()): ?>
      <option value="<?= $s['id'] ?>"><?= e($s['name']) ?> (<?= e($s['class_name'] ?? 'No class') ?>)</option>
    <?php endwhile; ?>
  </select>
  <input type="text" name="title" placeholder="Fee title (e.g. Tuition - January)" required>
  <input type="number" name="amount" step="0.01" min="0" placeholder="Amount" required>
  <label>Due date</label>
  <input type="date" name="due_date">
  <button type="submit">Add Fee</button>
</form>

<table>
  <tr><th>Student</th><th>Class</th><th>Fee</th><th>Amount</th><th>Paid</th><th>Due</th><th>Status</th><th>Pay</th><th></th></tr>
  <?php while ($f = $fees->fetch_assoc()):
      if ($f['paid'] >= $f['amount'])      { $st = 'Paid';    $cls = 'paid'; }
      elseif ($f['paid'] > 0)              { $st = 'Partial'; $cls = 'partial'; }
      else                                 { $st = 'Unpaid';  $cls = 'unpaid'; }
  ?>
  <tr>
    <td><?= e($f['sname']) ?></td>
    <td><?= e($f['cname'] ?? '—') ?></td>
    <td><?= e($f['title']) ?></td>
    <td><?= number_format($f['amount'], 2) ?></td>
    <td><?= number_format($f['paid'], 2) ?></td>
    <td><?= e($f['due_date'] ?? '—') ?></td>
    <td><span class="badge <?= $cls ?>"><?= $st ?></span></td>
    <td>
      <?php if ($st !== 'Paid'): ?>
      <form method="post" class="pay-form">
        <input type="hidden" name="pay_id" value="<?= $f['id'] ?>">
        <input type="number" name="pay_amount" step="0.01" min="1" placeholder="Amount" required>
        <button class="small">Pay</button>
      </form>
      <?php endif; ?>
    </td>
    <td>
      <form method="post" onsubmit="return confirm('Delete this fee record?')">
        <input type="hidden" name="delete_id" value="<?= $f['id'] ?>">
        <button class="danger small">X</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>