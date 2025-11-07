<?php
include('../connection.php');

// Fetch user details by ID
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $query = "SELECT * FROM users WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
} else {
    echo "User not found.";
    exit;
}

if (isset($_POST['submit'])) {
    // Get the form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $city_id = mysqli_real_escape_string($conn, $_POST['city_id']);
    
    // Update query
    $update_query = "UPDATE users SET name = '$name', email = '$email', phone = '$phone', address = '$address', role = '$role', city_id = '$city_id' WHERE user_id = '$user_id'";
    if (mysqli_query($conn, $update_query)) {
        header("Location: manage_users.php?msg=updated");
        exit;
    } else {
        echo "Error updating user: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-4 text-center">Edit User</h3>

    <!-- Form for editing user -->
    <form action="edit_user.php?id=<?= $user['user_id'] ?>" method="POST">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="<?= $user['name'] ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?= $user['email'] ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="<?= $user['phone'] ?>" required>
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" name="address" id="address" class="form-control" value="<?= $user['address'] ?>" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" class="form-control" required>
                <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                <option value="doctor" <?= ($user['role'] == 'doctor') ? 'selected' : '' ?>>Doctor</option>
                <option value="patient" <?= ($user['role'] == 'patient') ? 'selected' : '' ?>>Patient</option>
            </select>
        </div>

        <div class="form-group">
            <label for="city_id">City</label>
            <select name="city_id" id="city_id" class="form-control" required>
                <?php
                // Fetch cities from the database
                $cities_query = "SELECT * FROM cities";
                $cities_result = mysqli_query($conn, $cities_query);
                while ($city = mysqli_fetch_assoc($cities_result)) {
                    echo "<option value='" . $city['city_id'] . "' " . ($user['city_id'] == $city['city_id'] ? 'selected' : '') . ">" . $city['city_name'] . "</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update User</button>
    </form>
</div>

<script src="../assets/js/core/jquery.3.2.1.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
</body>
</html>
