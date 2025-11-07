<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();}
include '../connection.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM appointments WHERE appointment_date >= CURDATE() AND status = 'pending' ORDER BY appointment_date ASC LIMIT 4";
$result = $conn->query($sql);

if (!$result) {
    die("Query Failed: " . $conn->error); 
}
$appointmentCount = $result->num_rows;
?>

<!-- CSS Files -->
<link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
<link rel="stylesheet" href="../assets/css/plugins.min.css" />
<link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />
<link rel="stylesheet" href="../assets/css/demo.css" />

<!-- Font Awesome 6 CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- Navbar Header -->
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
            <!-- Your Search/Logo here -->
        </nav>

        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center" style="margin-left: 0px; padding: 10px;">
            <!-- Appointment Notification -->
            <li class="nav-item topbar-icon dropdown hidden-caret">
                <a class="nav-link dropdown-toggle" href="" id="appointmentDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-calendar-check"></i> <!-- Icon -->
                    <span class="notification"><?= $appointmentCount ?></span> <!-- Notification Count -->
                </a>
                <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="appointmentDropdown">
                    <li>
                        <div class="dropdown-title"><?= $appointmentCount ?> Pending Appointments</div>
                    </li>
                    <li>
                        <div class="notif-scroll scrollbar-outer">
                            <div class="notif-center">
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <a href="appointment-detail.php?id=<?= $row['appointment_id'] ?>">
                                        <div class="notif-icon notif-info">
                                            <i class="fa fa-user-md"></i> <!-- Doctor Icon -->
                                        </div>
                                        <div class="notif-content">
                                            <span class="block"><?= htmlspecialchars($row['patient_id']) ?></span>
                                            <span class="time"><?= date("d M Y h:i A", strtotime($row['appointment_date'] . ' ' . $row['appointment_time'])) ?></span>
                                        </div>
                                    </a>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a class="see-all" href="/appointments"><i class="fa fa-angle-right"></i></a>
                    </li>
                </ul>
            </li>

            <!-- Profile Dropdown -->
            <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="" aria-expanded="false">
                    <div class="avatar-sm">
                        <img src="../assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
                    </div>
                    <span class="profile-username">
                        <span class="op-7">Hi,</span>
                        <span class="fw-bold"> <?= htmlspecialchars($_SESSION['name']) ?>(Admin)</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                        <li>
                            <div class="user-box">
                                <div class="avatar-lg">
                                    <img src="assets/img/profile.jpg" alt="image profile" class="avatar-img rounded" />
                                </div>
                                <div class="u-text">
                                    <h4>Dr. <?= htmlspecialchars($_SESSION['name']) ?></h4>
                                    <p class="text-muted"><?= $_SESSION['email'] ?? 'Not Available' ?></p>
                                    <a href="view_profile.php" class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="availability.php">Set Availability</a>
                            <a class="dropdown-item" href="view_appointments.php">View All Appointments</a>
                            <a class="dropdown-item" href="edit_profile.php">Edit Profile</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="logout.php">Logout</a>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<!-- End Navbar -->

<!-- JS Files -->
<script src="assets/js/core/jquery-3.7.1.min.js"></script>
<script src="assets/js/core/popper.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<!-- Additional Scripts for Charts, Notifications, etc. -->
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="assets/js/plugin/chart.js/chart.min.js"></script>
<script src="assets/js/plugin/datatables/datatables.min.js"></script>
<script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>
<script src="assets/js/kaiadmin.min.js"></script>
<script src="assets/js/demo.js"></script>
