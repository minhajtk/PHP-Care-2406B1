<!-- <?php
include 'connection.php';

$slug = isset($_GET['dept']) ? $_GET['dept'] : '';

if ($slug == '') {
    echo "⚠️ No department selected.";
    exit();
} // Cardiology department

$dept_query = mysqli_query($conn, "SELECT department_id, department_name FROM departments WHERE slug = '$slug'");
$dept_data = mysqli_fetch_assoc($dept_query);

$query = mysqli_query($conn, "
    SELECT d.*, u.name, u.email, u.phone 
    FROM doctors d 
    JOIN users u ON d.user_id = u.user_id 
    WHERE d.dept_id = $dept_id
");

// while ($row = mysqli_fetch_assoc($query)) {
//     echo "<h3>Dr. " . $row['name'] . "</h3>";
//     echo "<p>Email: " . $row['email'] . "</p>";
//     echo "<p>Phone: " . $row['phone'] . "</p>";
//     echo "<hr>";
// }
// if (mysqli_num_rows($query) > 0) {
//     while ($row = mysqli_fetch_assoc($query)) {
//         echo "<h3>Dr. " . $row['name'] . "</h3>";
//         echo "<p>Email: " . $row['email'] . "</p>";
//         echo "<p>Phone: " . $row['phone'] . "</p>";
//         echo "<hr>";
//     }
// } else {
//     echo "<p>No doctors found in this department.</p>";
// }

// ?>
 -->
