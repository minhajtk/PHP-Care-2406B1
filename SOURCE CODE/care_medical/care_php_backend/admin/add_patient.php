<?php
session_start();
include('../connection.php');

// Check if admin is logged in


if (isset($_POST['submit'])) {
    // Get the form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city_id = mysqli_real_escape_string($conn, $_POST['city_id']);
   
   $dob = mysqli_real_escape_string($conn, $_POST['dob']);
   $medical_history = mysqli_real_escape_string($conn, $_POST['medical_history']);

   
    // Profile Image Upload
   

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
    $query = "INSERT INTO `users`( `name`, `email`, `password`, `role`, `phone`, `address`, `city_id`, `dob`, `medical_history`) 
    VALUES ('$name','$email',' $password',' $patient_id',' $phone',' $address','$city_id',' $dob',' $medical_history')";

    if ($result) {
        $patient_user_id = mysqli_insert_id($conn); // Get the inserted user's ID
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
    <title>Add Patient</title>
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
      <h3 class="mb-4 text-center">ADD patient</h3>
      <div class="table-responsive">
    <form method="POST" enctype="multipart/form-data" action="add_patient.php">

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
            <label for="dob">Date Of Birth</label>
            <input type="date" name="dob" id="address" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="medical_history">Medical History</label>
            <input type="text" name="dob" id="address" class="form-control" required>
        </div>
       
          

       
       
      
        <button type="submit" name="submit" class="btn btn-primary">Add Patient</button>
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