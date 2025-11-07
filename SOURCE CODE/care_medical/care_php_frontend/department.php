<?php
include('header.php');
?>




<?php
include 'connection.php';

// Get slug from URL
$slug = isset($_GET['dept']) ? $_GET['dept'] : '';

if ($slug == '') {
    echo "⚠️ No department selected.";
    exit();
}

// Find department ID by slug
$dept_query = mysqli_query($conn, "SELECT dept_id, dept_name FROM departments WHERE slug = '$slug'");
$dept_data = mysqli_fetch_assoc($dept_query);

if (!$dept_data) {
    echo "⚠️ Invalid department.";
    exit();
}

$dept_id = $dept_data['dept_id'];
$dept_name = $dept_data['dept_name'];

echo "<h2>Doctors in $dept_name Department</h2>";

// Get doctors of this department
$query = mysqli_query($conn, "
    SELECT d.*, u.name, u.email, u.phone 
    FROM doctors d 
    JOIN users u ON d.user_id = u.user_id 
    WHERE d.dept_id = $dept_id
");

if (mysqli_num_rows($query) == 0) {
    echo "No doctors found in this department.";
    exit();
}

while ($row = mysqli_fetch_assoc($query)) {
    echo "<div style='border:1px solid #ccc; padding:15px; margin-bottom:20px; border-radius:8px; max-width:500px;'>";

    // Doctor Image
    if (!empty($row['profile_image'])) {
        echo "<img src='uploads/" . $row['profile_image'] . "' alt='Doctor Image' style='width:100%; height:500px; object-fit:cover; border-radius:8px;'><br><br>";
    }

    echo "<h3> " . htmlspecialchars($row['name']) . "</h3>";
   
 
    echo "<p><strong>Specialization:</strong> " . htmlspecialchars($row['specialization']) . "</p>";
    echo "<p><strong>Profile:</strong> " . nl2br(htmlspecialchars($row['profile_details'])) . "</p>";

    // Book Appointment Button
    echo "<a href='book_appointment.php?doctor_id=" . $row['doctor_id'] . "' class='btn btn-success'>Book Appointment</a>";

    echo "</div>";
}
?>


<?php
include('footer.php');
?>