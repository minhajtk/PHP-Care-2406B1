<?php
session_start();
include('../connection.php');

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['submit'])) {
    // Get the form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $city_id = mysqli_real_escape_string($conn, $_POST['city_id']);
    $department_id = mysqli_real_escape_string($conn, $_POST['department_id']);
    $profile_details = mysqli_real_escape_string($conn, $_POST['profile_details']);
    $availability_schedule = mysqli_real_escape_string($conn, $_POST['availability_schedule']);

    // Profile Image Upload
    $image_name = '';
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $image_tmp = $_FILES['profile_image']['tmp_name'];
        $image_name = time() . '_' . basename($_FILES['profile_image']['name']);
        $target_path = "../uploads/" . $image_name;
        move_uploaded_file($image_tmp, $target_path);
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $email_check_query = "SELECT * FROM users WHERE email = '$email'";
    $email_check_result = mysqli_query($conn, $email_check_query);
    if (mysqli_num_rows($email_check_result) > 0) {
        $_SESSION['success'] = "⚠️ This email already exists!";
        header("Location: dashboard.php");
        exit();
    }

    // Insert into users table first
    $query = "INSERT INTO users (name, email, password, phone, address, role, city_id)
              VALUES ('$name', '$email', '$hashed_password', '$phone', '$address', 'doctor', '$city_id')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $doctor_user_id = mysqli_insert_id($conn); // Get the inserted user's ID

        // Now insert into doctors table
        $query2 = "INSERT INTO doctors (user_id, specialization, profile_details, availability_schedule, profile_image, dept_id)
                   VALUES ('$doctor_user_id', '$specialization', '$profile_details', '$availability_schedule', '$image_name', '$department_id')";
        $result2 = mysqli_query($conn, $query2);

        if ($result2) {
            echo "<div class='alert alert-success'>Doctor added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error adding doctor details: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Error adding doctor: " . mysqli_error($conn) . "</div>";
    }
}
?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success text-center shadow p-3 mb-4 rounded" style="font-size: 18px; animation: fadeIn 1s ease-in-out;">
        <strong>✅ <?= $_SESSION['success']; ?></strong>
    </div>
    <style>
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-10px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Doctor</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<?php
include('header.php');
?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-2 sidebar" style="position: fixed; top: 70px; left: 0; height: 100vh; padding: 5px; z-index: 1;">
      <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-10" style="margin-left: 13.6667%; width: 95.3333%;" >
      <h3 class="mb-4 text-center">ADD Doctors</h3>
      <div class="table-responsive">
    <form method="POST" enctype="multipart/form-data" action="add_doctor.php">

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" name="address" id="address" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="specialization">Specialization</label>
            <input type="text" name="specialization" id="specialization" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="city_id">City</label>
            <select name="city_id" id="city_id" class="form-control" required>
                <option value="">Select City</option>
                <?php
                $cities_query = "SELECT * FROM cities";
                $cities_result = mysqli_query($conn, $cities_query);
                while ($city = mysqli_fetch_assoc($cities_result)) {
                    echo "<option value='" . $city['city_id'] . "'>" . $city['city_name'] . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="department_id">Department</label>
            <select name="department_id" id="department_id" class="form-control" required>
                <option value="">Select Department</option>
                <?php
                $dept_query = "SELECT * FROM departments";
                $dept_result = mysqli_query($conn, $dept_query);
                while ($department = mysqli_fetch_assoc($dept_result)) {
                    echo "<option value='{$department['dept_id']}'>{$department['dept_name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="profile_details">Profile Details</label>
            <textarea id="profile_details" name="profile_details" class="form-control" rows="4" required></textarea>
        </div>

        <div class="form-group">
            <label for="availability_schedule">Availability Schedule</label>
            <textarea id="availability_schedule" name="availability_schedule" class="form-control" rows="4" required></textarea>
        </div>

        <div class="form-group">
            <label>Profile Image</label>
            <input type="file" name="profile_image" class="form-control" accept="image/*">
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Add Doctor</button>
    </form>
</div>
</div>
</div>
<?php
include('footer.php');
?>
<script src="../assets/js/core/jquery.3.2.1.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
</body>
</html>
