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

            <!-- Breadcum Section Start -->

            <div class="dz-bnr-inr dz-banner-dark overlay-secondary-middle dz-bnr-inr-md"
                style="background-image:url(assets/images/background/bg-banner.jpg);">
                <div class="container">
                    <div class="dz-bnr-inr-entry d-table-cell">
                        <h1 class="wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.8s">Ambulance Services </h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row wow fadeInUpp" data-wow-delay="0.4s"
                            data-wow-duration="0.8s">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">Ambulance Services </li>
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

            <!-- Blog Setails Start  -->

            <section class="content-inner service-single">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 m-b30">
                            <aside class="side-bar sticky-top left">

                                <!-- Side bar Start -->

                                <?php include("side-bar.php") ?>

                                <!-- Side bar End  -->

                                <!-- Contat info -->

                                <?php include("contact-details.php") ?>

                                <!-- Contact info -->

                            </aside>
                        </div>
                        <div class="col-lg-8 single-inner order-lg-1">
                            <div class="single-media dz-media single-media height-sm radius-lg wow fadeInUpp"
                                data-wow-delay="0.1s" data-wow-duration="0.7s">
                                <img src="assets/images/services/ambulance.jpg" alt="ambulance" class="object-fit-cover">
                            </div>
                            <div class="content-item wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.7s">
                                <h2>Ambulance Services</h2>
                                <p>Life Care Hospital provides prompt and reliable ambulance services for emergencies,
                                    patient transfers, and critical care transportation. Our ambulances are equipped
                                    with modern medical equipment and staffed with trained paramedics to ensure safe and
                                    timely care.</p>
                                <p>Whether it’s a medical emergency, hospital transfer, or critical patient transport,
                                    our ambulance service ensures immediate assistance and professional care at every
                                    step.</p>
                            </div>
                            <div class="content-item wow fadeInUpp" data-wow-delay="0.3s" data-wow-duration="0.7s">
                                <h3>Features of Our Ambulance Service</h3>
                                <ul class="list-check text-secondary m-b30">
                                    <li><strong>24/7 Availability:</strong> Our ambulances are ready around the clock to
                                        respond to emergencies.</li>
                                    <li><strong>Advanced Medical Equipment:</strong> Each vehicle is equipped with
                                        oxygen, stretchers, first-aid kits, and monitoring devices.</li>
                                    <li><strong>Trained Paramedics:</strong> Skilled professionals accompany patients to
                                        provide critical care during transport.</li>
                                    <li><strong>Rapid Response & Patient Safety:</strong> Fast and safe transportation
                                        ensures timely medical attention for patients in need.</li>
                                </ul>
                            </div>


                            <!-- Faq Section Start -->

                            <?php include("faq.php") ?>

                            <!-- Faq Section End -->

                        </div>
                    </div>
                </div>
            </section>


            <!-- Blog Details End  -->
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