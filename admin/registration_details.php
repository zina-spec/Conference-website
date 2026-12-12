
<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Validate registration ID.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid registration reference.');
}

try {
    // Get participant information.
    $stmt = $pdo->prepare("
        SELECT *
        FROM registrations
        WHERE registration_id = :id
        LIMIT 1
    ");

    $stmt->execute([':id' => $id]);
    $registration = $stmt->fetch();

    if (!$registration) {
        http_response_code(404);
        exit('Registration not found.');
    }

    // Get selected sessions.
    $stmt = $pdo->prepare("
        SELECT s.title
        FROM registration_sessions rs
        INNER JOIN sessions s
            ON rs.session_id = s.session_id
        WHERE rs.registration_id = :id
        ORDER BY s.session_id
    ");

    $stmt->execute([':id' => $id]);
    $sessions = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Unable to load participant details.');
}

$reference = 'CL-' . str_pad(
    (string) $registration['registration_id'],
    6,
    '0',
    STR_PAD_LEFT
);

$badgeClasses = [
    'pending' => 'bg-warning text-dark',
    'confirmed' => 'bg-success',
    'rejected' => 'bg-danger'
];

$badgeClass = $badgeClasses[$registration['status']] ?? 'bg-secondary';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Participant Details | CampusLab Admin</title>

    <link rel="stylesheet"
          href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            CampusLab Admin
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="text-white">
                <?= e($_SESSION['admin_username']) ?>
            </span>
            <a href="registrations.php" class="btn btn-outline-light btn-sm">
                Registrations
            </a>

            

            <form action="logout.php" method="POST">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <button type="submit"
                        class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="fw-bold">Participant Details</h1>
            <p class="text-muted mb-0">
                Registration reference: <?= e($reference) ?>
            </p>
        </div>

        <a href="registrations.php" class="btn btn-outline-secondary">
            Back to registrations
        </a>

    </div>

    <!-- Personal information -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">Personal Information</h4>

            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted">First Name</small>
                    <p class="fw-semibold">
                        <?= e($registration['first_name']) ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Last Name</small>
                    <p class="fw-semibold">
                        <?= e($registration['last_name']) ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Email</small>
                    <p class="fw-semibold">
                        <?= e($registration['email']) ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Phone</small>
                    <p class="fw-semibold">
                        <?= e($registration['phone']) ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Organization</small>
                    <p class="fw-semibold">
                        <?= e($registration['organization']) ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Category</small>
                    <p class="fw-semibold">
                        <?= e(ucfirst($registration['category'])) ?>
                    </p>
                </div>

            </div>

        </div>
    </div>

    <!-- Registration information -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">Registration Information</h4>

            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted">Registration Reference</small>
                    <p class="fw-semibold"><?= e($reference) ?></p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Registration Date</small>
                    <p class="fw-semibold">
                        <?= e(date(
                            'd M Y, H:i',
                            strtotime($registration['created_at'])
                        )) ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Status</small>
                    <p>
                        <span class="badge <?= $badgeClass ?>">
                            <?= e(ucfirst($registration['status'])) ?>
                        </span>
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Terms Accepted</small>
                    <p class="fw-semibold">
                        <?= e($registration['terms_accepted_at']) ?>
                    </p>
                </div>

            </div>

        </div>
    </div>

    
<!-- Registration status messages -->
<?php if (!empty($_SESSION['status_message'])): ?>

    <?php
    $statusMessage = $_SESSION['status_message'];
    unset($_SESSION['status_message']);
    ?>

    <div class="alert alert-<?= e($statusMessage['type']) ?> alert-dismissible fade show"
         role="alert">

        <?= e($statusMessage['text']) ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>
    </div>

<?php endif; ?>


<!-- Registration decision -->
<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-3">Registration Decision</h4>

        <?php if ($registration['status'] === 'pending'): ?>

            <p class="text-muted">
                This registration is waiting for administrator review.
            </p>

            <div class="d-flex gap-2 flex-wrap">

                <form action="update_status.php" method="POST">

                    <input type="hidden"
                           name="registration_id"
                           value="<?= (int) $registration['registration_id'] ?>">

                    <input type="hidden"
                           name="action"
                           value="confirm">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e($_SESSION['csrf_token']) ?>">

                    <button type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Are you sure you want to confirm this registration?')">

                        Confirm Registration
                    </button>

                </form>


                <form action="update_status.php" method="POST">

                    <input type="hidden"
                           name="registration_id"
                           value="<?= (int) $registration['registration_id'] ?>">

                    <input type="hidden"
                           name="action"
                           value="reject">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e($_SESSION['csrf_token']) ?>">

                    <button type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to reject this registration?')">

                        Reject Registration
                    </button>

                </form>

            </div>

        <?php else: ?>

            <p class="mb-0">
                This registration has already been processed.
                Its current status is:

                <strong>
                    <?= e(ucfirst($registration['status'])) ?>
                </strong>
            </p>

            <small class="text-muted">
                No further status changes are allowed.
            </small>

        <?php endif; ?>

    </div>
</div>


    <!-- Selected sessions -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">Selected Conference Sessions</h4>

            <?php if (count($sessions) > 0): ?>

                <ul class="list-group list-group-flush">

                    <?php foreach ($sessions as $session): ?>

                        <li class="list-group-item px-0">
                            <?= e($session['title']) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php else: ?>

                <p class="text-muted mb-0">
                    No sessions were selected.
                </p>

            <?php endif; ?>

        </div>
    </div>

    <!-- Student certificate -->
    <?php if ($registration['category'] === 'student'): ?>

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <h4 class="fw-bold mb-3">Enrollment Certificate</h4>

                <?php if (!empty($registration['certificate_path'])): ?>

                    <p class="text-muted">
                        An enrollment certificate was uploaded.
                    </p>

                    <a
                        href="view_certificate.php?id=<?= (int) $registration['registration_id'] ?>"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-outline-primary"
                    >
                        View Certificate
                    </a>

                <?php else: ?>

                    <p class="text-danger mb-0">
                        No certificate is available.
                    </p>

                <?php endif; ?>

            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
