<?php
$team_members = [
    [
        'img' => 'assets/images/team/dr-j-k-gupta.jpg',
        'name' => 'Dr. J K Gupta',
        'position' => 'ENT Specialist'
    ],
    [
        'img' => 'assets/images/team/dr-g-p-pathak.jpg',
        'name' => 'Dr. G P Pathak',
        'position' => 'Orthopedist'
    ],
        [
        'img' => 'assets/images/team/dr-abhilasha-pathak.jpg',
        'name' => 'Dr. Abhilasha Pathak',
        'position' => 'Gynecologist And Obstetrician'
    ],
        [
        'img' => 'assets/images/team/dr-yashpal-bundela.jpg',
        'name' => 'Dr. Yashpal Bundela',
        'position' => 'Neurosurgeon'
    ],
        [
        'img' => 'assets/images/team/dr-amit-kr-srivatsava.jpg',
        'name' => 'Dr. Amit Kr Srivatsava',
        'position' => 'Orthopedist'
    ],
            [
        'img' => 'assets/images/team/dr-anil-minocha.jpg',
        'name' => 'Dr. Anil Minocha',
        'position' => 'Cardiologist'
    ],
            [
        'img' => 'assets/images/team/dr-neeraj-kumar-goyal.jpg',
        'name' => 'Dr. Neeraj Kumar Goyal',
        'position' => 'Orthopaedic Surgeons'
    ],
            [
        'img' => 'assets/images/team/dr-amit-srivastava.jpg',
        'name' => 'Dr. Amit Srivastava  ',
        'position' => 'Spine Surgeons'
    ],
            [
        'img' => 'assets/images/team/dr-shazia-zaidi.jpg',
        'name' => 'Dr. Shazia Zaidi  ',
        'position' => 'Dermatologists'
    ],
            [
        'img' => 'assets/images/team/dr-anil-mincho.jpg',
        'name' => 'Dr. Anil Mincho  ',
        'position' => 'Neurosurgeon'
    ]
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

            <!-- Breadcum Section Start -->

            <div class="dz-bnr-inr dz-banner-dark overlay-secondary-middle dz-bnr-inr-md"
                style="background-image:url(assets/images/background/bg-banner.jpg);">
                <div class="container">
                    <div class="dz-bnr-inr-entry d-table-cell">
                        <h1 class="wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.8s">Team </h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row wow fadeInUpp" data-wow-delay="0.4s"
                            data-wow-duration="0.8s">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">Team </li>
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
                        <div class="col-xl-3 col-sm-6 wow fadeInUpp animated mb-4"
                            data-wow-delay="<?= 0.1 + ($index * 0.1) ?>s" data-wow-duration="0.8s">
                            <div class="dz-team dz-team-section style-1 box-hover <?= $index === 0 ? 'active' : '' ?>">
                                <div class="dz-media">
                                    <img src="<?= $member['img'] ?>" alt="/">
                                    <!-- <a href="#" class="btn btn-primary">
                                        <i class="feather icon-calendar m-r5"></i>
                                        Appointment Now
                                    </a> -->
                                </div>
                                <div class="dz-content d-block">
                                    <div class="clearfix text-center">
                                        <h3 class="dz-name"><a><?= $member['name'] ?></a></h3>
                                        <span class="dz-position"><?= $member['position'] ?></span>
                                    </div>
                                    <!-- <a href="#" class="btn btn-square btn-secondary">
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