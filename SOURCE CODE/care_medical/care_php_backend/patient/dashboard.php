<?php
session_start();

// Check if user is logged in and is a patient
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
//     header("Location: ../login.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h2>
        <p>You are logged in as <strong>Patient</strong>.</p>

        <div class="mt-4">
            <a href="view_profile.php" class="btn btn-primary">View Profile</a>
            <a href="edit_profile.php" class="btn btn-info">Edit Profile</a>
            <a href="search_doctor.php" class="btn btn-success">Search Doctor</a>
            <a href="view_appointments.php" class="btn btn-warning">View Appointments</a>
            <a href="../logout.php" class="btn btn-danger">Logout</a
