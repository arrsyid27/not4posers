<?php
// Script untuk reset password admin@n4p.com
require_once '../includes/config.php';
require_once '../includes/functions.php';

$new_password = 'admin123'; // Password baru
$hashed_password = hashPassword($new_password);

$email = 'admin@n4p.com';

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ? AND user_role = 'admin'");
$stmt->bind_param("ss", $hashed_password, $email);

if ($stmt->execute()) {
    echo "Password admin berhasil direset menjadi: $new_password";
} else {
    echo "Gagal reset password: " . $stmt->error;
}
$stmt->close();
$conn->close();
