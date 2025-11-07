<?php
include '../connection.php'; // ya jahan connection wali file hai uska correct path do

// Admin email set karo jiska password update karna hai
$admin_email = 'mubeenahmed@gmail.com';

// New password (plain text)
$new_password = 'ahmed123';

// Password ko hash karo
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update query
$query = "UPDATE users SET password = '$hashed_password' WHERE email = '$admin_email' AND role = 'admin'";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "✅ Admin password updated successfully.";
} else {
    echo "❌ Failed to update password: " . mysqli_error($conn);
}
?>
