<?php include("php-mailer.php") ?>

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
                        <h1 class="wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.8s">Contact Us</h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row wow fadeInUpp" data-wow-delay="0.4s"
                            data-wow-duration="0.8s">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">Contact Us</li>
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

            <!-- Contact us Section Start -->

            <section class="content-inner contact-us-section pb-0">
                <div class="container">
                    <div class="row g-xl-4 align-items-center">
                        <div class="col-xl-6 pe-xl-4 m-b10">
                            <div class="section-head style-1 m-b30">
                                <h2 class="title wow fadeInUpp" data-wow-delay="0.2s" data-wow-duration="0.5s">Connect
                                    with Us</h2>
                                <p class="small wow fadeInUpp" data-wow-delay="0.4s" data-wow-duration="0.5s">Reach out
                                    for support, inquiries, or to schedule your dental appointment. Fill out the form,
                                    and our team will promptly assist you and confirm your visit with our dental
                                    experts.</p>
                            </div>
                            <div class="form-wrapper style-1">
                                <div class="form-body background-blend-burn px-0 pt-0"
                                    style="background-image: url(images/background/bg2.png); background-size: cover;">

                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col-sm-6 m-b30">
                                                <div class="form-floating floating-underline input-light">
                                                    <input name="name" type="text" class="form-control text-dark"  value="<?= htmlspecialchars($name) ?>"
                                                        id="inputFirstName" placeholder="First Name">
                                                    <label for="inputFirstName">First Name</label>
                                                    <div class="error text-danger"><?= $nameErr ?></div>
                                                </div>
                                            </div>

                                            <div class="col-sm-6 m-b30">
                                                <div class="form-floating floating-underline input-light">
                                                    <input name="email" type="email" class="form-control"  value="<?= htmlspecialchars($email) ?>"
                                                        id="inputYourEmail" placeholder="Your Email">
                                                    <label for="inputYourEmail">Your Email</label>
                                                    <div class="error text-danger"><?= $emailErr ?></div>

                                                </div>
                                            </div>
                                            <div class="col-sm-6 m-b30">
                                                <div class="form-floating floating-underline input-light">
                                                    <input name="phone" type="number" class="form-control dz-number" value="<?= htmlspecialchars($email) ?>"
                                                        id="inputPhoneNumber" placeholder="Phone Number">
                                                    <label for="inputPhoneNumber">Phone Number</label>
                                                    <div class="error text-danger"><?= $phoneErr ?></div>

                                                </div>
                                            </div>
                                            <div class="col-sm-6 m-b30">
                                                <div class="form-floating floating-underline input-light">
                                                    <input name="subject" type="text" class="form-control" value="<?= htmlspecialchars($email) ?>"
                                                        id="inputLastName" placeholder="Enter Subject">
                                                    <label for="inputLastName">Subject</label>
                                                    <div class="error text-danger"><?= $subjectErr ?></div>

                                                </div>
                                            </div>
                                            <div class="col-sm-12 m-b30">
                                                <div class="form-floating floating-underline input-light">
                                                    <textarea name="message" class="form-control" id="inputMessage"
                                                        rows="4" placeholder="Select Service"></textarea>
                                                    <label for="inputMessage"><?= htmlspecialchars($message) ?></label>
                                                    <div class="error text-danger"><?= $messageErr ?></div>

                                                </div>
                                            </div>
                                            <div class="col-sm-12 text-end">
                                                <button type="submit" name="submit" value="submit"
                                                    class="btn btn-lg btn-icon btn-secondary btn-shadow m-r30 mb-3 mb-sm-0">
                                                    Submit <span class="right-icon"><i
                                                            class="fa fa-arrow-right"></i></span>
                                                </button>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                        <div class="col-xl-6 m-b30" data-bottom-top="transform: translateY(50px)"
                            data-top-bottom="transform: translateY(-50px)">
                            <div class="row">
                                <div class="col-md-6 m-b20 wow fadeInUpp" data-wow-delay="0.2s"
                                    data-wow-duration="0.5s">
                                    <div class="icon-bx-wraper style-8 box-hover btn-secondary ">
                                        <div class="icon-bx">
                                            <span class="icon-cell">
                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                        <div class="icon-content">
                                            <h4 class="dz-title text-white">Address</h4>
                                            <p class="text-white">E-1, Near Sai Mandir, badal marg, Sector 61-201307</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 m-b20 wow fadeInUpp" data-wow-delay="0.4s"
                                    data-wow-duration="0.5s">
                                    <div class="icon-bx-wraper style-8 box-hover">
                                        <div class="icon-bx">
                                            <span class="icon-cell">
                                                <i class="fa fa-phone"></i>
                                            </span>
                                        </div>
                                        <div class="icon-content">
                                            <h4 class="dz-title text-white">Call Us</h4>
                                            <p class="text-white"><a href="tel:9211725272" class="text-white">+91 92117
                                                    25272</a>,<br>
                                                <a href="tel:9211725273" class="text-white">+91 92117
                                                    25273</a></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 m-b20 wow fadeInUpp" data-wow-delay="0.6s"
                                    data-wow-duration="0.5s">
                                    <div class="icon-bx-wraper style-8 box-hover">
                                        <div class="icon-bx">
                                            <span class="icon-cell">
                                                <i class="fa fa-envelope"></i>
                                            </span>
                                        </div>
                                        <div class="icon-content">
                                            <h4 class="dz-title text-white">Send us a Mail</h4>
                                            <p class="text-white">
                                                <a href="mailto:Lifecare61@gmail.com"
                                                    class="text-white">Lifecare61@gmail.com</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 m-b20 wow fadeInUpp" data-wow-delay="0.8s"
                                    data-wow-duration="0.5s">
                                    <div class="icon-bx-wraper style-8 box-hover">
                                        <div class="icon-bx">
                                            <span class="icon-cell">
                                                <i class="fa fa-clock"></i>
                                            </span>
                                        </div>
                                        <div class="icon-content">
                                            <h4 class="dz-title text-white">Opening Time</h4>
                                            <p class="text-white">Mon-Sat: 11:30AM - 01:30PM and 06:30PM - 09:00PM<br>
                                                Sun: 11:00AM - 12:00PM</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="map-container">
                    <iframe class="iframe-map"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.2092587812026!2d77.36759467522441!3d28.59349848585277!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce578f35a99b9%3A0xf87abdfd269461ae!2sLife%20Care%20Hospital!5e0!3m2!1sen!2sin!4v1759838248732!5m2!1sen!2sin"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </section>

            <!-- Contact us Section end -->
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