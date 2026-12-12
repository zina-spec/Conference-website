<?php
session_start();

$formErrors = $_SESSION['form_errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
$oldSessions = $_SESSION['old_sessions'] ?? [];
$oldTerms = $_SESSION['old_terms'] ?? false;

$formSuccess = $_SESSION['form_success'] ?? false;
$registrationReference = $_SESSION['registration_reference'] ?? '';

unset(
    $_SESSION['form_errors'],
    $_SESSION['old_input'],
    $_SESSION['old_sessions'],
    $_SESSION['old_terms'],
    $_SESSION['form_success'],
    $_SESSION['registration_reference']
);

function escapeHtml($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conference Registration | SciConnect</title>

    <!-- Local Bootstrap CSS -->
    <link rel="stylesheet"
          href="assets/vendor/bootstrap/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                <span class="brand-icon">&lt;/&gt;</span>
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

            <!-- PAGE HEADING -->
            <div class="registration-heading text-center">

                <span class="section-label">JOIN THE CONFERENCE</span>

                <h1>Conference Registration</h1>

                <p>
                    Complete the form below to register as a participant
                    in our scientific conference.
                </p>

            </div>


            <!-- CAPACITY INFORMATION -->
            <div class="capacity-notice">

                <span class="capacity-icon">ⓘ</span>

                <p>
                    Registration capacity information will be announced
                    soon. Please check back for availability updates.
                </p>

            </div>


            <!-- REGISTRATION FORM -->
            <div class="registration-card">

                <?php if ($formSuccess): ?>

                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">Registration successful!</h4>

                    <p>Your registration has been received successfully.</p>

                    <p class="mb-0">
                        Your registration reference is:
                        <strong><?= escapeHtml($registrationReference) ?></strong>
                    </p>
                </div>

            <?php endif; ?>


            <?php if (isset($formErrors['_general'])): ?>

                <div class="alert alert-danger" role="alert">
                    <?= escapeHtml($formErrors['_general']) ?>
                </div>

            <?php endif; ?>

                <form id="registrationForm"
                      action="includes/registration_handler.php"
                      method="POST"
                      enctype="multipart/form-data">


                    <!-- PERSONAL INFORMATION -->
                    <div class="form-section-heading">

                        <h3>01. Personal Information</h3>

                        <p>Enter your contact and identification details.</p>

                    </div>


                    <div class="row g-4">

                        <!-- LAST NAME -->
                        <div class="col-md-6">

                            <label for="lastName" class="form-label">
                                Last Name <span>*</span>
                            </label>

                            <input type="text"
                                   class="form-control <?= isset($formErrors['lastName']) ? 'is-invalid' : '' ?>"
                                   id="lastName"
                                   name="lastName"
                                   placeholder="Enter your last name"
                                   maxlength="100"
                                   value="<?= escapeHtml($oldInput['lastName'] ?? '') ?>"
                                   required>

                            <div class="invalid-feedback">
                                <?= escapeHtml($formErrors['lastName'] ?? '') ?>
                            </div>

                        </div>


                        <!-- FIRST NAME -->
                        <div class="col-md-6">

                            <label for="firstName" class="form-label">
                                First Name <span>*</span>
                            </label>

                            <input type="text"
                                   class="form-control <?= isset($formErrors['firstName']) ? 'is-invalid' : '' ?>"
                                   id="firstName"
                                   name="firstName"
                                   placeholder="Enter your first name"
                                   maxlength="100"
                                   value="<?= escapeHtml($oldInput['firstName'] ?? '') ?>"
                                   required>

                            <div class="invalid-feedback">
                                <?= escapeHtml($formErrors['firstName'] ?? '') ?>
                            </div>

                        </div>


                        <!-- EMAIL -->
                        <div class="col-md-6">

                            <label for="email" class="form-label">
                                Email Address <span>*</span>
                            </label>

                            <input type="email"
                                   class="form-control <?= isset($formErrors['email']) ? 'is-invalid' : '' ?>"
                                   id="email"
                                   name="email"
                                   maxlength="255"
                                   placeholder="example@email.com"
                                   value="<?= escapeHtml($oldInput['email'] ?? '') ?>"
                                   required>

                            <div class="invalid-feedback">
                                <?= escapeHtml($formErrors['email'] ?? '') ?>
                            </div>

                        </div>


                        <!-- PHONE -->
                        <div class="col-md-6">

                            <label for="phone" class="form-label">
                                Phone Number <span>*</span>
                            </label>

                            <input type="tel"
                                   class="form-control <?= isset($formErrors['phone']) ? 'is-invalid' : '' ?>"
                                   id="phone"
                                   name="phone"
                                   maxlength="30"
                                   pattern="[0-9+() .-]{9}"
                                   placeholder="+213 ..."
                                   title="Enter a phone number using 7 to 30 characters."
                                   value="<?= escapeHtml($oldInput['phone'] ?? '') ?>"
                                   required>

                            <div class="invalid-feedback">
                                <?= escapeHtml($formErrors['phone'] ?? '') ?>
                            </div>

                        </div>


                        <!-- ORGANIZATION -->
                        <div class="col-12">

                            <label for="organization" class="form-label">
                                Organization / Institution <span>*</span>
                            </label>

                            <input type="text"
                                   class="form-control <?= isset($formErrors['organization']) ? 'is-invalid' : '' ?>"
                                   id="organization"
                                   name="organization"
                                   maxlength="255"
                                   placeholder="University, company, or institution"
                                   value="<?= escapeHtml($oldInput['organization'] ?? '') ?>"
                                   required>

                            <div class="invalid-feedback">
                                <?= escapeHtml($formErrors['organization'] ?? '') ?>
                            </div>

                        </div>

                    </div>


                    <hr class="registration-divider">


                    <!-- PARTICIPANT DETAILS -->
                    <div class="form-section-heading">

                        <h3>02. Participant Details</h3>

                        <p>Tell us about your participation.</p>

                    </div>


                    <div class="row g-4">

                        <!-- PARTICIPANT CATEGORY -->
                        <div class="col-md-6">

                            <label for="category" class="form-label">
                                Participant Category <span>*</span>
                            </label>

                            <select class="form-select <?= isset($formErrors['category']) ? 'is-invalid' : '' ?>"
                                    id="category"
                                    name="category"
                                    required>

                                <option value=""
                                        disabled
                                    <?= empty($oldInput['category']) ? 'selected' : '' ?>>
                                    Select your category
                                </option>

                                <option value="student"
                                    <?= ($oldInput['category'] ?? '') === 'student' ? 'selected' : '' ?>>
                                    Student
                                </option>

                                <option value="professional"
                                    <?= ($oldInput['category'] ?? '') === 'professional' ? 'selected' : '' ?>>
                                    Professional
                                </option>

                                <option value="academic"
                                    <?= ($oldInput['category'] ?? '') === 'academic' ? 'selected' : '' ?>>
                                    Academic
                                </option>

                            </select>

                            <div class="invalid-feedback">
                                <?= escapeHtml($formErrors['category'] ?? '') ?>
                            </div>

                        </div>


                        <!-- STUDENT CERTIFICATE -->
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
                                    class="form-control <?= isset($formErrors['certificate']) ? 'is-invalid' : '' ?>"
                                    id="certificate"
                                    name="certificate"
                                    accept=".pdf,.jpg,.jpeg,.png">

                                <div class="invalid-feedback">
                                    <?= escapeHtml($formErrors['certificate'] ?? '') ?>
                                </div>

                                <small>
                                    Accepted formats: PDF, JPG, JPEG, PNG.
                                </small>

                            </div>

                        </div>


                        <!-- SESSION SELECTION -->
                        <!-- SESSION SELECTION -->
<div class="col-12">

    <fieldset class="session-picker <?= isset($formErrors['sessions']) ? 'is-invalid' : '' ?>"
              id="sessions">

        <legend class="form-label">
            Desired Sessions <span>*</span>
        </legend>

        <p class="field-description">
            Tap the sessions you would like to attend.
            You can select more than one.
        </p>

        <div class="session-options">

            <div class="session-option">
                <input type="checkbox"
                       class="session-check"
                       id="session-keynote"
                       name="sessions[]"
                       value="keynote"
                       <?= in_array('keynote', $oldSessions, true) ? 'checked' : '' ?>>
                <label for="session-keynote">
                    <span class="session-check-box" aria-hidden="true"></span>
                    <span class="session-option-text">
                        Keynote: The Future of Scientific Innovation
                    </span>
                </label>
            </div>

            <div class="session-option">
                <input type="checkbox"
                       class="session-check"
                       id="session-research"
                       name="sessions[]"
                       value="research"
                       <?= in_array('research', $oldSessions, true) ? 'checked' : '' ?>>
                <label for="session-research">
                    <span class="session-check-box" aria-hidden="true"></span>
                    <span class="session-option-text">
                        Research Presentations
                    </span>
                </label>
            </div>

            <div class="session-option">
                <input type="checkbox"
                       class="session-check"
                       id="session-workshop"
                       name="sessions[]"
                       value="workshop"
                       <?= in_array('workshop', $oldSessions, true) ? 'checked' : '' ?>>
                <label for="session-workshop">
                    <span class="session-check-box" aria-hidden="true"></span>
                    <span class="session-option-text">
                        Workshop: Emerging Technologies & Applications
                    </span>
                </label>
            </div>

            <div class="session-option">
                <input type="checkbox"
                       class="session-check"
                       id="session-networking"
                       name="sessions[]"
                       value="networking"
                       <?= in_array('networking', $oldSessions, true) ? 'checked' : '' ?>>
                <label for="session-networking">
                    <span class="session-check-box" aria-hidden="true"></span>
                    <span class="session-option-text">
                        Lunch & Networking
                    </span>
                </label>
            </div>

            <div class="session-option">
                <input type="checkbox"
                       class="session-check"
                       id="session-closing"
                       name="sessions[]"
                       value="closing"
                       <?= in_array('closing', $oldSessions, true) ? 'checked' : '' ?>>
                <label for="session-closing">
                    <span class="session-check-box" aria-hidden="true"></span>
                    <span class="session-option-text">
                        Closing Session
                    </span>
                </label>
            </div>

        </div>

        <!-- Filled in by session-picker.js -->
        <p class="session-count" id="sessionCount" aria-live="polite" hidden></p>

        <!-- Server error (or the instant one from session-picker.js) -->
        <div class="session-error"
             id="sessionsError"
             role="alert"
             <?= isset($formErrors['sessions']) ? '' : 'hidden' ?>>
            <?= escapeHtml($formErrors['sessions'] ?? '') ?>
        </div>

    </fieldset>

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
                               required
                               <?= $oldTerms ? 'checked' : '' ?>>

                        <label for="terms">
                            I have read and agree to the
                            <a href="#" target="_blank">Terms of Use</a>
                            and conference participation conditions.
                            <span>*</span>
                        </label>

                        <?php if (isset($formErrors['terms'])): ?>

                            <div class="text-danger small mt-2">
                                <?= escapeHtml($formErrors['terms']) ?>
                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- SUBMIT BUTTON -->
                    <div class="registration-submit">

                        <p>
                            Fields marked with <span>*</span> are mandatory.
                        </p>

                        <button type="submit"
                                class="btn btn-primary-custom">
                            Complete Registration
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="registration-footer">

        <div class="container">

            <p>
                © <?php echo date("Y"); ?> CampusLab.
                All rights reserved.
            </p>

            <a href="index.php">Back to Conference Website</a>

        </div>

    </footer>


    <!-- LOCAL BOOTSTRAP JS -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- CUSTOM JS -->
    <script src="assets/js/script.js"></script>

</body>
</html>
