<section class="content-wrapper style-12 bg-secondary background-blend-burn"
    style="background-image: url(assets/images/background/bg1.webp);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="content-info">
                    <div class="section-head style-3 m-b40">
                        <h2 class="title text-white m-b0 ">Make An <span class="text-red">Appointment</span>
                        </h2>
                    </div>
                    <div class="form-wrapper">
                        <div class="form-body">
                            <form action="" method="POST">
                                <div class="row g-3">
                                    <!-- Name -->
                                    <div class="col-xl-4 col-sm-6 m-b10">
                                        <div class="form-floating floating-outline input-light">
                                            <input name="name" type="text" class="form-control" placeholder="Your Name" value="<?= htmlspecialchars($name) ?>">
                                            <label>Your Name</label>
                                            <div class="error text-danger"><?= $nameErr ?></div>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-xl-4 col-sm-6 m-b10">
                                        <div class="form-floating floating-outline input-light">
                                            <input name="email" type="email" class="form-control"  value="<?= htmlspecialchars($email) ?>"
                                                placeholder="Your Email">
                                            <label>Your Email</label>
                                            <div class="error text-danger"><?= $emailErr ?></div>
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-xl-4 col-sm-6 m-b10">
                                        <div class="form-floating floating-outline input-light">
                                            <input name="phone" type="number" class="form-control" value="<?= htmlspecialchars($phone) ?>"
                                                placeholder="Mobile Number">
                                            <label>Mobile Number</label>
                                            <div class="error text-danger"><?= $phoneErr ?></div>
                                        </div>
                                    </div>

                                    <!-- Subject -->
                                    <div class="col-xl-8 col-sm-6 m-b10">
                                        <div class="form-floating floating-outline input-light">
                                            <input name="subject" type="text" class="form-control" value="<?= htmlspecialchars($subject) ?>"
                                                placeholder="Subject">
                                            <label>Subject</label>
                                            <div class="error text-danger"><?= $subjectErr ?></div>
                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-xl-4 col-sm-6 m-b10">
                                        <button type="submit" name="submit" value="submit"
                                            class="btn btn-lg btn-icon btn-white shadow-sm w-100">
                                            <span class="w-100">Appointment</span>
                                            <span class="right-icon bg-secondary"><i
                                                    class="fa fa-arrow-right"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-4 align-self-end">
                <div class="content-media wow fadeInUpp" data-wow-delay="1.0s" data-wow-duration="0.8s">
                    <img src="assets/images/about/team.png" alt="">
                </div>
            </div>
        </div>
    </div>
</section>