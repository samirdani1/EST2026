<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

if (!is_post()) {
    http_response_code(403);
    exit('Requête invalide (CSRF).');
}

verify_csrf_or_die();
$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM enseignant WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

redirect('admin/enseignants/index.php?success=deleted');