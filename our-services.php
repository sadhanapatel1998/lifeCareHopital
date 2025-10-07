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
    ["title" => "Nursing Services", "link" => "nursing-services.php", "image" => "assets/images/services/nursing.jpg"],
    ["title" => "Orthopedics", "link" => "orthopedics.php", "image" => "assets/images/services/orthopedics.jpg"],
    ["title" => "Pediatrics", "link" => "pediatrics.php", "image" => "assets/images/services/pediatrics.jpg"],
    ["title" => "Pharmacy Services", "link" => "pharmacy-services.php", "image" => "assets/images/services/pharmacy.jpg"],
    ["title" => "Psychology", "link" => "psychology.php", "image" => "assets/images/services/psychology.jpg"],
    ["title" => "X-ray & Radiology", "link" => "xray-radiology.php", "image" => "assets/images/services/xray.jpg"],
    ["title" => "Consultation", "link" => "consultation.php", "image" => "assets/images/services/consultation.jpg"]
];
?>
<!DOCTYPE html>
<html lang="en" data-theme-color="skin-1">

<head>

    <!-- Title -->
    <title> Our Services - J A Aneja Multi Speciality Dental Clinic in Vishnu Garden, Delhi</title>
    <!-- Meta -->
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

            <!-- Breadcum Section Start -->

            <div class="dz-bnr-inr dz-banner-dark overlay-secondary-middle dz-bnr-inr-md"
                style="background-image:url(assets/images/background/bg-banner.jpg);">
                <div class="container">
                    <div class="dz-bnr-inr-entry d-table-cell">
                        <h1 class="wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.8s">Our Services </h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row wow fadeInUpp" data-wow-delay="0.4s"
                            data-wow-duration="0.8s">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">Our Services </li>
                            </ul>
                        </nav>
                        <div class="dz-btn">
                            <a href="tel:+11234567890"
                                class="btn btn-lg btn-icon btn-primary radius-xl btn-shadow mb-3 mb-sm-0">
                                <span class="left-icon">
                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                </span>
                                +91 92117 25272
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Breadcum Section End -->

            <!-- Services Contenct Start  -->
            <!-- Our Services Section Strat -->

            <section class="content-inner bg-light twentytwenty-bottom-spacing overlay-primary-light"
                style="background-image: url(assets/images/background/bg5.webp); background-size: cover; background-position: center;">
                <div class="container">
                    <div class="section-head style-3 row align-items-end mb-0 mb-lg-4">
                        <div class="col-xl-12 m-b30">
                            <h2 class="title wow fadeInUpp text-center" data-wow-delay="0.2s" data-wow-duration="0.8s">
                                Our Services</h2>
                            <p class="m-b0 wow fadeInUpp text-center" data-wow-delay="0.4s" data-wow-duration="0.8s">
                                Simple, transparent pricing for your dental care. Try our plan free for 30 days!</p>
                        </div>
                    </div>
                    <div class="row">
                        <?php 
                            $delay = 0.2; 
                            foreach ($services as $service): 
                            ?>
                        <div class="col-xl-3 col-md-6 m-b30 wow fadeInUpp" data-wow-delay="<?= $delay ?>s"
                            data-wow-duration="0.8s">
                            <div class="icon-bx-wraper style-7 box-hover">
                                <div class="bg" style="background-image: url(assets/images/background/bg7.webp);"></div>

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
                </div>
            </section>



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