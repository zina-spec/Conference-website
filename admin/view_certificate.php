
<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid registration reference.');
}

$stmt = $pdo->prepare("
    SELECT certificate_path, category
    FROM registrations
    WHERE registration_id = :id
    LIMIT 1
");

$stmt->execute([':id' => $id]);
$registration = $stmt->fetch();

if (
    !$registration ||
    $registration['category'] !== 'student' ||
    empty($registration['certificate_path'])
) {
    http_response_code(404);
    exit('Certificate not found.');
}

// Only use the stored filename, never a supplied URL or path.
$filename = basename($registration['certificate_path']);

$uploadDirectory = realpath(__DIR__ . '/../uploads/certificates');

if ($uploadDirectory === false) {
    http_response_code(404);
    exit('Certificate storage is unavailable.');
}

$filePath = realpath($uploadDirectory . DIRECTORY_SEPARATOR . $filename);

// Ensure the resolved file is inside the certificate directory.
if (
    $filePath === false ||
    !is_file($filePath) ||
    dirname($filePath) !== $uploadDirectory
) {
    http_response_code(404);
    exit('Certificate file not found.');
}

// Allow only the document types accepted by the registration form.
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($filePath);

$allowedTypes = [
    'application/pdf',
    'image/jpeg',
    'image/png'
];

if (!in_array($mimeType, $allowedTypes, true)) {
    http_response_code(403);
    exit('This file type cannot be displayed.');
}

header('Content-Type: ' . $mimeType);
header('Content-Disposition: inline; filename="certificate"');
header('Content-Length: ' . filesize($filePath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

readfile($filePath);
exit;
