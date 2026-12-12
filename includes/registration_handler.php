
<?php

session_start();

require_once __DIR__ . '/../config/database.php';

// Only accept form submissions.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}


// --------------------------------------------------
// HELPER: RETURN TO THE FORM WITH ERRORS
// --------------------------------------------------

function returnWithErrors($errors, $oldInput, $sessions, $terms)
{
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_input'] = $oldInput;
    $_SESSION['old_sessions'] = $sessions;
    $_SESSION['old_terms'] = $terms;

    header('Location: ../registration.php');
    exit;
}


// --------------------------------------------------
// 1. RETRIEVE FORM DATA
// --------------------------------------------------

function getPostString($field)
{
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
        return '';
    }

    return trim($_POST[$field]);
}

$lastName     = getPostString('lastName');
$firstName    = getPostString('firstName');
$email        = getPostString('email');
$phone        = getPostString('phone');
$organization = getPostString('organization');
$category     = getPostString('category');

$termsAccepted = isset($_POST['terms']);

$oldInput = [
    'lastName' => $lastName,
    'firstName' => $firstName,
    'email' => $email,
    'phone' => $phone,
    'organization' => $organization,
    'category' => $category
];

$errors = [];


// --------------------------------------------------
// 2. VALIDATE PERSONAL INFORMATION
// --------------------------------------------------

if ($lastName === '') {
    $errors['lastName'] = 'Last name is required.';
} elseif (strlen($lastName) > 100) {
    $errors['lastName'] = 'Last name must not exceed 100 characters.';
}

if ($firstName === '') {
    $errors['firstName'] = 'First name is required.';
} elseif (strlen($firstName) > 100) {
    $errors['firstName'] = 'First name must not exceed 100 characters.';
}

if ($email === '') {
    $errors['email'] = 'Email address is required.';
} elseif (
    strlen($email) > 255 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $errors['email'] = 'Please enter a valid email address.';
}

if ($phone === '') {
    $errors['phone'] = 'Phone number is required.';
} elseif (
    strlen($phone) > 30 ||
    !preg_match('/^[0-9+()\s.-]{7,30}$/', $phone)
) {
    $errors['phone'] = 'Please enter a valid phone number.';
}

if ($organization === '') {
    $errors['organization'] = 'Organization is required.';
} elseif (strlen($organization) > 255) {
    $errors['organization'] = 'Organization must not exceed 255 characters.';
}


// --------------------------------------------------
// 3. VALIDATE PARTICIPANT CATEGORY
// --------------------------------------------------

$allowedCategories = [
    'student',
    'professional',
    'academic'
];

if (!in_array($category, $allowedCategories, true)) {
    $errors['category'] = 'Please select a valid participant category.';
}


// --------------------------------------------------
// 4. VALIDATE SELECTED SESSIONS
// --------------------------------------------------

$allowedSessions = [
    'keynote',
    'research',
    'workshop',
    'networking',
    'closing'
];

$sessions = $_POST['sessions'] ?? [];

if (!is_array($sessions)) {
    $sessions = [];
}

$sessions = array_values(array_unique($sessions));

if (empty($sessions)) {
    $errors['sessions'] = 'Please select at least one session.';
} else {
    foreach ($sessions as $session) {
        if (
            !is_string($session) ||
            !in_array($session, $allowedSessions, true)
        ) {
            $errors['sessions'] = 'One or more selected sessions are invalid.';
            break;
        }
    }
}


// --------------------------------------------------
// 5. VALIDATE TERMS
// --------------------------------------------------

if (!$termsAccepted) {
    $errors['terms'] = 'You must accept the terms and conditions.';
}


// --------------------------------------------------
// 6. VALIDATE STUDENT CERTIFICATE
// --------------------------------------------------

$certificate = $_FILES['certificate'] ?? null;

$certificateExtension = null;
$certificateTemporaryPath = null;

if ($category === 'student') {

    if (
        $certificate === null ||
        !isset($certificate['error']) ||
        $certificate['error'] === UPLOAD_ERR_NO_FILE
    ) {
        $errors['certificate'] = 'Students must upload an enrollment certificate.';

    } elseif ($certificate['error'] !== UPLOAD_ERR_OK) {

        $errors['certificate'] = 'The certificate upload failed. Please try again.';

    } elseif ($certificate['size'] > 5 * 1024 * 1024) {

        $errors['certificate'] = 'The certificate must not exceed 5 MB.';

    } elseif (!is_uploaded_file($certificate['tmp_name'])) {

        $errors['certificate'] = 'Invalid certificate upload.';

    } else {

        $extension = strtolower(
            pathinfo($certificate['name'], PATHINFO_EXTENSION)
        );

        $allowedMimeTypes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png'
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($certificate['tmp_name']);

        if (
            !isset($allowedMimeTypes[$extension]) ||
            $allowedMimeTypes[$extension] !== $mimeType
        ) {
            $errors['certificate'] = 'Only valid PDF, JPG, JPEG or PNG certificates are accepted.';

        } else {

            $certificateExtension = $extension;
            $certificateTemporaryPath = $certificate['tmp_name'];
        }
    }
}


// --------------------------------------------------
// 7. RETURN IF VALIDATION ERRORS EXIST
// --------------------------------------------------

if (!empty($errors)) {
    returnWithErrors(
        $errors,
        $oldInput,
        $sessions,
        $termsAccepted
    );
}


// --------------------------------------------------
// 8. CHECK THAT SELECTED SESSIONS EXIST IN MYSQL
// --------------------------------------------------

$placeholders = implode(',', array_fill(0, count($sessions), '?'));

$sessionQuery = $pdo->prepare(
    "SELECT session_id, session_code
     FROM sessions
     WHERE session_code IN ($placeholders)"
);

