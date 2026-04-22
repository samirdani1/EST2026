<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

header('Content-Type: application/json; charset=UTF-8');

$q = trim((string)($_GET['q'] ?? ''));

if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode([
        'filieres' => [],
        'modules' => [],
        'documents' => [],
    ]);
    exit;
}

$like = '%' . $q . '%';

$filiereStmt = $pdo->prepare("
    SELECT id, nom, description
    FROM filiere
    WHERE nom LIKE :q OR description LIKE :q
    ORDER BY nom ASC
    LIMIT 6
");
$filiereStmt->execute([':q' => $like]);
$filieres = $filiereStmt->fetchAll();

$moduleStmt = $pdo->prepare("
    SELECT
        m.id,
        m.nom,
        m.code,
        f.nom AS filiere_nom,
        s.ordre AS semestre_ordre
    FROM module m
    INNER JOIN filiere f ON f.id = m.filiere_id
    INNER JOIN semestre s ON s.id = m.semestre_id
    WHERE m.nom LIKE :q OR m.code LIKE :q OR f.nom LIKE :q
    ORDER BY m.nom ASC
    LIMIT 8
");
$moduleStmt->execute([':q' => $like]);
$modules = $moduleStmt->fetchAll();

$documentStmt = $pdo->prepare("
    SELECT
        d.id,
        d.titre,
        d.type,
        m.nom AS module_nom,
        f.nom AS filiere_nom
    FROM document d
    INNER JOIN module m ON m.id = d.module_id
    INNER JOIN filiere f ON f.id = m.filiere_id
    WHERE d.is_published = 1
      AND (
        d.titre LIKE :q
        OR d.description LIKE :q
        OR m.nom LIKE :q
        OR f.nom LIKE :q
      )
    ORDER BY d.created_at DESC
    LIMIT 10
");
$documentStmt->execute([':q' => $like]);
$documents = $documentStmt->fetchAll();

echo json_encode([
    'filieres' => $filieres,
    'modules' => $modules,
    'documents' => $documents,
], JSON_UNESCAPED_UNICODE);