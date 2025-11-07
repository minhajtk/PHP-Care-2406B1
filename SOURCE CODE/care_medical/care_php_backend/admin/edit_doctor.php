<?php
session_start();
include('../connection.php');

include('header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$showModal = false;
$successMsg = "";

if (isset($_SESSION['success'])) {
    $successMsg = $_SESSION['success'];
    $showModal = true;
    unset($_SESSION['success']);
}

if (!isset($_GET['id'])) {
    echo "Doctor ID missing.";
    exit();
}

$doctor_id = $_GET['id'];

// Fetch doctor + user info
$query = "SELECT u.*, d.specialization, d.profile_details, d.availability_schedule, d.profile_image
          FROM users u
          JOIN doctors d ON u.user_id = d.user_id
          WHERE u.user_id = $doctor_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Doctor not found.";
    exit();
}

$row = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city_id = mysqli_real_escape_string($conn, $_POST['city_id']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $profile_details = mysqli_real_escape_string($conn, $_POST['profile_details']);
    $availability_schedule = mysqli_real_escape_string($conn, $_POST['availability_schedule']);

    // Handle new image upload
    $image_name = $row['profile_image'];
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $image_tmp = $_FILES['profile_image']['tmp_name'];
        $image_name = time() . '_' . basename($_FILES['profile_image']['name']);
        move_uploaded_file($image_tmp, "../uploads/" . $image_name);
    }

    // Update users table
    $update_user = "UPDATE users SET name='$name', email='$email', phone='$phone', address='$address', city_id='$city_id' WHERE user_id=$doctor_id";
    $user_result = mysqli_query($conn, $update_user);

    // Update doctors table
    $update_doctor = "UPDATE doctors SET specialization='$specialization', profile_details='$profile_details', availability_schedule='$availability_schedule', profile_image='$image_name' WHERE user_id=$doctor_id";
    $doctor_result = mysqli_query($conn, $update_doctor);

    if ($user_result && $doctor_result) {
        $_SESSION['success'] = "✅ Doctor updated successfully!";
       
        $showModal = true;
        $successMsg = $_SESSION['success'];
    }
}
?>
<?php if ($showModal): ?>
    <div id="modal" style="...">
        <?= $successMsg ?>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('modal').style.display = 'none';
            window.location.href = 'manage_doctors.php';
        }, 1500);
    </script>
<?php endif; ?>


<!-- Modal Code (shown after update) -->
<?php if ($showModal): ?>
    <div id="modal" style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); background: #d4edda; color: #155724; padding: 15px 25px; border-radius: 10px; box-shadow: 0 0 10px #ccc; z-index: 9999; font-weight: bold;">
        <?= $successMsg ?>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('modal').style.display = 'none';
        }, 1500);
    </script>
<?php endif; ?>



<!DOCTYPE html>
<html>
<head>
    <title>Edit Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Edit Doctor</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            ✅ <?= $_SESSION['success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            ❌ <?= $_SESSION['error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if ($showModal): ?>
<!-- Modal -->
<div class="modal fade show" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" style="display:block;" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="successModalLabel">Success</h5>
      </div>
      <div class="modal-body text-center">
        <?= $successMsg ?>
        <br><small>Redirecting in 2 seconds...</small>
      </div>
    </div>
  </div>
</div>

<!-- Auto-redirect script -->
<script>
    setTimeout(function () {
        window.location.href = "manage_doctor.php";
    }, 2000);
</script>

<!-- Optional backdrop fade out -->
<style>
    body {
        overflow: hidden;
    }
</style>
<?php endif; ?>


    <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="<?= $row['email'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" value="<?= $row['phone'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" value="<?= $row['address'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">City ID</label>
            <input type="number" name="city_id" value="<?= $row['city_id'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" value="<?= $row['specialization'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Profile Details</label>
            <textarea name="profile_details" class="form-control" required><?= $row['profile_details'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Availability Schedule</label>
            <textarea name="availability_schedule" class="form-control" required><?= $row['availability_schedule'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Profile Image</label><br>
            <?php if ($row['profile_image']): ?>
                <img src="../uploads/<?= $row['profile_image'] ?>" width="100" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="profile_image" class="form-control" accept="image/*">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Doctor</button>
        <a href="manage_doctor.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php
include('footer.php');
?> 


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>