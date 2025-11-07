
<?php
include('header.php');
?>
<?php
session_start();
include 'connection.php';

// Patient must be logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: http://localhost/care_medical/care_php_backend/login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];
$doctor_id = $_GET['doctor_id'] ?? null;

if (!$doctor_id) {
    echo "Doctor not selected.";
    exit();
}

// Doctor Info
$doctor_query = mysqli_query($conn, "SELECT name FROM users WHERE user_id = '$doctor_id' AND role = 'doctor'");
$doctor = mysqli_fetch_assoc($doctor_query);
if (!$doctor) {
    echo "<div class='alert alert-danger'>⚠️ Doctor not found.</div>";
    exit();
}


// Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];

    $insert = mysqli_query($conn, "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) 
                                   VALUES ('$patient_id', '$doctor_id', '$date', '$time', 'pending')");

    if ($insert) {
        $success = "Appointment booked successfully!";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
    
    
if (!$doctor) {
    echo "⚠️ Doctor not found.";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Book Appointment with <strong><?= $doctor['name'] ?></strong></h3>

    <?php if (!empty($success)):
    echo "<script>alert('Your Request successfully sent'); 
    window.location.href='search_doctor.php';</script>";

?>
        <!-- <div class="alert alert-success"><?= $success ?></div> -->
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-4 shadow rounded mt-4" style="max-width: 500px;">
        <div class="mb-3">
            <label for="date" class="form-label">Select Date</label>
            <input type="date" name="date" class="form-control" required min="<?= date('Y-m-d') ?>">
        </div>

        <div class="mb-3">
            <label for="time" class="form-label">Select Time</label>
            <input type="time" name="time" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Book Appointment</button>
        <a href="search_doctor.php" class="btn btn-secondary ms-2">Back</a>
    </form>
</div>
</body>
</html>
