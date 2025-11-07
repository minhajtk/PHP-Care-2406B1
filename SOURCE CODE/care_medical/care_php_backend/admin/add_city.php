
<?php

include('../connection.php');


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $city_name = $_POST['city_name'];
    mysqli_query($conn, "INSERT INTO cities (city_name) VALUES ('$city_name')");
    header("Location: add_city.php?success=1");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add City</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/kaiadmin.min.css">
<link rel="stylesheet" href="<?= $_SERVER['DOCUMENT_ROOT'] ?>/care_php_backend/assets/css/bootstrap.min.css">
<link rel="stylesheet" href="/care_php_backend/assets/css/bootstrap.min.css">

<body>
<div class="container mt-5">
    <h3>Add City</h3>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">City added successfully!</div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>City Name</label>
            <input type="text" name="city_name" class="form-control" required>
        </div>
        <button class="btn btn-primary mt-2">Add City</button>
    </form>
</div>
</body>
</html>
