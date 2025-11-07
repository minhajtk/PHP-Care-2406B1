<?php
session_start();
include('connection.php');

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all doctors
$query = "SELECT u.user_id, u.name, d.profile_image, d.specialization, d.profile_details 
          FROM users u
          JOIN doctors d ON u.user_id = d.user_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $doctors = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    $doctors = [];
}
?>




  
</head>
<body>
    <div class="container">
        <h2 class="mt-4">All Doctors</h2>
        <div class="row" id="doctor-cards">
            <!-- Doctor Cards will be displayed here via JavaScript -->
        </div>
    </div>

    <script>
        // Fetch doctors' data from PHP
        const doctors = <?php echo json_encode($doctors); ?>;
        
        // Generate doctor cards dynamically
        const doctorCardsContainer = document.getElementById('doctor-cards');

        doctors.forEach(doctor => {
            const doctorCard = document.createElement('div');
            doctorCard.classList.add('col-md-4');

            doctorCard.innerHTML = 
        

`<div class="doctor-card" ">
  <img src="../uploads/${doctor.profile_image}" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">${doctor.name}</h5>
    <p class="card-text">${doctor.specialization}</p>
    <p class="card-text">${doctor.profile_details}</p>
    <a href="../book_appointment.php" class="btn btn-primary">Book Appointment</a>
  </div>
</div>`;


            doctorCardsContainer.appendChild(doctorCard);
        });
    </script>
</body>
</html>
