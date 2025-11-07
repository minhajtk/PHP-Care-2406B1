<?php
include('../connection.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Patient ID not provided.";
    exit;
}

$id = $_GET['id'];

// Fetch patient details
$query = "SELECT u.*, p.dob, p.medical_history
          FROM users u
          INNER JOIN patients p ON u.user_id = p.user_id
          WHERE u.user_id = $id AND u.role = 'patient'";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Patient not found.";
    exit;
}

$row = mysqli_fetch_assoc($result);

// Fetch cities
$city_result = mysqli_query($conn, "SELECT * FROM cities");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Patient</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
  <h3>Edit Patient</h3>
  <form method="POST" action="update_patient.php">
    <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">

    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="<?= $row['name'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control" value="<?= $row['phone'] ?>">
    </div>

    <div class="mb-3">
      <label>Address</label>
      <input type="text" name="address" class="form-control" value="<?= $row['address'] ?>">
    </div>

    <div class="mb-3">
      <label>City</label>
      <select name="city_id" class="form-control" required>
        <option value="">Select City</option>
        <?php while ($city = mysqli_fetch_assoc($city_result)) { ?>
          <option value="<?= $city['city_id'] ?>" <?= ($row['city_id'] == $city['city_id']) ? 'selected' : '' ?>>
            <?= $city['city_name'] ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Date of Birth</label>
      <input type="date" name="dob" class="form-control" value="<?= $row['dob'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Medical History</label>
      <textarea name="medical_history" class="form-control" rows="4"><?= $row['medical_history'] ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="manage_patients.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