$sessionQuery->execute($sessions);
$sessionRows = $sessionQuery->fetchAll();

if (count($sessionRows) !== count($sessions)) {

    returnWithErrors(
        ['sessions' => 'One or more selected sessions do not exist.'],
        $oldInput,
        $sessions,
        $termsAccepted
    );
}


// --------------------------------------------------
// 9. CHECK DUPLICATE EMAIL
// --------------------------------------------------

$duplicateQuery = $pdo->prepare(
    "SELECT registration_id
     FROM registrations
     WHERE email = ?
     LIMIT 1"
);

$duplicateQuery->execute([$email]);

if ($duplicateQuery->fetch()) {

    returnWithErrors(
        ['email' => 'This email address is already registered.'],
        $oldInput,
        $sessions,
        $termsAccepted
    );
}


// --------------------------------------------------
// 10. PREPARE CERTIFICATE STORAGE
// --------------------------------------------------

$uploadDirectory = __DIR__ . '/../uploads/certificates/';

$certificatePath = null;
$uploadedAbsolutePath = null;
$storedFileName = null;

if ($category === 'student') {

    if (
        !is_dir($uploadDirectory) ||
        !is_writable($uploadDirectory)
    ) {
        returnWithErrors(
            ['certificate' => 'The certificate upload folder is unavailable.'],
            $oldInput,
            $sessions,
            $termsAccepted
        );
    }

    try {
        $storedFileName = bin2hex(random_bytes(16))
            . '.' . $certificateExtension;
    } catch (Throwable $e) {
        returnWithErrors(
            ['certificate' => 'Could not prepare the certificate upload.'],
            $oldInput,
            $sessions,
            $termsAccepted
        );
    }

    $certificatePath = 'uploads/certificates/' . $storedFileName;
    $uploadedAbsolutePath = $uploadDirectory . $storedFileName;
}


// --------------------------------------------------
// 11. SAVE REGISTRATION USING A TRANSACTION
// --------------------------------------------------

try {

    $pdo->beginTransaction();


    // Lock the capacity settings row.
    $capacityQuery = $pdo->prepare(
        "SELECT max_capacity
         FROM conference_settings
         WHERE setting_id = 1
         FOR UPDATE"
    );

    $capacityQuery->execute();
    $settings = $capacityQuery->fetch();

    if (!$settings) {
        throw new RuntimeException('Conference capacity settings were not found.');
    }


    // Count pending and confirmed registrations.
    $countQuery = $pdo->query(
        "SELECT COUNT(*)
         FROM registrations
         WHERE status IN ('pending', 'confirmed')"
    );

    $currentRegistrations = (int) $countQuery->fetchColumn();

    $maximumCapacity = $settings['max_capacity'];


    // Check capacity before accepting the participant.
    if (
        $maximumCapacity !== null &&
        $currentRegistrations >= (int) $maximumCapacity
    ) {
        $pdo->rollBack();

        returnWithErrors(
            ['_general' => 'Sorry, the conference is full. Registration is currently closed.'],
            $oldInput,
            $sessions,
            $termsAccepted
        );
    }


    // Move the validated student certificate.
    if ($category === 'student') {

        if (!move_uploaded_file(
            $certificateTemporaryPath,
            $uploadedAbsolutePath
        )) {
            throw new RuntimeException('Could not save the uploaded certificate.');
        }
    }


    // Insert the participant.
    $insertRegistration = $pdo->prepare(
        "INSERT INTO registrations (
            last_name,
            first_name,
            email,
            phone,
            organization,
            category,
            certificate_path,
            terms_accepted_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
    );

    $insertRegistration->execute([
        $lastName,
        $firstName,
        $email,
        $phone,
        $organization,
        $category,
        $certificatePath
    ]);


    // Get the newly generated registration ID.
    $registrationId = (int) $pdo->lastInsertId();


    // Insert every selected session.
    $insertSession = $pdo->prepare(
        "INSERT INTO registration_sessions (
            registration_id,
            session_id
        ) VALUES (?, ?)"
    );

    foreach ($sessionRows as $sessionRow) {

        $insertSession->execute([
            $registrationId,
            $sessionRow['session_id']
        ]);
    }


    // Commit all database changes.
    $pdo->commit();


    // Generate a readable registration reference.
    $registrationReference = 'CL-' . str_pad(
        (string) $registrationId,
        6,
        '0',
        STR_PAD_LEFT
    );


    // Save success information for registration.php.
    $_SESSION['form_success'] = true;
    $_SESSION['registration_reference'] = $registrationReference;

    header('Location: ../registration.php');
    exit;


} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Remove the uploaded certificate if the transaction failed.
    if (
        $uploadedAbsolutePath !== null &&
        file_exists($uploadedAbsolutePath)
    ) {
        unlink($uploadedAbsolutePath);
    }

    error_log($e->getMessage());

    // MySQL error 1062 means a duplicate value, such as an email.
    if (
        isset($e->errorInfo[1]) &&
        (int) $e->errorInfo[1] === 1062
    ) {
        returnWithErrors(
            ['email' => 'This email address is already registered.'],
            $oldInput,
            $sessions,
            $termsAccepted
        );
    }

    returnWithErrors(
        ['_general' => 'A database error occurred. Please try again later.'],
        $oldInput,
        $sessions,
        $termsAccepted
    );


} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Do not leave an uploaded certificate without its registration.
    if (
        $uploadedAbsolutePath !== null &&
        file_exists($uploadedAbsolutePath)
    ) {
        unlink($uploadedAbsolutePath);
    }

    error_log($e->getMessage());

    returnWithErrors(
        ['_general' => 'We could not complete your registration. Please try again.'],
        $oldInput,
        $sessions,
        $termsAccepted
    );
}
