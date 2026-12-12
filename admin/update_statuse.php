
<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registrations.php');
    exit;
}

// Validate registration ID.
$id = filter_input(INPUT_POST, 'registration_id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid registration reference.');
}

// Validate requested action.
$action = $_POST['action'] ?? '';

if (!in_array($action, ['confirm', 'reject'], true)) {
    http_response_code(400);
    exit('Invalid registration action.');
}

// Verify CSRF token.
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    exit('Invalid security token. Please return and try again.');
}

try {
    $pdo->beginTransaction();

    /*
     * Lock the capacity settings row.
     * The registration handler uses this same row when accepting
     * registrations, so capacity-related operations are serialized.
     */
    $stmt = $pdo->query("
        SELECT max_capacity
        FROM conference_settings
        WHERE setting_id = 1
        FOR UPDATE
    ");

    $settings = $stmt->fetch();

    if (!$settings) {
        throw new RuntimeException('Conference settings were not found.');
    }

    $capacity = $settings['max_capacity'] === null
        ? null
        : (int) $settings['max_capacity'];

    // Lock the selected registration.
    $stmt = $pdo->prepare("
        SELECT registration_id, status
        FROM registrations
        WHERE registration_id = :id
        FOR UPDATE
    ");

    $stmt->execute([':id' => $id]);
    $registration = $stmt->fetch();

    if (!$registration) {
        throw new RuntimeException('Registration not found.');
    }

    // Only pending registrations can be changed.
    if ($registration['status'] !== 'pending') {
        throw new RuntimeException(
            'This registration has already been processed. Its status cannot be changed again.'
        );
    }

    // Check capacity before confirming.
    if ($action === 'confirm' && $capacity !== null) {

        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM registrations
            WHERE status IN ('pending', 'confirmed')
        ");

        $occupied = (int) $stmt->fetchColumn();

        // Pending registrations already reserve places.
        if ($occupied > $capacity) {
            throw new RuntimeException(
                'Confirmation blocked: occupied registrations exceed the current conference capacity.'
            );
        }
    }

    // Update the registration status.
    $newStatus = $action === 'confirm' ? 'confirmed' : 'rejected';

    $stmt = $pdo->prepare("
        UPDATE registrations
        SET status = :status
        WHERE registration_id = :id
          AND status = 'pending'
    ");

    $stmt->execute([
        ':status' => $newStatus,
        ':id' => $id
    ]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException(
            'The registration could not be updated.'
        );
    }

    $pdo->commit();

    $_SESSION['status_message'] = [
        'type' => 'success',
        'text' => $newStatus === 'confirmed'
            ? 'Registration confirmed successfully.'
            : 'Registration rejected successfully.'
    ];

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    $_SESSION['status_message'] = [
        'type' => 'danger',
        'text' => $e instanceof RuntimeException
            ? $e->getMessage()
            : 'An unexpected error occurred. Please try again.'
    ];
}

header('Location: registration_details.php?id=' . $id);
exit;
