<?php
session_start();
include('../connection.php');

// if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'doctor') {
//     header("Location: ../login.php");
//     exit;
// }

// if (isset($_SESSION['user']) && isset($_SESSION['user']['id'])) {
//     $user_id = $_SESSION['user']['id'];
// } else {
//     // Redirect or show error
//     die("User not logged in.");
// }


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $day = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $insert = "INSERT INTO doctor_availability (doctor_id, day, start_time, end_time) 
               VALUES ('$doctor_id', '$day', '$start_time', '$end_time')";

    if (mysqli_query($conn, $insert)) {
        echo "Availability set successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>🕒 Set Availability</h2>
<form method="POST">
    <label>Day:</label>
    <select name="day" required>
        <option value="">Select Day</option>
        <option>Monday</option>
        <option>Tuesday</option>
        <option>Wednesday</option>
        <option>Thursday</option>
        <option>Friday</option>
        <option>Saturday</option>
        <option>Sunday</option>
    </select><br><br>

    <label>Start Time:</label>
    <input type="time" name="start_time" required><br><br>

    <label>End Time:</label>
    <input type="time" name="end_time" required><br><br>

    <button type="submit">Save Availability</button>
</form>
