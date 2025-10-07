 <?php include("php-mailer-apointment.php") ?>


 <?php
$services = [
    ["title" => "Ambulance Service", "link" => "ambulance-service.php", "image" => "assets/images/services/ambulance.jpg"],
    ["title" => "Anesthesiology", "link" => "anesthesiology.php", "image" => "assets/images/services/anesthesiology.jpg"],
    ["title" => "Dental Services", "link" => "dental-services.php", "image" => "assets/images/services/dental.jpg"],
    ["title" => "Diagnostic Imaging", "link" => "diagnostic-imaging.php", "image" => "assets/images/services/diagnostic.jpg"],
    ["title" => "Emergency Care", "link" => "emergency-care.php", "image" => "assets/images/services/emergency.jpg"],
    ["title" => "General Surgery", "link" => "general-surgery.php", "image" => "assets/images/services/surgery.jpg"],
    ["title" => "Laboratory Services", "link" => "laboratory-services.php", "image" => "assets/images/services/lab.jpg"],
    ["title" => "Maternity Care", "link" => "maternity-care.php", "image" => "assets/images/services/maternity.jpg"],
];

$team_members = [
    [
        'img' => 'assets/images/team/dr-j-k-gupta.jpg',
        'name' => 'Dr. J K Gupta',
        'position' => 'ENT Specialist',
        'linkedin' => '#',
        'instagram' => '#',
        'facebook' => '#',
        'twitter' => '#',
        'youtube' => '#'
    ],
    [
        'img' => 'assets/images/team/dr-g-p-pathak.jpg',
        'name' => 'Dr. G P Pathak',
        'position' => 'Orthopedist',
        'linkedin' => '#',
        'instagram' => '#',
        'facebook' => '#',
        'twitter' => '#',
        'youtube' => '#'
    ],
        [
        'img' => 'assets/images/team/dr-abhilasha-pathak.jpg',
        'name' => 'Dr. Abhilasha Pathak',
        'position' => 'Gynecologist And Obstetrician',
        'linkedin' => '#',
        'instagram' => '#',
        'facebook' => '#',
        'twitter' => '#',
        'youtube' => '#'
    ],
        [
        'img' => 'assets/images/team/dr-yashpal-bundela.jpg',
        'name' => 'Dr. Yashpal Bundela',
        'position' => 'Neurosurgeon',
        'linkedin' => '#',
        'instagram' => '#',
        'facebook' => '#',
        'twitter' => '#',
        'youtube' => '#'
    ],
];

