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
                        <h1 class="wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.8s">Emergency Care </h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row wow fadeInUpp" data-wow-delay="0.4s"
                            data-wow-duration="0.8s">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">Emergency Care </li>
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
                                <img src="assets/images/services/emergency.jpg" alt="emergency care" class="object-fit-cover">
                            </div>
                            <div class="content-item wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.7s">
                                <h2>Emergency Care Services</h2>
                                <p>Life Care Hospital offers round-the-clock emergency care to handle critical medical
                                    situations with speed and efficiency. Our emergency department is staffed with
                                    experienced doctors, nurses, and paramedics ready to provide immediate life-saving
                                    interventions.</p>
                                <p>From accidents and heart attacks to severe injuries and sudden illnesses, our
                                    emergency team ensures rapid assessment, stabilization, and treatment, prioritizing
                                    patient safety and well-being at every step.</p>
                            </div>
                            <div class="content-item wow fadeInUpp" data-wow-delay="0.3s" data-wow-duration="0.7s">
                                <h3>Features of Our Emergency Care Services</h3>
                                <ul class="list-check text-secondary m-b30">
                                    <li><strong>24/7 Availability:</strong> Emergency department open all day, every day
                                        to provide immediate care.</li>
                                    <li><strong>Trained Emergency Team:</strong> Experienced doctors, nurses, and
                                        paramedics handling all types of emergencies.</li>
                                    <li><strong>Advanced Life-Saving Equipment:</strong> Equipped with ventilators,
                                        defibrillators, and monitoring systems for critical care.</li>
                                    <li><strong>Rapid Response & Stabilization:</strong> Quick triage and treatment to
                                        stabilize patients and prevent complications.</li>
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