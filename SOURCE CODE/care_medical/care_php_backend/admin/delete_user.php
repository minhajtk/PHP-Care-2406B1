// delete_user.php

<?php 
session_start();
include('../connection.php');

$user_id = $_GET['id'];

// Delete related records first
mysqli_query($conn, "DELETE FROM doctor_availability WHERE doctor_id = '$user_id'");
mysqli_query($conn, "DELETE FROM doctors WHERE user_id = '$user_id'");

// Then delete from users table
mysqli_query($conn, "DELETE FROM users WHERE user_id = '$user_id'");

$_SESSION['success'] = "Doctor deleted successfully!";
header("Location: manage_users.php");
exit();
?>