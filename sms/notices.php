<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $stmt = $conn->prepare("DELETE FROM notices WHERE id = ?");
        $stmt->bind_param("i", $_POST['delete_id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO notices (title, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $_POST['title'], $_POST['message']);
    }
    $stmt->execute();
    header("Location: notices.php");
    exit;
}

$notices = $conn->query("SELECT * FROM notices ORDER BY posted_on DESC");
include 'header.php';
?>
<h1>Notice Board</h1>

<form method="post" class="card form">
  <h3>Post a Notice</h3>
  <input type="text" name="title" placeholder="Title" required>
  <textarea name="message" rows="4" placeholder="Write the notice here..." required></textarea>
  <button type="submit">Post Notice</button>
</form>

<?php while ($n = $notices->fetch_assoc()): ?>
  <div class="notice">
    <h3><?= e($n['title']) ?></h3>
    <p><?= nl2br(e($n['message'])) ?></p>
    <small>Posted: <?= e($n['posted_on']) ?></small>
    <form method="post" onsubmit="return confirm('Delete this notice?')" style="margin-top:8px">
      <input type="hidden" name="delete_id" value="<?= $n['id'] ?>">
      <button class="danger small">Delete</button>
    </form>
  </div>
<?php endwhile; ?>
<?php include 'footer.php'; ?>