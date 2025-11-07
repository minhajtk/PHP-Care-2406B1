<?php
session_start();
include('../connection.php');

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT u.user_id, u.name, u.email, u.phone, u.address, u.dob, u.medical_history
          FROM users u
          WHERE u.role = 'patient'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $patients = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
  $patients = [];
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Patient - View Profile | CARE Group</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />

  <!-- Favicon -->
  <link rel="icon" href="../assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

  <!-- Fonts and icons -->
  <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: { families: ["Public Sans:300,400,500,600,700"] },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["../assets/css/fonts.min.css"],
      },
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/plugins.min.css" />
  <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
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
      <h3 class="mb-4 text-center">PATIENTS PROFILE</h3>
      <div class="table-responsive">


<table class="table table-bordered">
  <thead>
    <tr>
      <th>#</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Address</th>
      <th>DOB</th>
      <th>Medical History</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($patients as $patient) { ?>
      <tr>
        <td><?php echo $patient['user_id']; ?></td>
        <td><?php echo $patient['name']; ?></td>
        <td><?php echo $patient['email']; ?></td>
        <td><?php echo $patient['phone']; ?></td>
        <td><?php echo $patient['address']; ?></td>
        <td><?php echo $patient['dob']; ?></td>
        <td><?php echo $patient['medical_history']; ?></td>
      </tr>
    <?php } ?>
  </tbody>
</table>

  <!-- JS Files -->
  <script src="../assets/js/core/jquery.3.2.1.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>
  <script src="../assets/js/kaiadmin.min.js"></script>
</body>
</html>
