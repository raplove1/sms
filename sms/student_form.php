<?php
require 'config.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$student = ['name' => '', 'email' => '', 'phone' => '', 'course_id' => '', 'class_id' => ''];

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    if (!$found) { die("Student not found"); }
    $student = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $phone  = trim($_POST['phone']);
    $course = $_POST['course_id'] !== '' ? (int)$_POST['course_id'] : null;
    $class  = $_POST['class_id'] !== '' ? (int)$_POST['class_id'] : null;

    if ($id) {
        $stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, course_id=?, class_id=? WHERE id=?");
        $stmt->bind_param("sssiii", $name, $email, $phone, $course, $class, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, email, phone, course_id, class_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $name, $email, $phone, $course, $class);
    }
    $stmt->execute();
    header("Location: students.php");
    exit;
}

$courses = $conn->query("SELECT id, name FROM courses ORDER BY name");
$classes = $conn->query("SELECT id, name FROM classes ORDER BY name");
include 'header.php';
?>
<h1><?= $id ? 'Edit' : 'Add' ?> Student</h1>

<form method="post" class="card form">
  <label>Name</label>
  <input type="text" name="name" value="<?= e($student['name']) ?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?= e($student['email']) ?>" required>

  <label>Phone</label>
  <input type="text" name="phone" value="<?= e($student['phone']) ?>">

  <label>Class</label>
  <select name="class_id">
    <option value="">-- None --</option>
    <?php while ($c = $classes->fetch_assoc()): ?>
      <option value="<?= $c['id'] ?>" <?= $c['id'] == $student['class_id'] ? 'selected' : '' ?>>
        <?= e($c['name']) ?>
      </option>
    <?php endwhile; ?>
  </select>

  <label>Course</label>
  <select name="course_id">
    <option value="">-- None --</option>
    <?php while ($c = $courses->fetch_assoc()): ?>
      <option value="<?= $c['id'] ?>" <?= $c['id'] == $student['course_id'] ? 'selected' : '' ?>>
        <?= e($c['name']) ?>
      </option>
    <?php endwhile; ?>
  </select>

  <button type="submit">Save</button>
  <a href="students.php">Cancel</a>
</form>
<?php include 'footer.php'; ?>