?>


 <!DOCTYPE html>
 <html lang="en" data-theme-color="skin-1">

 <head>

     <meta charset="utf-8">

     <!-- Header link Start -->

     <?php include("include/head-link.php") ?>

     <!-- Header link end -->

 </head>

 <body id="bg">
     <div class="page-wraper">

         <!-- Header Section Start  -->

         <?php include("include/header.php") ?>

         <!-- Header Section End -->

         <main class="page-content">

             <!-- BannerSection Start -->

             <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                 <div class="carousel-indicators">
                     <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                         class="active" aria-current="true" aria-label="Slide 1"></button>
                     <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                         aria-label="Slide 2"></button>
                     <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                         aria-label="Slide 3"></button>
                 </div>
                 <div class="carousel-inner">
                     <!-- <div class="carousel-item active">
                         <img src="assets/images/banner/banner-2.jpg" class="d-block w-100" alt="...">
                     </div> -->
                     <div class="carousel-item active">
                         <img src="assets/images/banner/banner-3.jpg" class="d-block w-100" alt="...">
                     </div>
                     <!-- <div class="carousel-item">
                         <img src="assets/images/banner/banner-2.webp" class="d-block w-100" alt="...">
                     </div> -->
                     <div class="carousel-item">
                         <img src="assets/images/banner/banner-1.jpg" class="d-block w-100" alt="...">
                     </div>
                 </div>
                 <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                     data-bs-slide="prev">
                     <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Previous</span>
                 </button>
                 <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                     data-bs-slide="next">
                     <span class="carousel-control-next-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Next</span>
                 </button>
             </div>

             <!-- Banner Section End -->

             <!-- About us Section Start -->

             <section class="content-inner about-us-section"
                 style="background-image: url(assets/images/background/bg1.png); background-repeat: no-repeat; background-position: right bottom;">
                 <div class="container">
                     <div class="row content-wrapper style-1 align-items-center">
                         <div class="col-xl-6 m-b30">
                             <div class="content-media">
                                 <div class="dz-media">
                                     <img src="assets/images/banner/life-care-hopital.jpg" alt="" style="">
                                 </div>
                                 <div class="item1 d-none" data-bottom-top="transform: translateY(-50px)"
                                     data-top-bottom="transform: translateY(50px)">
                                     <div class="info-widget style-7">
                                         <div class="widget-content bg-secondary">
                                             Video Call Support
                                         </div>
                                         <div class="widget-media">
                                             <img src="assets/images/about/about-us-1.webp" alt="">
                                             <div class="call-widget">
                                                 <a href="javascript:void(0);">
                                                     <img src="assets/images/svg/camra.svg" alt="">
                                                 </a>
                                                 <a href="javascript:void(0);">
                                                     <img src="assets/images/svg/message.svg" alt="">
                                                 </a>
                                                 <a href="javascript:void(0);" class="active">
                                                     <img src="assets/images/svg/call.svg" alt="">
                                                 </a>
                                                 <a href="javascript:void(0);">
                                                     <img src="assets/images/svg/mike.svg" alt="">
                                                 </a>
                                                 <a href="javascript:void(0);">
                                                     <img src="assets/images/svg/video.svg" alt="">
                                                 </a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="item2 d-none" data-bottom-top="transform: translateY(50px)"
                                     data-top-bottom="transform: translateY(-50px)">
                                     <div class="info-widget style-6">
                                         <div class="info-icon bg-secondary">
                                             <img src="assets/images/icon/w1.png" alt=""
                                                 style="width: 40px; height: 40px;">
                                         </div>
                                         <div class="widget-content">
                                             <h4 class="title">Our Facility</h4>
                                             <ul>
                                                 <li><img src="assets/images/icon/w2.png" alt="">Multi-Specialty
                                                     Hospital
                                                 </li>
                                                 <li><img src="assets/images/icon/w2.png" alt="">50 Comfortable Beds
                                                 </li>
                                                 <li><img src="assets/images/icon/w2.png" alt="">Expert Team of 10
                                                     Doctors</li>
                                                 <li><img src="assets/images/icon/w2.png" alt="">Wheelchair
                                                     Accessibility
                                                     Available</li>
                                             </ul>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-6 m-b30">
                             <div class="section-head style-1 m-b30">
                                 <div class="mini-heading">
                                     <h6 class="text-start">
                                         About Us
                                     </h6>
                                 </div>
                                 <h2 class="title">Life Care
                                     Hospital</h2>
                                 <p class="wow fadeInUpp" data-wow-delay="0.4s" data-wow-duration="0.8s">
                                     Life Care Hospital is a premier multispeciality healthcare center, delivering
                                     advanced medical services with compassionate, patient-focused care. We ensure
                                     excellence in diagnostics, surgery, maternity, pediatrics, pharmacy, and emergency
                                     care with state-of-the-art technology and experienced specialists.
                                 </p>
                                 <p class="wow fadeInUpp" data-wow-delay="0.6s" data-wow-duration="0.8s">
                                     Your health, our priority – care that goes beyond treatment.
                                 </p>
                             </div>
                             <ul class="list-check text-secondary grid-2 fw-medium m-b30 wow fadeInUpp"
                                 data-wow-delay="0.6s" data-wow-duration="0.8s">
                                 <li>Ambulance Service</li>
                                 <li>Anesthesiology</li>
                                 <li>Dental Services</li>
                                 <li>Diagnostic Imaging</li>
                                 <li>Emergency Care</li>
                                 <li>General Surgery</li>
                                 <li>Laboratory Services</li>
                                 <li>Maternity Care</li>
                                 <li>Nursing Services</li>
                                 <li>Orthopedics</li>
                             </ul>
                             <div class="d-flex flex-wrap align-items-center ">
                                 <a href="about-us.php"
                                     class="btn btn-lg btn-icon btn-secondary btn-shadow m-r30 mb-3 mb-sm-0">
                                     Read More
                                     <span class="right-icon"><i class="fa fa-arrow-right"
                                             aria-hidden="true"></i></span>
                                 </a>
                                 <div class="info-widget style-5">
                                     <div class="widget-media text-primary">
                                         <i class="fa fa-phone dz-ring-effect" aria-hidden="true"></i>
                                     </div>
                                     <div class="widget-content">
                                         <h6 class="title">Contact us?</h6>
                                         <a href="tel:+919211725272" class="text-secondary">+91 92117 25272</a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </section>

             <!-- About us Section end -->


             <!-- Appoiment Section Strat -->

             <?php include("appoiment.php") ?>

             <!-- Appoiment Section End -->

             <!-- Our Services Section Strat -->

             <section class="content-inner bg-light twentytwenty-bottom-spacing overlay-primary-light"
                 style="background-image: url(assets/images/background/bg5.webp); background-size: cover; background-position: center;">
                 <div class="container">
                     <div class="section-head style-3 row align-items-center mb-0 mb-lg-4">
                         <!-- <div class="d-flex align-items-center justify-content-center">
                            <img src="assets/images/icon/line-break.png" alt="line break">
                        </div> -->
                         <div class="col-xl-12 col-lg-12 m-b30">
                             <div class="mini-heading">
                                 <h6 class="text-center justify-content-center"> Our Services </h6>
                             </div>
                             <h2 class="title wow fadeInUpp text-center" data-wow-delay="0.2s" data-wow-duration="0.8s">
                                 Caring Solutions for Lifelong Health Needs</h2>
                         </div>
                     </div>
                     <div class="row">
                         <?php 
                            $delay = 0.2; 
                            foreach ($services as $service): 
                            ?>
                         <div class="col-xl-3 col-md-6 m-b30 wow zoomIn" data-wow-delay="<?= $delay ?>s"
                             data-wow-duration="0.8s">
                             <div class="icon-bx-wraper style-7 box-hover">
                                 <div class="bg" style="background-image: url(assets/images/background/bg7.webp);">
                                 </div>

                                 <div class="dz-media">
                                     <img src="<?= $service['image']; ?>"
                                         alt="<?= htmlspecialchars($service['title']); ?>">
                                 </div>
                                 <div class="icon-footer">
                                     <a href="<?= $service['link']; ?>" class="icon-link-hover-end">
                                         <?= $service['title']; ?>
                                     </a>
                                 </div>
                             </div>
                         </div>
                         <?php 
                         $delay += 0.2; 
                         endforeach; 
                          ?>
                     </div>

                     <div class="dz-separator style-4">
                         <h6 class="title">Caring for your health, every step of the way.”.</h6>
                         <a href="our-services.php"
                             class="btn btn-secondary separator-badge btn-rounded shadow-md fw-medium">View All
                             Services</a>
                     </div>
                 </div>
             </section>
             <!-- Why Choose Us section start -->
             <section class="content-inner overflow-hidden"
                 style="background-image: url(assets/images/background/bg4.webp); background-size: cover;">
                 <div class="container">
                     <div class="row content-wrapper style-10 align-items-center">
                         <div class="col-lg-6 m-b30">
                             <div class="section-head style-1 m-b30">
                                 <div class="mini-heading">
                                     <h6 class="text-start">
                                         Why Choose Us
                                     </h6>
                                 </div>
                                 <h2 class="title m-b0 wow fadeInUpp animated" data-wow-delay="0.2s"
                                     data-wow-duration="0.7s"
                                     style="visibility: visible; animation-duration: 0.7s; animation-delay: 0.2s;">Why
                                     Choose Us for Your Health care Needs </h2>
                             </div>
                             <div class="why-choose-us">
                                 <div class="why-choose-grid">

                                     <div class="why-choose-item">
                                         <div class="service-icon">
                                             <i class="fas fa-user-md"></i>
                                         </div>
                                         <div class="service-content">
                                             <h3 class="service-title">Expert Doctors</h3>
                                             <p class="service-description">
                                                 Our experienced team of doctors ensures the highest quality care for
                                                 all
                                                 patients.
                                             </p>
                                         </div>
                                     </div>

                                     <div class="why-choose-item">
                                         <div class="service-icon">
                                             <i class="fas fa-hospital"></i>
                                         </div>
                                         <div class="service-content">
                                             <h3 class="service-title">Advanced Facilities</h3>
                                             <p class="service-description">
                                                 Equipped with modern technology and state-of-the-art medical equipment
                                                 for accurate treatments.
                                             </p>
                                         </div>
                                     </div>

                                     <div class="why-choose-item">
                                         <div class="service-icon">
                                             <i class="fas fa-briefcase-medical"></i>
                                         </div>
                                         <div class="service-content">
                                             <h3 class="service-title">Comprehensive Services</h3>
                                             <p class="service-description">
                                                 We provide a wide range of healthcare services under one roof for your
                                                 convenience.
                                             </p>
                                         </div>
                                     </div>

                                     <div class="why-choose-item">
                                         <div class="service-icon">
                                             <i class="fas fa-clock"></i>
                                         </div>
                                         <div class="service-content">
                                             <h3 class="service-title">24/7 Emergency Care</h3>
                                             <p class="service-description">
                                                 Our emergency team is available round-the-clock to handle critical
                                                 situations efficiently.
                                             </p>
                                         </div>
                                     </div>

                                     <div class="why-choose-item">
                                         <div class="service-icon">
                                             <i class="fas fa-award"></i>
                                         </div>
                                         <div class="service-content">
                                             <h3 class="service-title">Award-Winning Care</h3>
                                             <p class="service-description">
                                                 Recognized for excellence in healthcare services and patient
                                                 satisfaction.
                                             </p>
                                         </div>
                                     </div>

                                     <div class="why-choose-item">
                                         <div class="service-icon">
                                             <i class="fas fa-heart"></i>
                                         </div>
                                         <div class="service-content">
                                             <h3 class="service-title">Trusted by Thousands</h3>
                                             <p class="service-description">
                                                 Thousands of patients trust Life Care Hospital for their health and
                                                 well-being.
                                             </p>
                                         </div>
                                     </div>

                                 </div>
                             </div>

                         </div>
                         <div class="col-lg-6 m-b30 text-center text-lg-start">
                             <div class="content-media" data-bottom-top="transform: translateY(-50px)"
                                 data-top-bottom="transform: translateY(50px)">
                                 <div class="media-top">
                                     <div class="media1 wow zoomIn" data-wow-delay="1.0s" data-wow-duration="0.6s">
                                         <img src="assets/images/services/diagnostic.jpg" alt="">
                                     </div>
                                     <div class="media2 wow zoomIn" data-wow-delay="1.0s" data-wow-duration="0.7s">
                                         <img src="assets/images/services/lab.jpg" alt="">
                                     </div>
                                 </div>
                                 <div class="media-bottom wow zoomIn" data-wow-delay="1.0s" data-wow-duration="0.8s">
                                     <div class="media3">
                                         <img src="assets/images/services/surgery.jpg" alt="">
                                     </div>
                                     <div class="media4 wow zoomIn" data-wow-delay="1.0s" data-wow-duration="0.9s">
                                         <img src="assets/images/services/pediatrics.jpg" alt="">
                                     </div>
                                 </div>
                                 <!-- <div class="item1 move-3">
                                    <img src="assets/images/small/teeth.webp" alt="">
                                </div> -->
                                 <!-- <div class="item2 move-4">
                                    <div class="info-widget style-1">
                                        <div class="avatar-group">
                                            <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                                src="assets/images/testimonial/1.png" alt="">
                                            <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                                src="assets/images/testimonial/2.png" alt="">
                                            <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                                src="assets/images/testimonial/3.png" alt="">
                                            <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                                src="assets/images/testimonial/3.png" alt="">
                                        </div>
                                        <div class="clearfix ms-2">
                                            <span class="number text-primary">150k</span>
                                            <span>Patient Recovers</span>
                                        </div>
                                    </div>
                                </div> -->
                                 <div class="circle-wrapper">
                                     <img src="images/bg-circle.svg" alt="">
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </section>

             <!-- Why Choose Us section end -->

             <!-- Three Point Section start -->
             <section class="content-inner-3 bg-dark background-blend-multiply bg-img-fix"
                 style="background-image: url(assets/images/background/bg2.webp); background-repeat: no-repeat; background-position: right center; background-size: cover;">
                 <div class="container">
                     <div class="row align-items-sm-center text-center text-lg-start">
                         <div class="col-lg-3 col-12 m-b30 wow fadeInUpp" data-wow-delay="0.2s"
                             data-wow-duration="0.8s">
                             <div class="avatar-group m-b20">
                                 <img class="avatar rounded-circle border border-white border-3"
                                     src="assets/images/testimonial/t1.png" alt="">
                                 <img class="avatar rounded-circle border border-white border-3"
                                     src="assets/images/testimonial/t4.png" alt="">
                                 <img class="avatar rounded-circle border border-white border-3"
                                     src="assets/images/testimonial/t8.png" alt="">
                                 <img class="avatar rounded-circle border border-white border-3"
                                     src="assets/images/testimonial/t7.png" alt="">
                             </div>
                             <h2 class="text-white font-20 m-b0 fw-medium">300+ Appointment Booking Confirm for this
                                 Week
                             </h2>
                         </div>
                         <div class="col-lg-9 col-12">
                             <div class="row">
                                 <div class="col-lg-3 col-6 m-b30 wow fadeInUpp d-flex justify-content-center"
                                     data-wow-delay="0.4s" data-wow-duration="0.8s">
                                     <div class="content-bx style-1 mx-auto">
                                         <span class="content-text text-white"><span class="counter"
                                                 data-target="10">0</span>+</span>
                                         <h3 class="title text-white m-b0 text-center">Specialists</h3>
                                     </div>
                                 </div>


                                 <!-- Happy Patients -->
                                 <div class="col-lg-3 col-6 m-b30 wow fadeInUpp d-flex justify-content-center"
                                     data-wow-delay="0.6s" data-wow-duration="0.8s">
                                     <div class="content-bx style-1 mx-auto">
                                         <span class="content-text text-white"><span class="counter"
                                                 data-target="5000">0</span>K</span>
                                         <h3 class="title text-white m-b0 text-center">Happy Patients</h3>
                                     </div>
                                 </div>

                                 <!-- Awards -->
                                 <div class="col-lg-3 col-6 m-b30 wow fadeInUpp d-flex justify-content-center"
                                     data-wow-delay="0.8s" data-wow-duration="0.8s">
                                     <div class="content-bx style-1 mx-auto">
                                         <span class="content-text text-white"><span class="counter"
                                                 data-target="15">0</span>+</span>
                                         <h3 class="title text-white m-b0 text-center">Winning Awards</h3>
                                     </div>
                                 </div>

                                 <div class="col-lg-3 col-6 m-b30 wow fadeInUpp d-flex justify-content-center"
                                     data-wow-delay="1s" data-wow-duration="0.8s">
                                     <div class="content-bx style-1 mx-auto">
                                         <span class="content-text text-white"><span class="counter"
                                                 data-target="25">0</span>+</span>
                                         <h3 class="title text-white m-b0 text-center">Departments</h3>
                                     </div>
                                 </div>

                             </div>
                         </div>
                     </div>
                 </div>
             </section>
             <!-- Three Point Section End -->

             <!-- Gallery Section Start -->

             <section class="content-inner bg-light overlay-primary-light"
                 style="background-image: url(images/background/bg6.webp);">
                 <div class="container">
                     <div class="section-head style-1 m-b30 row align-items-center">
                         <div class="col-xl-12 col-md-12 wow zoomIn" data-wow-delay="0.2s" data-wow-duration="0.8s">
                             <h2 class="title m-b0 fw-semibold text-center">Our Gallery </h2>
                         </div>
                     </div>
                     <div class="row gallery">
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-2.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-2.jpg" class="img-fluid rounded"
                                         alt="Gallery 1">
                                 </div>
                             </a>
                         </div>
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-3.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-3.jpg" class="img-fluid rounded"
                                         alt="Gallery 2">
                                 </div>
                             </a>
                         </div>
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-4.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-4.jpg" class="img-fluid rounded"
                                         alt="Gallery 3">
                                 </div>
                             </a>
                         </div>
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-5.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-5.jpg" class="img-fluid rounded"
                                         alt="Gallery 4">
                                 </div>
                             </a>
                         </div>
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-6.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-6.jpg" class="img-fluid rounded"
                                         alt="Gallery 5">
                                 </div>
                             </a>
                         </div>
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-7.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-7.jpg" class="img-fluid rounded"
                                         alt="Gallery 6">
                                 </div>
                             </a>
                         </div>
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-8.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-8.jpg" class="img-fluid rounded"
                                         alt="Gallery 7">
                                 </div>
                             </a>
                         </div>
                         <div class="col-md-6 col-xl-3 m-b30 wow zoomIn" data-wow-delay="0.6s" data-wow-duration="0.8s">
                             <a href="assets/images/gallery/gal-9.jpg" class="image-popup">
                                 <div class="dz-card">
                                     <img src="assets/images/gallery/gal-9.jpg" class="img-fluid rounded"
                                         alt="Gallery 8">
                                 </div>
                             </a>
                         </div>
                     </div>

                 </div>
             </section>

             <!-- Gallery Section End -->

             <!-- Team Section start -->
             <section class="content-inner teams-section">
                 <div class="container">
                     <div class="section-head style-3 row align-items-center mb-0 mb-lg-4">
                         <div class="col-xl-12 col-lg-12 m-b30">
                             <div class="mini-heading">
                                 <h6 class="text-center justify-content-center"> Our Experts </h6>
                             </div>
                             <h2 class="title wow fadeInUpp text-center" data-wow-delay="0.2s" data-wow-duration="0.8s">
                                 Meet Our Dedicated Medical Professionals
                             </h2>
                         </div>
                     </div>

                     <div class="row">
                         <?php foreach($team_members as $index => $member): ?>
                         <div class="col-xl-3 col-sm-6 wow fadeInUpp animated"
                             data-wow-delay="<?= 0.1 + ($index * 0.1) ?>s" data-wow-duration="0.8s">
                             <div class="dz-team dz-team-section style-1 box-hover <?= $index === 0 ? 'active' : '' ?>">
                                 <div class="dz-media">
                                     <img src="<?= $member['img'] ?>" alt="/">
                                 </div>
                                 <div class="dz-content d-block">
                                     <div class="clearfix text-center">
                                         <h3 class="dz-name"><a><?= $member['name'] ?></a></h3>
                                         <span class="dz-position"><?= $member['position'] ?></span>
                                     </div>
                                     <!-- <a href="team-detail" class="btn btn-square btn-secondary">
                                        <i class="feather icon-arrow-right"></i>
                                    </a> -->
                                 </div>
                             </div>
                         </div>
                         <?php endforeach; ?>
                     </div>
                 </div>
             </section>
             <!-- Team Section end -->

             <!-- Testmonial Section Start -->
             <section class="content-inner-1 bg-dark overflow-hidden testimonial-sectionn">
                 <div class="container-left">
                     <div class="row g-0 align-items-center">
                         <div class="col-xxl-3">
                             <div class="section-head style-1 m-b30">
                                 <h2 class="title wow fadeInUpp animated text-white" data-wow-delay="0.2s"
                                     data-wow-duration="0.8s">Our Testimonials</h2>
                                 <p class="wow fadeInUpp animated text-white" data-wow-delay="0.4s"
                                     data-wow-duration="0.8s">
                                     At Life Care Hospitals, we are dedicated to delivering trusted healthcare with
                                     compassion, advanced technology, and expert care, ensuring healthier, happier lives
                                     for every patient we serve.
                                 </p>

                             </div>
                             <div class="info-widget style-1 move-3">
                                 <div class="avatar-group">
                                     <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                         src="assets/images/testimonial/t1.png" alt="">
                                     <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                         src="assets/images/testimonial/t4.png" alt="">
                                     <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                         src="assets/images/testimonial/t5.png" alt="">
                                     <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                         src="assets/images/testimonial/t6.png" alt="">
                                     <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                         src="assets/images/testimonial/t7.png" alt="">
                                     <img class="avatar rounded-circle avatar-sm border border-white border-2"
                                         src="assets/images/testimonial/t2.png" alt="">
                                 </div>
                                 <div class="clearfix ms-2">
                                     <span class="number text-primary">150k</span>
                                     <span>Patient recovers</span>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xxl-9">
                             <div class="swiper awards-swiper wow fadeInUpp swiper-initialized swiper-horizontal swiper-backface-hidden animated"
                                 data-wow-delay="0.4s" data-wow-duration="0.8s">
                                 <div class="swiper-wrapper">

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t1.png" alt="Sophia White">
                                                 <h3>Sugandha Chaturvedi</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>Very good hospital with kind doctors and staff. Their charitable
                                                     values are inspiring, grounded, and practical. Rare to find such
                                                     genuine healthcare services in NCR today.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t2.png" alt="Sophia White">
                                                 <h3>Devendra Kumar</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>Good hospital with excellent treatment facilities. Staff members are
                                                     caring and supportive. I am thankful to Mr Nishith for his
                                                     continuous support and help during treatment.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t3.png" alt="Sophia White">
                                                 <h3>Bhupendra Chauhan</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>I want to sincerely thank Dr. G P Pathak and Dr. Siddharth Pathak
                                                     for
                                                     their exceptional care, dedication, and compassion during my
                                                     shoulder surgery. They ensured smooth recovery.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t4.png" alt="Sophia White">
                                                 <h3>P N Venkataraman</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>I often explore new eateries and share honest reviews. This hospital
                                                     impressed me deeply with its professionalism and quality of
                                                     service,
                                                     earning my sincere appreciation and respect.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t5.png" alt="Sophia White">
                                                 <h3>Sumit Pawar</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>A reliable budget hospital offering quality medical services. The
                                                     facility maintains high standards with reputed doctors on panel and
                                                     a supportive team for patients’ healthcare needs.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t6.png" alt="Sophia White">
                                                 <h3>Anirban Roy</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>Dr. GP Pathak is an extremely good doctor. My ACL surgery was
                                                     handled
                                                     smoothly, with kind staff providing support throughout. Online
                                                     consultation and diagnosis made process easier.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t7.png" alt="Sophia White">
                                                 <h3>Mili Chauhan</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>Thank you, Mili ji, for trusting us. We are delighted you loved the
                                                     fabric and quality. Our pure cotton, rayon, muslin, and festive
                                                     blends received appreciation.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t8.png" alt="Sophia White">
                                                 <h3>Ajay Agarwal</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>Dr. Pathak is exceptionally knowledgeable and kind. Consulting him
                                                     was a blessing. He listens patiently, offers expert guidance, and
                                                     truly cares for every patient’s well-being.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="dz-img-box style-1 box-lg grid-bx text-center p-0">
                                             <div class="testimonial-item">
                                                 <i class="fas fa-quote-left quote-icon"></i>
                                                 <img src="assets/images/testimonial/t9.png" alt="Sophia White">
                                                 <h3>Santosh Pachauri</h3>
                                                 <div class="rating mb-2"><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                         class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                                 <p>Dr. G P Pathak is highly professional, experienced, and friendly. He
                                                     values patients’ time and money, carefully listening and providing
                                                     proper guidance for every medical concern.</p>
                                             </div>
                                         </div>
                                     </div>

                                 </div>
                                 <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                             </div>
                         </div>
                     </div>
                 </div>
             </section>
             <!-- Testmonila Section end -->
         </main>

         <!-- Footer Strat -->

         <?php include("include/footer.php") ?>

         <!-- Footer End -->

     </div>

     <!-- Footer  link Start -->

     <?php include("include/footer-link.php") ?>

     <!-- Footer link end -->

 </body>

 </html>