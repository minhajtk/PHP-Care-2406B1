


<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title> Medical HTML-5 Template </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

	<!-- CSS here -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
	<link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/gijgo.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/animated-headline.css">
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
	<link rel="stylesheet" href="assets/css/themify-icons.css">
	<link rel="stylesheet" href="assets/css/slick.css">
	<link rel="stylesheet" href="assets/css/nice-select.css">
	<link rel="stylesheet" href="assets/css/style.css">
</head>
<style>/* Login Area */
    .login-area {
        padding: 60px 0;
        background: #f7f7f7;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }
    
    /* Container and Form */
    .login-area .container {
        background: #ffffff;
        padding: 40px 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    
    .section-tittle span {
        color: #6c63ff;
        font-weight: 600;
        font-size: 20px;
        display: block;
        margin-bottom: 10px;
    }
    
    .section-tittle h2 {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 30px;
    }
    
    /* Form Fields */
    .login-form .form-group {
        margin-bottom: 20px;
    }
    
    .login-form .form-control {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 16px;
        transition: 0.3s ease;
    }
    
    .login-form .form-control:focus {
        border-color: #6c63ff;
        box-shadow: 0 0 8px rgba(108, 99, 255, 0.2);
    }
    
    /* Button */
    .login-btn {
        width: 100%;
        background: #6c63ff;
        color: #ffffff;
        padding: 12px 0;
        font-size: 18px;
        border-radius: 8px;
        border: none;
        transition: background 0.3s ease;
    }
    
    .login-btn:hover {
        background: #5a54e2;
    }
    
    /* Forgot Password */
    .forgot-password {
        text-align: center;
        margin-top: 15px;
    }
    
    .forgot-password a {
        color: #6c63ff;
        text-decoration: none;
        font-size: 15px;
    }
    
    .forgot-password a:hover {
        text-decoration: underline;
    }
    img.img-fluid {
    width: 100%;
    height: auto;
    border-radius: 12px;
}

    </style>
<body>
<?php
include('header.php');
?>
 <!--? Hero Start -->
 <div class="slider-area2">
            <div class="slider-height2 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap hero-cap2 text-center">
                            <h2>About Us</h2>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Hero End -->
<!--? About Start-->
<div class="about-area section-padding2">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-10">
                        <div class="about-caption mb-50">
                            <!-- Section Tittle -->
                            <div class="section-tittle section-tittle2 mb-35">
                                <span>About Our Company</span> <br><br>
                                <h2>Welcome To Our Hospital</h2> 
                            </div>
                            <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which.</p>  <br><br>
                            <div class="about-btn1 mb-30">
                                <a href="search_doctor.php" class="btn about-btn"style = "font-size:20px;">Find Doctors <i class="ti-arrow-right"></i></a>
                            </div>
                           
                            
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <!-- about-img -->
                        <div class="about-img ">
                            <div class="about-font-img d-none d-lg-block">
                                <img src="assets/img/gallery/about2.png" alt="">
                            </div>
                            <div class="about-back-img ">
                                <img src="assets/img/gallery/about1.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End-->


        
        <?php
      include('login.php');
      ?>
        <!--? All startups Start -->
        <div class="all-starups-area testimonial-area fix">
            <!-- left Contents -->
            <div class="starups">
                <!--? Testimonial Start -->
                <div class="h1-testimonial-active">
                    <!-- Single Testimonial -->
                    <div class="single-testimonial text-center">
                        <!-- Testimonial Content -->
                        <div class="testimonial-caption ">
                            <div class="testimonial-top-cap">
                                <img src="assets/img/gallery/testimonial.png" alt="">
                                <p>“I am at an age where I just want to be fit and healthy our bodies are our responsibility! So start caring for your body and it will care for you. Eat clean it will care for yout hard.”</p>
                            </div>
                            <!-- founder -->
                            <div class="testimonial-founder d-flex align-items-center justify-content-center">
                                <div class="founder-img">
                                    <img src="assets/img/gallery/Homepage_testi.png" alt="">
                                </div>
                                <div class="founder-text">
                                    <span>Owner</span>
                                    <p>Care_php</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Testimonial End -->
            </div>
            <!--Right Contents  -->
            <div class="starups-img"></div>
        </div>
        <!--All startups End -->