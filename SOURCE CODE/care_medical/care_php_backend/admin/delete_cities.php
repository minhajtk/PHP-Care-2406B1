<?php
include('../connection.php');

// Delete city if delete request is made
if (isset($_GET['delete'])) {
    $city_id = intval($_GET['delete']);
    $delete = mysqli_query($conn, "DELETE FROM cities WHERE city_id = $city_id");

    if ($delete) {
        $message = "City deleted successfully.";
    } else {
        $message = "Failed to delete city.";
    }
}

// Fetch all cities
$result = mysqli_query($conn, "SELECT * FROM cities");
$cities = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Cities</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Delete Cities</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>City ID</th>
                <th>City Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cities as $city): ?>
                <tr>
                    <td><?= $city['city_id'] ?></td>
                    <td><?= $city['city_name'] ?></td>
                    <td>
                        <a href="?delete=<?= $city['city_id'] ?>"
                           onclick="return confirm('Are you sure you want to delete this city?');"
                           class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
