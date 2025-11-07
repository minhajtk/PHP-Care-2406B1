<?php
include('header.php');
?>
<?php
session_start();
include('connection.php');

// Check if admin is logged in
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
//     header("Location: ../login.php");
//     exit();
// }

// Fetch all doctors
$query = "SELECT u.user_id, u.name, d.profile_image, d.specialization, d.profile_details, dept.dept_name 
          FROM users u
          JOIN doctors d ON u.user_id = d.user_id
          JOIN departments dept ON d.dept_id = dept.dept_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $doctors = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    $doctors = [];
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  
  </head>


   <!--? Hero Start -->
   <div class="slider-area2">
        <div class="slider-height2 d-flex align-items-center">
            <div class="container">
                <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap hero-cap2 text-center">
                        <h2>Doctors</h2>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <div class="team-area section-padding30">
        <div class="container">
            <!-- Section Tittle -->
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-tittle text-center mb-100">
                        <span>Our Doctors</span>
                        <h2>Our Specialist</h2>
                    </div>
                </div>
            </div>

 
   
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

        doctorCard.innerHTML = `
            <div class='card' style='width: 25rem;'>
                <img src='../care_php_backend/uploads/${doctor.profile_image}' class='card-img-top' alt='Doctor Image'>
                <div class='card-body'>
                    <h2 class='card-title'><b>${doctor.name}</b></h2><br>
                    <h3 class='card-title'><b>${doctor.dept_name} Doctor</b></h3>
                    <a href='book_appointment.php?doctor_id=${doctor.user_id}' class='btn btn-primary'>
                        Book Appointment
                    </a>
                </div>
            </div>
        `;

        doctorCardsContainer.appendChild(doctorCard);
    });
</script>

<?php
include('footer.php');
?>





        
