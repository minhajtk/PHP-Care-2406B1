 <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome for icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- Kaiadmin custom CSS -->
<link rel="stylesheet" href="assets/css/kaiadmin.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


 
 
 <!-- Sidebar -->

 <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="blue">
            <h6>PHP_CARE</h6>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">
                <a
                  data-bs-toggle="collapse"
                  href="#dashboard"
                  class="collapsed"
                  aria-expanded="false"
                >
                  <i class="fas fa-user-doctor"></i>
                  <p>Doctors</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="dashboard">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="manage_doctors.php">
                        <span class="sub-item">MANAGE DOCTORS</span>
                      </a>
                    </li>
                    <li>
                      <a href="add_doctor.php">
                        <span class="sub-item">ADD DOCTORS</span>
                      </a>
                    </li>
                    <li>
                      <a href="view_appointments.php">
                        <span class="sub-item">VEIW ALL APPOINTMENTS</span>
                      </a>
                    </li>
                    <li>
                      <a href="display_doctor_profile.php">
                        <span class="sub-item">VIEW PROFILE</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
           
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#base">
                  <i class="fas fa-user-injured"></i>
                  <p>PATIENT</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="base">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="manage_patients.php">
                        <span class="sub-item">MANANGE PATIENTS</span>
                      </a>
                    </li>
                    <li>
                      <a href="add_patient.php">
                        <span class="sub-item">ADD PATIENTS</span>
                      </a>
                    </li>
                    <li>
                      <a href="view_patients_profile.php">
                        <span class="sub-item">VIEW PATIENTS' PROFILE</span>
                      </a>
                    </li>
                   
                  </ul>
                </div>
              </li>
           
 <div><a href="manage_users.php">MANAGE USERS</a>
</div> <br> <br>
<div><a href="add_city.php">ADD CITIES</a>
</div> <br> <br>
<div><a href="delete_cities.php">DELETE CITIES</a>
</div> <br> <br>
<div><a href="../logout.php">LOG OUT</a>
</div>      
            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->
       <!-- Bootstrap Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Kaiadmin JS -->
<script src="../assets/js/kaiadmin.min.js"></script>

<!-- (Optional) Scrollbar if needed -->
<script src="../assets/js/plugin/jquery.scrollbar.min.js"></script>
