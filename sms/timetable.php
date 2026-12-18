<?php
require 'config.php';
require_login();

$days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
$class_id = (int)($_POST['class_id'] ?? $_GET['class_id'] ?? 0);

$classes  = $conn->query("SELECT id, name FROM classes ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$teachers = $conn->query("SELECT id, name, subject FROM teachers ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $class_id) {
    $del = $conn->prepare("DELETE FROM timetable WHERE class_id = ? AND day_name = ? AND period = ?");
    $ins = $conn->prepare("INSERT INTO timetable (class_id, day_name, period, subject, teacher_id)
                           VALUES (?, ?, ?, ?, ?)
                           ON DUPLICATE KEY UPDATE subject = VALUES(subject), teacher_id = VALUES(teacher_id)");
    foreach ($days as $day) {
        for ($p = 1; $p <= 8; $p++) {
            $subject = trim($_POST['subject'][$day][$p] ?? '');
            $tid = ($_POST['teacher'][$day][$p] ?? '') !== '' ? (int)$_POST['teacher'][$day][$p] : null;
            if ($subject === '') {
                $del->bind_param("isi", $class_id, $day, $p);
                $del->execute();
            } else {
                $ins->bind_param("isisi", $class_id, $day, $p, $subject, $tid);
                $ins->execute();
            }
        }
    }
    $saved = true;
}

$grid = [];
if ($class_id) {
    $stmt = $conn->prepare("SELECT day_name, period, subject, teacher_id FROM timetable WHERE class_id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $grid[$r['day_name']][$r['period']] = $r;
    }
}

include 'header.php';
?>
<h1>Timetable</h1>
<?php if ($saved): ?><p class="success">Timetable saved.</p><?php endif; ?>

<form method="get" class="toolbar">
  <select name="class_id" onchange="this.form.submit()">
    <option value="">-- Select class --</option>
    <?php foreach ($classes as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $c['id'] == $class_id ? 'selected' : '' ?>><?= e($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
</form>
</form>

<?php if ($class_id): ?>
<form method="post">
  <input type="hidden" name="class_id" value="<?= $class_id ?>">
  <div class="tt-wrap">
  <table class="tt">
    <tr>
      <th>Period</th>
      <?php foreach ($days as $d): ?><th><?= $d ?></th><?php endforeach; ?>
    </tr>
    <?php for ($p = 1; $p <= 8; $p++): ?>
    <tr>
      <th>Period <?= $p ?></th>
      <?php foreach ($days as $d): $cell = $grid[$d][$p] ?? null; ?>
      <td>
        <input type="text" name="subject[<?= $d ?>][<?= $p ?>]" placeholder="Subject"
               value="<?= e($cell['subject'] ?? '') ?>">
        <select name="teacher[<?= $d ?>][<?= $p ?>]">
          <option value="">Teacher</option>
          <?php foreach ($teachers as $t): ?>
            <option value="<?= $t['id'] ?>" <?= ($cell['teacher_id'] ?? null) == $t['id'] ? 'selected' : '' ?>>
              <?= e($t['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </td>
      <?php endforeach; ?>
    </tr>
    <?php endfor; ?>
  </table>
  </div>
  <button type="submit">Save Timetable</button>
</form>
<?php else: ?>
  <p>Select a class to view or edit its timetable. Leave a subject empty to clear a period.</p>
<?php endif; ?>
<?php include 'footer.php'; ?>