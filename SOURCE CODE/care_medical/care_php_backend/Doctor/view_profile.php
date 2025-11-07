<?php
session_start();
include('../connection.php');

// Ensure the doctor is logged in
if (!isset($_SESSION['user_id'])) {
    die("Access denied. Please log in.");
}

$doctor_user_id = $_SESSION['user_id'];

// Updated SQL query with all required fields
$query = "SELECT d.*, u.name, u.email, u.phone, u.address, c.city_name
          FROM doctors d
          JOIN users u ON d.user_id = u.user_id
          LEFT JOIN cities c ON d.city_id = c.city_id
          WHERE d.user_id = $doctor_user_id";

$result = mysqli_query($conn, $query);
$doctor = mysqli_fetch_assoc($result);

if (!$doctor) {
    die("Doctor profile not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Profile | CARE</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css">
    <style>
        body {
            background-color: #f5f8ff;
        }
        .card {
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4">👨‍⚕️ Doctor Profile</h3>

        <div class="row">
            <div class="col-md-6">
                <p><strong>Name:</strong> <?= $doctor['name'] ?? 'Not available' ?></p>
                <p><strong>Email:</strong> <?= $doctor['email'] ?? 'Not available' ?></p>
                <p><strong>Phone:</strong> <?= $doctor['phone'] ?? 'Not available' ?></p>
                <p><strong>Address:</strong> <?= $doctor['address'] ?? 'Not available' ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>City:</strong> <?= $doctor['city_name'] ?? 'Not available' ?></p>
                <p><strong>Specialization:</strong> <?= $doctor['specialization'] ?? 'Not specified' ?></p>
                <p><strong>Profile Details:</strong> <?= $doctor['profile_details'] ?? 'No details provided' ?></p>
                <p><strong>Availability Schedule:</strong> <?= $doctor['availability_schedule'] ?? 'Not set' ?></p>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
