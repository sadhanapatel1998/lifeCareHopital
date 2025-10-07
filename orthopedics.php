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
                        <h1 class="wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.8s">Orthopedics Services</h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row wow fadeInUpp" data-wow-delay="0.4s"
                            data-wow-duration="0.8s">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">Orthopedics Services</li>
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
                                <img src="assets/images/services/orthopedics.jpg" alt="orthopedics" class="object-fit-cover">
                            </div>
                            <div class="content-item wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.7s">
                                <h2>Orthopedics Services</h2>
                                <p>Life Care Hospital provides comprehensive orthopedic care for bone, joint, and muscle
                                    disorders. Our team of experienced orthopedic surgeons and physiotherapists deliver
                                    personalized treatment plans for injuries, degenerative conditions, and
                                    sports-related issues.</p>
                                <p>We focus on pain relief, mobility restoration, and long-term musculoskeletal health
                                    using advanced surgical techniques, minimally invasive procedures, and modern
                                    rehabilitation methods.</p>
                            </div>
                            <div class="content-item wow fadeInUpp" data-wow-delay="0.3s" data-wow-duration="0.7s">
                                <h3>Features of Our Orthopedic Services</h3>
                                <ul class="list-check text-secondary m-b30">
                                    <li><strong>Expert Orthopedic Surgeons:</strong> Skilled specialists in trauma,
                                        joint replacement, and spine surgery.</li>
                                    <li><strong>Advanced Treatment Options:</strong> Minimally invasive surgery,
                                        arthroscopy, and modern fracture management techniques.</li>
                                    <li><strong>Comprehensive Rehabilitation:</strong> Physiotherapy and exercise
                                        programs for faster recovery and improved mobility.</li>
                                    <li><strong>Patient-Centered Care:</strong> Personalized treatment plans focusing on
                                        safety, comfort, and long-term outcomes.</li>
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