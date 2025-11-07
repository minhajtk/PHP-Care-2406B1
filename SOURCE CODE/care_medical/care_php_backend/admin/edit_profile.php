<?php
session_start();
include '../connection.php';

// Redirect if not logged in or not a patient
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
//     header("Location: ../login.php");
//     exit();
// }

$user_id = $_SESSION['user_id'];

// Get current user data
$query = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $user_id");
$user = mysqli_fetch_assoc($query);

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update = mysqli_query($conn, "UPDATE users SET name='$name', phone='$phone', address='$address' WHERE user_id = $user_id");

    if ($update) {
        $success = "Profile updated successfully.";
        $_SESSION['name'] = $name;
        $user['name'] = $name;
        $user['phone'] = $phone;
        $user['address'] = $address;
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Patient</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Profile</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group mb-3">
            <label><b>Name</b></label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Phone</b></label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Address</b></label>
            <textarea name="address" class="form-control" required><?= htmlspecialchars($user['address']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </form>
</div>
</body>
</html>
