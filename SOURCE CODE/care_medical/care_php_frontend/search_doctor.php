<?php
session_start();
include 'connection.php';

// Fetch cities for dropdown
$cities = mysqli_query($conn, "SELECT * FROM cities");

// Fetch specializations from doctors table
$specializations = mysqli_query($conn, "SELECT DISTINCT specialization FROM doctors");

// Handle search
$city_id = $_GET['city_id'] ?? '';
$specialization = $_GET['specialization'] ?? '';

$query = "SELECT users.*, doctors.specialization 
          FROM users 
          JOIN doctors ON users.user_id = doctors.user_id 
          WHERE users.role = 'doctor'";

if (!empty($city_id)) {
    $query .= " AND users.city_id = '$city_id'";
}
if (!empty($specialization)) {
    $query .= " AND doctors.specialization = '$specialization'";
}

$doctors = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Doctor</title>
    <link rel="stylesheet" href="../care_php_backend/assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php
include('header.php');
?>
<div class="container mt-5">
    <h2 class="mb-4">Search Doctor</h2>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-5">
            <label for="city_id" class="form-label">Select City</label>
            <select name="city_id" class="form-select">
                <option value="">All Cities</option>
                <?php while ($city = mysqli_fetch_assoc($cities)): ?>
                    <option value="<?= $city['city_id'] ?>" <?= $city_id == $city['city_id'] ? 'selected' : '' ?>>
                        <?= $city['city_name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-5">
            <label for="specialization" class="form-label">Specialization</label>
            <select name="specialization" class="form-select">
                <option value="">All Specializations</option>
                <?php while ($row = mysqli_fetch_assoc($specializations)): ?>
                    <option value="<?= $row['specialization'] ?>" <?= $specialization == $row['specialization'] ? 'selected' : '' ?>>
                        <?= $row['specialization'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <table class="table table-bordered bg-white shadow">
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Specialization</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($doctors) > 0): ?>
            <?php while ($doctor = mysqli_fetch_assoc($doctors)): ?>
                <tr>
                    <td><?= $doctor['name'] ?></td>
                    <td><?= $doctor['email'] ?></td>
                    <td><?= $doctor['phone'] ?></td>
                    <td><?= $doctor['specialization'] ?></td>
                    <td>
                        <a href="book_appointment.php?doctor_id=<?= $doctor['user_id'] ?>" class="btn btn-success btn-sm">Book Appointment</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">No doctors found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
include('footer.php');
?>
</body>
</html>
