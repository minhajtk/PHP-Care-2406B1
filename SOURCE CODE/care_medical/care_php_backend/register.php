<?php
session_start();
include 'connection.php';

$errors = [];
$cities = [];

// Fetch all cities from the database
$cityQuery = mysqli_query($conn, "SELECT city_id, city_name FROM cities");
while ($row = mysqli_fetch_assoc($cityQuery)) {
    $cities[] = $row;

}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $address  = $_POST['address'] ?? '';
    $city_id  = $_POST['city_id'] ?? '';

    // Password Hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Validation (basic)
    if (empty($name) || empty($email) || empty($password) || empty($role) || empty($city_id)) {
        $errors[] = "Please fill all required fields.";
    }

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $errors[] = "Email already exists.";
    }

    // Insert only if no errors
    if (empty($errors)) {
        $query = "INSERT INTO users (name, email, password, role, phone, address, city_id)
                  VALUES ('$name', '$email', '$hashedPassword', '$role', '$phone', '$address', '$city_id')";

        $insert = mysqli_query($conn, $query);

        if ($insert) {
            header("Location: login.php?registered=1");
            exit(); // ✅ Important
        } else {
            $errors[] = "Registration failed. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | CARE</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container-register {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border-radius: 12px;
        }

        .btn-register {
            width: 100%;
            padding: 10px;
            font-weight: bold;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container-register">
    <h3 class="text-center mb-4">Register</h3>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group mb-3">
            <label for="name"><b>Name</b></label>
            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
        </div>

        <div class="form-group mb-3">
            <label for="email"><b>Email</b></label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>

        <div class="form-group mb-3">
            <label for="password"><b>Password</b></label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>

        <div class="form-group mb-3">
            <label for="role"><b>Role</b></label>
            <select name="role" class="form-control" required>
                <option value="">-- Select Role --</option>
                <option value="admin">Admin</option>
                <option value="doctor">Doctor</option>
                <option value="patient">Patient</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="phone"><b>Phone</b></label>
            <input type="text" name="phone" class="form-control" placeholder="Enter your phone number">
        </div>

        <div class="form-group mb-3">
            <label for="address"><b>Address</b></label>
            <input type="text" name="address" class="form-control" placeholder="Enter your address">
        </div>

        <div class="form-group mb-3">
            <label for="city_id"><b>Select City</b></label>
            <select name="city_id" class="form-control" required>
                <option value="">-- Select City --</option>
                <?php foreach ($cities as $city): ?>
                    <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group mb-3">
            <button type="submit" class="btn btn-primary btn-register">Register</button>
        </div>
    </form>

    <div class="login-account">
        <span>Already have an account?</span>
        <a href="login.php">Login here</a>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
