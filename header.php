<?php
  require_once 'database/connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
      integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css" integrity="sha512-IuO+tczf4J43RzbCMEFggCWW5JuX78IrCJRFFBoQEXNvGI6gkUw4OjuwMidiS4Lm9Q2lILzpJwZuMWuSEeT9UQ==" crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mobiscroll-jquery@4.0.0/dist/css/mobiscroll.min.css">
    <!-- <link rel="stylesheet" href="http://www.fajrunt.org/css/mobiscroll-2.4.custom.min.css" />   -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mobiscroll@3.2.6/css/mobiscroll.jquery.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
    <!-- <link rel="stylesheet" href="assets/css/style.css"> -->
    <!-- <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"> -->
    <!-- <link rel="stylesheet" href="/fancybox/jquery.fancybox-1.3.4.css" type="text/css" media="screen" /> -->
    <link rel="stylesheet" href="assets/css/reset.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />
        <link rel="shortcut icon" type="image/x-icon" href="assets/images/telematehealth-logo.png"> 
    <title>TeleMate Health</title>
</head>
<body>
    <header>
       <div class="container">
        <div class="row align-items-center justify-content-between">

          <div class="col-lg-3 col-6 ord-1">
            <div class="menu-flex-img">
              <div class="mob-menu-btn">
                <i class="fa-solid fa-bars"></i>
              </div>
              <div class="hd-first-logo">
                 <!-- <a href="."><img class="img-fluid" src="assets/images/telematehealth-logo.png" alt=""></a> -->
                 <div class="text-center">
                    <img class="img-fluid" src="assets/images/logo-second.png" alt="">
                    <div class="main-links-head">
                      <div class="email-link mb-2">
                          <a href="mailto:<?php echo getOption('contactEmail'); ?>" class="justify-content-center" ><i class="fa-regular fa-envelope"></i><?php echo getOption('contactEmail'); ?></a>
                      </div>
                      <div class="email-link mb-2">
                        <a href="tel:<?php echo getOption('contactPhone'); ?>" class="justify-content-center" ><i class="fa-solid fa-phone"></i><?php echo getOption('contactPhone'); ?></a>
                      </div> 
                    </div>
                 </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6 col-md-4 ">
            <a href="."><img class="img-fluid" src="assets/images/telematehealth-logo.png" alt=""></a> 
             <!-- <div class="hd-link">
                  <div class="email-link">
                      <a href="mailto:<?php echo getOption('contactEmail'); ?>"><i class="fa-regular fa-envelope"></i><?php echo getOption('contactEmail'); ?></a>
                  </div>
                  
                  <div class="email-link">
                    <a href="tel:<?php echo getOption('contactPhone'); ?>"><i class="fa-solid fa-phone"></i><?php echo getOption('contactPhone'); ?></a>
                  </div>
              </div> -->
          </div>
             <!-- <div class="profile-search">
                  <button class="profile-search-button"><i class="fa-solid fa-magnifying-glass"></i></button>
                  <a href="#"><i class="fa-solid fa-user"></i></a>
              </div> -->
              <!-- <div class="demo-btn">
                  <a class="primary-btn" href="#">Request a Demo</a>
              </div> -->
          <!-- <div class="col-lg-2 col-0 ">
            <div class="profile-search-area">
            </div>
          </div> -->
          <div class="col-lg-3 col-6 ord-9 head-para-area">
          <p class="w-100 text-center head-para">
              Our 100% US-based workforce bridges healthcare teams together dramatically improving clinical outcomes and ultimately our patients' overall quality of life.
              <br />
              <strong>
                The patient is and always will be our priority.
              </strong>
          </p>
           <!-- <div class="hd-second-logo">
                <img class="img-fluid" src="assets/images/logo-second.png" alt="">
            </div> -->
          </div>
        </div>
       </div>
    </header>
    <div class="header-nav">
        <div class="container">
          <div class="row">
            <div class="col-12">
                <nav>
                  <ul class="hd-nav-area">
                      <div class="side-nav-close-btn">
                         <i class="fa-solid fa-circle-xmark"></i>
                      </div>
                       <!-- <div class="profile-search profile-mob-search">
                           <button class="profile-search-button"><i class="fa-solid fa-magnifying-glass"></i></button>
                          <a href="#"><i class="fa-solid fa-user"></i></a>
                      </div> -->
                      <div class="hd-link hd-link-mob">
                          <div class="email-link">
                            <a href="mailto:<?php echo getOption('contactEmail'); ?>"><i class="fa-regular fa-envelope"></i><?php echo getOption('contactEmail'); ?></a>
                          </div>
                          <div class="email-link">
                            <a href="tel:<?php echo getOption('contactPhone'); ?>"><i class="fa-solid fa-phone"></i><?php echo getOption('contactPhone'); ?></a>
                          </div>
                      </div>
                      <li class="hd-nav-li"><a href="index.php">Company</a></li>
                      <li class="hd-nav-li"><a href="Why-TeleMate-Health.php">Why TeleMate Health</a></li>
                      <li class="hd-nav-li"><a href="Home-Visits.php">Home Visits</a></li>
                      <li class="hd-nav-li"><a href="solution.php">RPM/CCM</a></li>
                      <li class="hd-nav-li"><a href="become-client.php">Obtain Services</a></li>
                      <li class="hd-nav-li"><a href="reviews.php">Reviews</a></li>
                      <li class="hd-nav-li"><a href="about-us.php">About Us</a></li>
                      <li class="hd-nav-li"><a href="for-patient.php">For Our Patients</a></li>
                      <!--<li class="hd-nav-li"><a href="#">Resources</a></li>-->
                      <!--<li class="hd-nav-li"><a href="contact-us.php">Contact Us</a></li>-->
                      <li class="hd-nav-li"><a href="employ-opportunities.php">Careers</a></li>
                      <!-- <li class="hd-nav-li"><a href="careers.php">Careers</a></li>
                      <li class="hd-nav-li"><a href="#">Remote Access</a></li>-->
                      <!-- <div class="profile-search-area  profile-search-mob">
                          <div class="demo-btn">
                              <a class="primary-btn" href="#">Request a Demo</a>
                          </div>
                        </div> -->
                  </ul>
                </nav>
            </div>
          </div>
        </div>
    </div>
    <div class="search-back">
          <div class="search-btn-pop">
            <input class="search-input" type="text" placeholder="Search Here...">
            <button><i class="fa-solid fa-magnifying-glass"></i></button>
          </div>
          <button class="search-close-btn">
            <i class="fa-solid fa-circle-xmark"></i>
          </button>
    </div>