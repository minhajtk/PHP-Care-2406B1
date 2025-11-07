<?php
include('../connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<style>


</style>
<?php
include('header.php');
?> 

<!-- Page content wrapper -->
<div class="container mt-4">
  <div class="row">
    <div class="col-md-2 sidebar" style="position: fixed; top: 70px; left: 0; height: 100vh; padding: 5px; z-index: 1;">
      <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-10" style="margin-left: 13.6667%; width: 95.3333%;" >
      <h3 class="mb-4 text-center">Manage Doctors</h3>
      <div class="table-responsive">
        <table class="table table-bordered  table table-striped table-bordered table-hover" style="table-layout: fixed; width: 100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>City</th>
               
                
                <th>Availability</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = "SELECT u.*, d.specialization, d.profile_details, d.availability_schedule, c.city_name
                  FROM users u
                  LEFT JOIN doctors d ON u.user_id = d.user_id
                  LEFT JOIN cities c ON u.city_id = c.city_id
                  WHERE u.role = 'doctor'";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['user_id']}</td>";
            echo "<td>{$row['name']}</td>";
            echo "<td>{$row['email']}</td>";
            echo "<td>{$row['phone']}</td>";
            echo "<td>{$row['address']}</td>";
            echo "<td>{$row['city_name']}</td>";
          
        
            echo "<td>{$row['availability_schedule']}</td>";
            echo "<td>
                    <a href='edit_doctor.php?id={$row['user_id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <button class='btn btn-danger btn-sm delete-doctor' data-id='{$row['user_id']}'>Delete</button>
                  </td>";
            echo "</tr>";
        }
        ?>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
    $(document).on('click', '.delete-doctor', function () {
        if (confirm("Are you sure you want to delete this doctor?")) {
            let userId = $(this).data('id');
            let row = $(this).closest('tr');

            $.ajax({
                url: 'delete_user.php',
                type: 'POST',
                data: { id: userId },
                success: function () {
                    row.remove();
                    $('#modalMessage').html(`<div class="alert alert-success">Doctor deleted successfully!</div>`);
                    $('#messageModal').modal('show');
                },
                error: function () {
                    $('#modalMessage').html(`<div class="alert alert-danger">Something went wrong!</div>`);
                    $('#messageModal').modal('show');
                }
            });
        }
    });
</script>
<?php
include('footer.php');
?> 

<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
</body>
</html>
