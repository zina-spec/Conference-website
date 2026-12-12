
<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

// Helper for safely displaying database values.
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Read search and filter values.
$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';
$status = $_GET['status'] ?? '';

// Only accept valid filter values.
$allowedCategories = ['student', 'professional', 'academic'];
$allowedStatuses = ['pending', 'confirmed', 'rejected'];

if (!in_array($category, $allowedCategories, true)) {
    $category = '';
}

if (!in_array($status, $allowedStatuses, true)) {
    $status = '';
}

// Build the SQL query safely.
$sql = "
    SELECT
        registration_id,
        last_name,
        first_name,
        email,
        organization,
        category,
        status,
        created_at
    FROM registrations
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            first_name LIKE :search_first
            OR last_name LIKE :search_last
            OR email LIKE :search_email
        )
    ";

    $searchValue = '%' . $search . '%';

    $params[':search_first'] = $searchValue;
    $params[':search_last'] = $searchValue;
    $params[':search_email'] = $searchValue;
}

if ($category !== '') {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

if ($status !== '') {
    $sql .= " AND status = :status";
    $params[':status'] = $status;
}

$sql .= " ORDER BY created_at DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $registrations = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Unable to load registrations. Please try again later.');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrations | CampusLab Admin</title>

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
                <?= e($_SESSION['admin_username']) ?>
            </span>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">
                Dashboard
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

    <div class="mb-4">
        <h1 class="fw-bold">Participant Management</h1>

        <p class="text-muted">
            View and manage conference registrations.
        </p>
    </div>

    <!-- Search and filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="registrations.php">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="search" class="form-label">
                            Search participant
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="search"
                            name="search"
                            placeholder="Name or email..."
                            value="<?= e($search) ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label for="category" class="form-label">
                            Category
                        </label>

                        <select
                            class="form-select"
                            id="category"
                            name="category"
                        >
                            <option value="">All categories</option>

                            <option value="student"
                                <?= $category === 'student' ? 'selected' : '' ?>>
                                Student
                            </option>

                            <option value="professional"
                                <?= $category === 'professional' ? 'selected' : '' ?>>
                                Professional
                            </option>

                            <option value="academic"
                                <?= $category === 'academic' ? 'selected' : '' ?>>
                                Academic
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label">
                            Registration status
                        </label>

                        <select
                            class="form-select"
                            id="status"
                            name="status"
                        >
                            <option value="">All statuses</option>

                            <option value="pending"
                                <?= $status === 'pending' ? 'selected' : '' ?>>
                                Pending
                            </option>

                            <option value="confirmed"
                                <?= $status === 'confirmed' ? 'selected' : '' ?>>
                                Confirmed
                            </option>

                            <option value="rejected"
                                <?= $status === 'rejected' ? 'selected' : '' ?>>
                                Rejected
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit"
                                class="btn btn-primary w-100">
                            Apply filters
                        </button>
                    </div>

                </div>

                <div class="mt-3">
                    <a href="registrations.php"
                       class="text-decoration-none">
                        Clear filters
                    </a>
                </div>

            </form>

        </div>
    </div>

    <!-- Registration table -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">Registrations</h4>

                <span class="text-muted">
                    <?= count($registrations) ?> result(s)
                </span>
            </div>

            <?php if (count($registrations) > 0): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Reference</th>
                                <th>Participant</th>
                                <th>Email</th>
                                <th>Organization</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Registration Date</th>
                                <th>Details</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($registrations as $registration): ?>

                            <tr>

                                <td>
                                    CL-<?= str_pad(
                                        (string) $registration['registration_id'],
                                        6,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </td>

                                <td>
                                    <?= e(
                                        $registration['first_name'] . ' ' .
                                        $registration['last_name']
                                    ) ?>
                                </td>

                                <td><?= e($registration['email']) ?></td>

                                <td><?= e($registration['organization']) ?></td>

                                <td>
                                    <?= e(ucfirst($registration['category'])) ?>
                                </td>

                                <td>
                                    <?php
                                    $badgeClasses = [
                                        'pending' => 'bg-warning text-dark',
                                        'confirmed' => 'bg-success',
                                        'rejected' => 'bg-danger'
                                    ];

                                    $badgeClass = $badgeClasses[
                                        $registration['status']
                                    ] ?? 'bg-secondary';
                                    ?>

                                    <span class="badge <?= $badgeClass ?>">
                                        <?= e(ucfirst($registration['status'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e(date(
                                        'd M Y',
                                        strtotime($registration['created_at'])
                                    )) ?>
                                </td>

                                <td>
                                    <a
                                        href="registration_details.php?id=<?= (int) $registration['registration_id'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        View
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center py-5">
                    <h5>No registrations found</h5>

                    <p class="text-muted mb-0">
                        Try changing your search or filters.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
