<?php
session_start();  // Make sure session_start() is called at the very top

include 'connection.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user data from the database based on email
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    $user = mysqli_fetch_assoc($query);

    // Check if user exists and password matches
    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Check user role and redirect accordingly
        if ($_SESSION['role'] == 'admin') {
            header("Location: admin/dashboard.php");
            exit();  // Make sure to exit after redirection
        } elseif ($_SESSION['role'] == 'doctor') {
            header("Location: doctor/dashboard.php");
            exit();  // Make sure to exit after redirection
        } elseif ($_SESSION['role'] == 'patient') {
            header("Location: http://localhost/care_medical/care_php_frontend/book_appointment.php?id=?");
            exit();  // Make sure to exit after redirection
        } else {
            $error = "Unknown user role.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!-- HTML Login Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | CARE</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        /* Your CSS styles here */
    </style>
</head>
<body>
    <div class="container">
        <h3 class="text-center mb-4">Login</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</body>
</html>
