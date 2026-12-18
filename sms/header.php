<?php $current = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div class="brand">🎓 SMS</div>
    <a href="index.php"      class="<?= $current == 'index.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="students.php"   class="<?= in_array($current, ['students.php', 'student_form.php']) ? 'active' : '' ?>">Students</a>
    <a href="teachers.php"   class="<?= $current == 'teachers.php' ? 'active' : '' ?>">Teachers</a>
    <a href="classes.php"    class="<?= $current == 'classes.php' ? 'active' : '' ?>">Classes</a>
    <a href="courses.php"    class="<?= $current == 'courses.php' ? 'active' : '' ?>">Courses</a>
    <a href="timetable.php"  class="<?= $current == 'timetable.php' ? 'active' : '' ?>">Timetable</a>
    <a href="attendance.php" class="<?= $current == 'attendance.php' ? 'active' : '' ?>">Attendance</a>
    <a href="fees.php"       class="<?= $current == 'fees.php' ? 'active' : '' ?>">Fees</a>
    <a href="reports.php"    class="<?= $current == 'reports.php' ? 'active' : '' ?>">Reports</a>
    <a href="notices.php"    class="<?= $current == 'notices.php' ? 'active' : '' ?>">Notices</a>

    <a href="logout.php" class="logout">Logout</a>
  </aside>
  <main class="container">