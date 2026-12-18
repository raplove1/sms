<?php
require 'config.php';
$user = "admin";
$hash = password_hash("admin123", PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT IGNORE INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $user, $hash);
$stmt->execute();
echo "Admin created. Username: admin, Password: admin123. Now delete setup.php!";