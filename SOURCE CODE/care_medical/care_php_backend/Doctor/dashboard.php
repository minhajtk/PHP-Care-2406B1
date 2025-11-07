<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit();
}
include ('../connection.php');

$doctor_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Status update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'], $_POST['status'])) {
    $appointment_id = $_POST['appointment_id'];
    $new_status = $_POST['status'];
    mysqli_query($conn, "UPDATE appointments SET status='$new_status' WHERE appointment_id=$appointment_id AND doctor_id=$doctor_id");
}

// Appointment counts
$result = mysqli_query($conn, "SELECT 
    SUM(status='pending') AS pending,
    SUM(status='confirmed') AS confirmed,
    SUM(status='cancelled') AS cancelled 
    FROM appointments WHERE doctor_id = $doctor_id");
$counts = mysqli_fetch_assoc($result);

// Today's Appointments
$today = date('Y-m-d');
$today_query = mysqli_query($conn, "SELECT * FROM appointments WHERE doctor_id=$doctor_id AND appointment_date='$today'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard | CARE</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css">
</head>
<body>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-2 sidebar" style="position: fixed; top: 70px; left: 0; height: 100vh; padding: 5px; z-index: 1;">
      <?php include 'sidebar.php'; ?>
    </div> <div class="col-md-10" style="margin-left: 13.6667%; width: 95.3333%;" >
   
      <div class="table-responsive">
<div class="container mt-5">
    <h2 class="mb-4">Welcome,  <?= $name ?></h2>

    <div class="row g-4 mb-4">
        <!-- Cards for counts -->
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Pending</h5>
                    <p class="card-text fs-4"><?= $counts['pending'] ?? 0 ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Confirmed</h5>
                    <p class="card-text fs-4"><?= $counts['confirmed'] ?? 0 ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Cancelled</h5>
                    <p class="card-text fs-4"><?= $counts['cancelled'] ?? 0 ?></p>
                </div>
            </div>
        </div>
    </div>

  
       
   
</div>
</body>
</html>
