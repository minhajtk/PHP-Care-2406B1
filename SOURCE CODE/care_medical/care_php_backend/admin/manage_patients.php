<?php
include '../connection.php';


// Fetch all patients
$patients = mysqli_query($conn, "
    SELECT u.*, c.city_name 
    FROM users u 
    LEFT JOIN cities c ON u.city_id = c.city_id 
    WHERE u.role = 'patient'
");

// Delete patient
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE user_id = $id AND role = 'patient'");
    header("Location: manage_patients.php");
    exit();

     if (isset($_GET['msg']) && $_GET['msg'] == 'updated') { ?>
        <div class="alert alert-success">Patient updated successfully!</div>
      <?php } 
      
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Patients</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="container mt-5">
<?php
include('header.php');
?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-2 sidebar" style="position: fixed; top: 70px; left: 0; height: 100vh; padding: 5px; z-index: 1;">
      <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-10" style="margin-left: 13.6667%; width: 95.3333%;" >
      <h3 class="mb-4 text-center">Manage Patients</h3>
      <div class="table-responsive">

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; while ($row = mysqli_fetch_assoc($patients)): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td><?= $row['city_name'] ?></td>
                    <td><?= $row['address'] ?></td>
                    <td>
                        <a href="edit_patient.php?id=<?= $row['user_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="manage_patients.php?delete=<?= $row['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
