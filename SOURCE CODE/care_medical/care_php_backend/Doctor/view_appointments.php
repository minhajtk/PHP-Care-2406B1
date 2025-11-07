<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit();
}

include '../connection.php';

$doctor_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['appointment_id'], $_POST['status'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    $update_query = "UPDATE appointments SET status = '$status' WHERE appointment_id = $appointment_id AND doctor_id = $doctor_id";
    mysqli_query($conn, $update_query);
}

$query = "SELECT a.*, u.name AS patient_name 
          FROM appointments a 
          JOIN users u ON a.patient_id = u.user_id 
          WHERE a.doctor_id = $doctor_id 
          ORDER BY a.appointment_date DESC";


$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard | Appointments</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css">
</head>
<body>

<div class="main-wrapper">
    <div class="container mt-5">
        <div class="card p-4 shadow-lg rounded-4">
            <h3 class="mb-4 text-primary fw-bold">Welcome Dr. <?= $name ?> - Your Appointments</h3>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="text-center">
                            <td><?= $row['patient_name'] ?></td>
                            <td><?= $row['appointment_date'] ?></td>
                            <td><?= $row['appointment_time'] ?></td>
                            <td>
                                <?php
                                if ($row['status'] == 'confirmed') {
                                    echo '<span class="badge bg-success">Confirmed</span>';
                                } elseif ($row['status'] == 'cancelled') {
                                    echo '<span class="badge bg-danger">Cancelled</span>';
                                } else {
                                    echo '<span class="badge bg-warning text-dark">Pending</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <form method="POST" class="d-flex justify-content-center gap-2">
                                    <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
                                    <button type="submit" name="status" value="confirmed" class="btn btn-outline-success btn-sm">Accept</button>
                                    <button type="submit" name="status" value="cancelled" class="btn btn-outline-danger btn-sm">Cancel</button>
                                    <button type="submit" name="status" value="pending" class="btn btn-outline-warning btn-sm">Pending</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/kaiadmin.min.js"></script>
</body>
</html>
