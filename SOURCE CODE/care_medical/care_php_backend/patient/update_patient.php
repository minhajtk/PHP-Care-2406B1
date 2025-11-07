<?php
include('../connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city_id = $_POST['city_id'];
    $dob = $_POST['dob'];
    $history = $_POST['medical_history'];

    // Update users table
    $update_user = "UPDATE users SET 
                    name = '$name',
                    email = '$email',
                    phone = '$phone',
                    address = '$address',
                    city_id = '$city_id'
                    WHERE user_id = $id";

    // Update patients table
    $update_patient = "UPDATE patients SET 
                       dob = '$dob',
                       medical_history = '$history'
                       WHERE user_id = $id";

    if (mysqli_query($conn, $update_user) && mysqli_query($conn, $update_patient)) {
        header("Location: manage_patient.php?msg=updated");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
