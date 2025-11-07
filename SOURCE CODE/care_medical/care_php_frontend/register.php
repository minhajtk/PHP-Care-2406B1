<?php
session_start();
include 'connection.php';

$errors = [];
$cities = [];

// Get cities
$cityQuery = mysqli_query($conn, "SELECT city_id, city_name FROM cities");
while ($row = mysqli_fetch_assoc($cityQuery)) {
    $cities[] = $row;
}

// Form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $phone            = trim($_POST['phone'] ?? '');
    $address          = trim($_POST['address'] ?? '');
    $city_id          = $_POST['city_id'] ?? '';
    $dob              = $_POST['dob'] ?? '';
    $medical_history  = trim($_POST['medical_history'] ?? '');

    // Validate
    if (empty($name) || empty($email) || empty($password) || empty($city_id) || empty($dob)) {
        $errors[] = "Please fill all required fields.";
    }

    // Email check
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email = '".mysqli_real_escape_string($conn, $email)."'");
    if (mysqli_num_rows($check) > 0) {
        $errors[] = "Email already exists.";
    }

    // If no errors
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $role = 'patient';

        $query = "INSERT INTO users (name, email, password, role, phone, address, city_id)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ssssssi', $name, $email, $hashedPassword, $role, $phone, $address, $city_id);

        if (mysqli_stmt_execute($stmt)) {
            $user_id = mysqli_insert_id($conn);

            // Insert into patients table
            $insertPatient = "INSERT INTO patients (user_id, dob, medical_history) VALUES (?, ?, ?)";
            $stmtPatient = mysqli_prepare($conn, $insertPatient);
            mysqli_stmt_bind_param($stmtPatient, 'iss', $user_id, $dob, $medical_history);
            mysqli_stmt_execute($stmtPatient);

            header("Location: login.php?registered=1");
            exit();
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
    <title>Patient Registration | CARE</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css">
    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        .container-register {
            max-width: 480px;
            margin: 60px auto;
            background: #fff;
            padding: 35px 30px;
            border-radius: 16px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
        }

        .container-register h3 {
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
        }

        label {
            font-weight: 600;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #ced4da;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            background-color: #0056b3;
            color: white;
            transition: background-color 0.3s ease;
        }

        .btn-register:hover {
            background-color: #003d80;
        }

        .login-account {
            text-align: center;
            margin-top: 20px;
        }

        .login-account a {
            color: #0056b3;
            text-decoration: none;
            font-weight: 600;
        }

        .alert ul {
            margin-bottom: 0;
        }
    </style>
</head>
<body>

<div class="container-register">
    <h3>Patient Registration</h3>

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
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" placeholder="example@example.com" required>
        </div>

        <div class="form-group mb-3">
            <label for="password">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter a strong password" required>
        </div>

        <div class="form-group mb-3">
            <label for="phone">Phone</label>
            <input type="text" name="phone" class="form-control" placeholder="03xx-xxxxxxx">
        </div>

        <div class="form-group mb-3">
            <label for="address">Address</label>
            <input type="text" name="address" class="form-control" placeholder="Street, Area, City">
        </div>
        <div class="form-group mb-3">
    <label for="dob"><b>Date of Birth</b></label>
    <input type="date" name="dob" class="form-control" required>
</div>

<div class="form-group mb-3">
    <label for="medical_history"><b>Medical History</b></label>
    <textarea name="medical_history" class="form-control" rows="3" placeholder="Enter medical history (optional)"></textarea>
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

        <button type="submit" class="btn btn-register">Register</button>
    </form>

    <div class="login-account">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
