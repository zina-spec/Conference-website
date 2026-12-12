
<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

try {
    // Get registration statistics.
    $stmt = $pdo->query("
        SELECT
            COUNT(*) AS total,
            SUM(status = 'confirmed') AS confirmed,
            SUM(status = 'pending') AS pending,
            SUM(status = 'rejected') AS rejected
        FROM registrations
    ");

    $stats = $stmt->fetch();

    $total = (int) $stats['total'];
    $confirmed = (int) $stats['confirmed'];
    $pending = (int) $stats['pending'];
    $rejected = (int) $stats['rejected'];

    // Get conference capacity.
    $stmt = $pdo->query("
        SELECT max_capacity
        FROM conference_settings
        WHERE setting_id = 1
    ");

    $capacity = $stmt->fetchColumn();

    // NULL means unlimited capacity.
    $capacity = ($capacity === false || $capacity === null)
        ? null
        : (int) $capacity;

    // Pending and confirmed registrations occupy places.
    $occupied = $pending + $confirmed;

    $remaining = $capacity === null
        ? null
        : max(0, $capacity - $occupied);

    $capacityPercentage = ($capacity !== null && $capacity > 0)
        ? min(100, round(($occupied / $capacity) * 100))
        : 0;

} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Unable to load dashboard statistics. Please try again later.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | CampusLab</title>

    <link rel="stylesheet"
          href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body class="bg-light">

<!-- Navigation -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            CampusLab Admin
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="text-white">
                Welcome,
                <?= htmlspecialchars(
                    $_SESSION['admin_username'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </span>

            <form action="logout.php" method="POST">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['csrf_token'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <button type="submit"
                        class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<!-- Dashboard content -->
<div class="container py-5">

    <div class="mb-4">
        <h1 class="fw-bold">Dashboard</h1>
        <p class="text-muted">
            Overview of CampusLab conference registrations.
        </p>
    </div>

    <!-- Statistics cards -->
    <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Registrations</p>
                    <h2 class="fw-bold"><?= $total ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Confirmed</p>
                    <h2 class="fw-bold text-success"><?= $confirmed ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Pending</p>
                    <h2 class="fw-bold text-warning"><?= $pending ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Rejected</p>
                    <h2 class="fw-bold text-danger"><?= $rejected ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Conference capacity -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">Conference Capacity</h4>

            <?php if ($capacity !== null): ?>

                <div class="d-flex justify-content-between mb-2">
                    <span>
                        Occupied places:
                        <strong><?= $occupied ?> / <?= $capacity ?></strong>
                    </span>

                    <strong><?= $capacityPercentage ?>%</strong>
                </div>

                <div class="progress mb-3" style="height: 12px;">
                    <div
                        class="progress-bar bg-primary"
                        role="progressbar"
                        style="width: <?= $capacityPercentage ?>%;"
                        aria-valuenow="<?= $capacityPercentage ?>"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>

                <p class="mb-0 text-muted">
                    Remaining places:
                    <strong><?= $remaining ?></strong>
                </p>

            <?php else: ?>

                <p class="mb-0 text-muted">
                    Conference capacity is currently unlimited.
                </p>

            <?php endif; ?>

            <small class="text-muted d-block mt-2">
                Pending and confirmed registrations occupy places.
                Rejected registrations are excluded.
            </small>

        </div>
    </div>

    <!-- Future management section -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="fw-bold">Participant Management</h4>

            <p class="text-muted">
                View, search, filter, and manage conference participants.
            </p>

            <a href="registrations.php" class="btn btn-primary">
                Manage Registrations
            </a>

        </div>
    </div>

</div>

</body>
</html>
