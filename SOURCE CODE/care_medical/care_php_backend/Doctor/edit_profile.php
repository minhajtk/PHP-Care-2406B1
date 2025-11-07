

<!-- // Check login -->
<?php
session_start();
include('../connection.php');

if (!isset($_SESSION['user_id'])) {
    die("Access denied. Please log in first.");
}

$doctor_user_id = $_SESSION['user_id'];

$query = "SELECT * FROM doctors WHERE user_id = $doctor_user_id";
$result = mysqli_query($conn, $query);



// Fetch current details
$query = "SELECT d.*, u.name, u.email, u.phone, u.address, u.city_id 
          FROM doctors d 
          JOIN users u ON d.user_id = u.user_id 
          WHERE d.user_id = $doctor_user_id";

$result = mysqli_query($conn, $query);
$doctor = mysqli_fetch_assoc($result);

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city_id = $_POST['city_id'];
    $specialization = $_POST['specialization'];
    $profile_details = $_POST['profile_details'];
    $availability_schedule = $_POST['availability_schedule'];

    // Update users table
    mysqli_query($conn, "UPDATE users SET name='$name', phone='$phone', address='$address', city_id=$city_id WHERE user_id=$doctor_user_id");

    // Update doctors table
    mysqli_query($conn, "UPDATE doctors SET specialization='$specialization', profile_details='$profile_details', availability_schedule='$availability_schedule' WHERE user_id=$doctor_user_id");

    echo "<p>✅ Profile updated successfully!</p>";
    // Optionally redirect: header("Location: view_profile.php");
}
?>

<h2>✏️ Edit Profile</h2>
<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $doctor['name'] ?>" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" value="<?= $doctor['phone'] ?>" required><br><br>

    <label>Address:</label><br>
    <input type="text" name="address" value="<?= $doctor['address'] ?>" required><br><br>

    <label>City:</label><br>
    <select name="city_id" required>
        <?php
        $cities = mysqli_query($conn, "SELECT * FROM cities");
        while ($city = mysqli_fetch_assoc($cities)) {
            $selected = $doctor['city_id'] == $city['city_id'] ? "selected" : "";
            echo "<option value='{$city['city_id']}' $selected>{$city['city_name']}</option>";
        }
        ?>
    </select><br><br>

    <label>Specialization:</label><br>
    <input type="text" name="specialization" value="<?= $doctor['specialization'] ?>" required><br><br>

    <label>Profile Details:</label><br>
    <textarea name="profile_details" rows="3"><?= $doctor['profile_details'] ?></textarea><br><br>

    <label>Availability Schedule:</label><br>
    <textarea name="availability_schedule" rows="3"><?= $doctor['availability_schedule'] ?></textarea><br><br>

    <button type="submit">Update Profile</button>
</form>
