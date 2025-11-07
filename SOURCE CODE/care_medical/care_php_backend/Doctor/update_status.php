<?php
session_start();
include('../connection.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'doctor') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    $query = "UPDATE appointments SET status='$status' WHERE appointment_id=$appointment_id";
    if (mysqli_query($conn, $query)) {
        header("Location: view_appointments.php?msg=Status updated successfully");
    } else {
        echo "Error updating status: " . mysqli_error($conn);
    }
}
?>
