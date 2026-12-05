<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conference Registration | SciConnect</title>

    <!-- Local Bootstrap CSS -->
    <link rel="stylesheet"
          href="assets/vendor/bootstrap/css/bootstrap.min.css">

    <!-- Your custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                <span class="brand-icon">&lt;/&gt;</></span>
                Campus<span class="brand-highlight">Lab</span>
            </a>

            <a href="index.php" class="btn btn-outline-primary">
                Back to Home
            </a>

        </div>
    </nav>


    <!-- REGISTRATION SECTION -->
    <section class="registration-section">

        <div class="container">

            <!-- Page Heading -->
            <div class="registration-heading text-center">
                <span class="section-label">JOIN THE CONFERENCE</span>

                <h1>Conference Registration</h1>

                <p>
                    Complete the form below to register as a participant
                    in our scientific conference.
                </p>
            </div>


            <!-- Capacity Information Placeholder -->
            <div class="capacity-notice">
                <span class="capacity-icon">ⓘ</span>

                <p>
                    Registration capacity information will be announced
                    soon. Please check back for availability updates.
                </p>
            </div>


            <!-- Registration Form -->
            <div class="registration-card">

                <form id="registrationForm">

                    <!-- PERSONAL INFORMATION -->
                    <div class="form-section-heading">
                        <h3>01. Personal Information</h3>
                        <p>Enter your contact and identification details.</p>
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="lastName" class="form-label">
                                Last Name <span>*</span>
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="lastName"
                                   name="lastName"
                                   placeholder="Enter your last name"
                                   required>
                        </div>


                        <div class="col-md-6">
                            <label for="firstName" class="form-label">
                                First Name <span>*</span>
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="firstName"
                                   name="firstName"
                                   placeholder="Enter your first name"
                                   required>
                        </div>


                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                Email Address <span>*</span>
                            </label>

                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email"
                                   placeholder="example@email.com"
                                   required>
                        </div>


                        <div class="col-md-6">
                            <label for="phone" class="form-label">
                                Phone Number <span>*</span>
                            </label>

                            <input type="tel"
                                   class="form-control"
                                   id="phone"
                                   name="phone"
                                   placeholder="+213 ..."
                                   required>
                        </div>


                        <div class="col-12">
                            <label for="organization" class="form-label">
                                Organization / Institution <span>*</span>
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="organization"
                                   name="organization"
                                   placeholder="University, company, or institution"
                                   required>
                        </div>

                    </div>


                    <hr class="registration-divider">


                    <!-- PARTICIPANT DETAILS -->
                    <div class="form-section-heading">
                        <h3>02. Participant Details</h3>
                        <p>Tell us about your participation.</p>
                    </div>


                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="category" class="form-label">
                                Participant Category <span>*</span>
                            </label>

                            <select class="form-select"
                                    id="category"
                                    name="category"
                                    required>

                                <option value="" selected disabled>
                                    Select your category
                                </option>

                                <option value="student">Student</option>
                                <option value="professional">Professional</option>
                                <option value="academic">Academic</option>

                            </select>
                        </div>


                        <!-- Student Certificate Placeholder -->
                        <div class="col-12">
                            <div class="student-certificate-placeholder">

                                <label for="certificate" class="form-label">
                                    Enrollment Certificate
                                </label>

                                <p>
                                    Required for student participants.
                                    This field will be displayed automatically
                                    when the Student category is selected.
                                </p>

                                <input type="file"
                                       class="form-control"
                                       id="certificate"
                                       name="certificate"
                                       accept=".pdf,.jpg,.jpeg,.png">

                                <small>
                                    Accepted formats: PDF, JPG, JPEG, PNG.
                                </small>

                            </div>
                        </div>


                        <!-- SESSION SELECTION -->
                        <div class="col-12">
                            <label for="sessions" class="form-label">
                                Desired Sessions <span>*</span>
                            </label>

                            <p class="field-description">
                                Select the sessions you would like to attend.
                                You can select more than one.
                            </p>

                            <select class="form-select"
                                    id="sessions"
                                    name="sessions[]"
                                    multiple
                                    size="5"
                                    required>

                                <option value="keynote">
                                    Keynote: The Future of Scientific Innovation
                                </option>

                                <option value="research">
                                    Research Presentations
                                </option>

                                <option value="workshop">
                                    Workshop: Emerging Technologies & Applications
                                </option>

                                <option value="networking">
                                    Lunch & Networking
                                </option>

                                <option value="closing">
                                    Closing Session
                                </option>

                            </select>

                            <small>
                                Hold Ctrl (Windows) or Command (Mac) to select
                                multiple sessions.
                            </small>
                        </div>

                    </div>


                    <hr class="registration-divider">


                    <!-- TERMS AND CONDITIONS -->
                    <div class="form-section-heading">
                        <h3>03. Terms & Conditions</h3>
                    </div>

                    <div class="terms-box">

                        <input type="checkbox"
                               id="terms"
                               name="terms"
                               required>

                        <label for="terms">
                            I have read and agree to the
                            <a href="#" target="_blank">Terms of Use</a>
                            and conference participation conditions.
                            <span>*</span>
                        </label>

                    </div>


                    <!-- SUBMIT BUTTON -->
                    <div class="registration-submit">

                        <p>
                            Fields marked with <span>*</span> are mandatory.
                        </p>

                        <button type="button"
                                class="btn btn-primary-custom">
                            Complete Registration
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>


    <!-- SIMPLE FOOTER -->
    <footer class="registration-footer">
        <div class="container">

            <p>
                © <?php echo date("Y"); ?> CampusLab.
                All rights reserved.
            </p>

            <a href="index.php">Back to Conference Website</a>

        </div>
    </footer>


    <!-- Local Bootstrap JS -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Costum js-->
    <script src="assets/js/script.js"></script>

</body>
</html>