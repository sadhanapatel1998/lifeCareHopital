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
                        <h1 class="wow fadeInUppp" data-wow-delay="0.2s" data-wow-duration="0.8s">Dental Services </h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row wow fadeInUppp" data-wow-delay="0.4s"
                            data-wow-duration="0.8s">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">Dental Services </li>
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
                            <div class="single-media dz-media single-media height-sm radius-lg wow fadeInUppp"
                                data-wow-delay="0.1s" data-wow-duration="0.7s">
                                <img src="assets/images/services/dental.jpg" alt="dental service" class="object-fit-cover">
                            </div>
                            <div class="content-item wow fadeInUppp" data-wow-delay="0.2s" data-wow-duration="0.7s">
                                <h2>Dental Services</h2>
                                <p>Life Care Hospital provides comprehensive dental services to maintain and enhance
                                    oral health. Our experienced dentists offer preventive, restorative, and cosmetic
                                    treatments tailored to each patient’s needs.</p>
                                <p>From routine check-ups and cleanings to advanced procedures like root canals, crowns,
                                    and teeth whitening, we prioritize patient comfort, safety, and long-term dental
                                    wellness.</p>
                            </div>
                            <div class="content-item wow fadeInUppp" data-wow-delay="0.3s" data-wow-duration="0.7s">
                                <h3>Features of Our Dental Services</h3>
                                <ul class="list-check text-secondary m-b30">
                                    <li><strong>Preventive Care:</strong> Regular check-ups, cleanings, and oral hygiene
                                        guidance to prevent dental problems.</li>
                                    <li><strong>Restorative Treatments:</strong> Fillings, root canals, crowns, and
                                        bridges to restore oral function.</li>
                                    <li><strong>Cosmetic Dentistry:</strong> Teeth whitening, veneers, and smile
                                        makeover solutions for aesthetic improvement.</li>
                                    <li><strong>Advanced Technology:</strong> Digital X-rays, intraoral cameras, and
                                        modern equipment for accurate diagnosis and treatment.</li>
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