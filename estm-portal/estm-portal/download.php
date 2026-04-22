<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    exit('Document introuvable.');
}

$stmt = $pdo->prepare("
    SELECT *
    FROM document
    WHERE id = :id AND is_published = 1
    LIMIT 1
");
$stmt->execute([':id' => $id]);
$document = $stmt->fetch();

if (!$document) {
    exit('Document introuvable.');
}

$relativePath = str_replace(['../', '..\\'], '', (string)$document['fichier_chemin']);
$filePath = __DIR__ . '/' . ltrim($relativePath, '/');

if (!is_file($filePath)) {
    exit('Fichier introuvable sur le serveur.');
}

$update = $pdo->prepare("UPDATE document SET telechargements = telechargements + 1 WHERE id = :id");
$update->execute([':id' => $id]);

$downloadName = basename((string)$document['fichier_nom_original']);

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . rawurlencode($downloadName) . '"');
header('Content-Length: ' . (string)filesize($filePath));
header('Cache-Control: private');
header('Pragma: public');

readfile($filePath);
exit;