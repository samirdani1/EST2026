<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    redirect('filieres.php');
}

$filiereStmt = $pdo->prepare("
    SELECT
        f.*,
        COUNT(DISTINCT s.id) AS total_semestres,
        COUNT(DISTINCT m.id) AS total_modules,
        COUNT(DISTINCT d.id) AS total_documents
    FROM filiere f
    LEFT JOIN semestre s ON s.filiere_id = f.id
    LEFT JOIN module m ON m.filiere_id = f.id
    LEFT JOIN document d ON d.module_id = m.id AND d.is_published = 1
    WHERE f.id = :id
    GROUP BY f.id
    LIMIT 1
");
$filiereStmt->execute([':id' => $id]);
$filiere = $filiereStmt->fetch();

if (!$filiere) {
    redirect('filieres.php');
}

$pageTitle = e($filiere['nom']) . ' - ' . APP_NAME;

$recentDocumentsStmt = $pdo->prepare("
    SELECT
        d.id,
        d.titre,
        d.type,
        d.created_at,
        m.nom AS module_nom
    FROM document d
    INNER JOIN module m ON m.id = d.module_id
    WHERE d.is_published = 1
      AND m.filiere_id = :filiere_id
    ORDER BY d.created_at DESC
    LIMIT 5
");
$recentDocumentsStmt->execute([':filiere_id' => $id]);
$recentDocuments = $recentDocumentsStmt->fetchAll();

$modulesStmt = $pdo->prepare("
    SELECT
        s.id AS semestre_id,
        s.nom AS semestre_nom,
        s.ordre AS semestre_ordre,
        m.id AS module_id,
        m.nom AS module_nom,
        m.description AS module_description,
        m.code AS module_code,
        e.nom AS enseignant_nom,
        COUNT(DISTINCT d.id) AS total_documents
    FROM semestre s
    LEFT JOIN module m
        ON m.semestre_id = s.id
       AND m.filiere_id = s.filiere_id
    LEFT JOIN enseignant e ON e.id = m.enseignant_id
    LEFT JOIN document d
        ON d.module_id = m.id
       AND d.is_published = 1
    WHERE s.filiere_id = :filiere_id
    GROUP BY s.id, m.id, e.nom
    ORDER BY s.ordre ASC, m.nom ASC
");
$modulesStmt->execute([':filiere_id' => $id]);
$rows = $modulesStmt->fetchAll();

$semestres = [];

foreach ($rows as $row) {
    $semestreId = (int)$row['semestre_id'];

    if (!isset($semestres[$semestreId])) {
        $semestres[$semestreId] = [
            'id' => $semestreId,
            'nom' => $row['semestre_nom'],
            'ordre' => (int)$row['semestre_ordre'],
            'modules' => [],
        ];
    }

    if (!empty($row['module_id'])) {
        $semestres[$semestreId]['modules'][] = [
            'id' => (int)$row['module_id'],
            'nom' => $row['module_nom'],
            'description' => $row['module_description'],
            'code' => $row['module_code'],
            'enseignant_nom' => $row['enseignant_nom'],
            'total_documents' => (int)$row['total_documents'],
        ];
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= url() ?>">Accueil</a>
            <span>/</span>
            <a href="<?= url('filieres.php') ?>">Filières</a>
            <span>/</span>
            <span><?= e($filiere['nom']) ?></span>
        </div>

        <h1><?= e($filiere['nom']) ?></h1>
        <p><?= e($filiere['description'] ?: 'Aucune description disponible pour cette filière.') ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="module-layout">
            <div class="module-main">
                <?php if (!empty($recentDocuments)): ?>
                    <article class="card">
                        <div class="section-head section-head-compact">
                            <div>
                                <h2>Documents récents de la filière</h2>
                                <p>Derniers documents publiés dans cette filière.</p>
                            </div>
                        </div>

                        <div class="related-modules">
                            <?php foreach ($recentDocuments as $document): ?>
                                <a href="<?= url('document.php?id=' . (int)$document['id']) ?>" class="related-module-link">
                                    <strong><?= e($document['titre']) ?></strong>
                                    <span><?= strtoupper(e($document['type'])) ?> - <?= e($document['module_nom']) ?> - <?= e(date('d/m/Y', strtotime($document['created_at']))) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endif; ?>

                <article class="card">
                    <div class="section-head section-head-compact">
                        <div>
                            <h2>Informations de la filière</h2>
                            <p>Vue d’ensemble des semestres, modules et ressources publiées.</p>
                        </div>
                    </div>

                    <div class="module-info-grid">
                        <div class="module-info-item">
                            <span>Filière</span>
                            <strong><?= e($filiere['nom']) ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Semestres</span>
                            <strong><?= (int)$filiere['total_semestres'] ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Modules</span>
                            <strong><?= (int)$filiere['total_modules'] ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Documents publiés</span>
                            <strong><?= (int)$filiere['total_documents'] ?></strong>
                        </div>
                    </div>

                    <div class="module-description">
                        <h3>Description</h3>
                        <p><?= e($filiere['description'] ?: 'Aucune description disponible pour cette filière.') ?></p>
                    </div>
                </article>

                <article class="card">
                    <div class="section-head section-head-compact">
                        <div>
                            <h2>Modules par semestre</h2>
                            <p>Organisation des modules de la filière par semestre.</p>
                        </div>
                    </div>

                    <?php if (!empty($semestres)): ?>
                        <div class="semester-groups">
                            <?php foreach ($semestres as $semestre): ?>
                                <section class="semester-group">
                                    <div class="semester-group-head">
                                        <div>
                                            <h3><?= e($semestre['nom']) ?></h3>
                                            <p>Semestre S<?= (int)$semestre['ordre'] ?></p>
                                        </div>
                                        <span class="badge"><?= count($semestre['modules']) ?> module(s)</span>
                                    </div>

                                    <?php if (!empty($semestre['modules'])): ?>
                                        <div class="grid grid-2">
                                            <?php foreach ($semestre['modules'] as $module): ?>
                                                <article class="card module-card">
                                                    <div class="module-card-top">
                                                        <span class="badge">S<?= (int)$semestre['ordre'] ?></span>
                                                        <span class="module-code"><?= e($module['code'] ?: 'Sans code') ?></span>
                                                    </div>

                                                    <h3><?= e($module['nom']) ?></h3>
                                                    <p><?= e($module['description'] ?: 'Aucune description disponible pour ce module.') ?></p>

                                                    <div class="module-meta-list">
                                                        <div><strong>Enseignant :</strong> <?= e($module['enseignant_nom'] ?: '-') ?></div>
                                                        <div><strong>Documents publiés :</strong> <?= (int)$module['total_documents'] ?></div>
                                                    </div>

                                                    <div class="document-actions">
                                                        <a href="<?= url('module.php?id=' . (int)$module['id']) ?>" class="btn btn-primary">Voir le module</a>
                                                        <a href="<?= url('documents.php?module_id=' . (int)$module['id']) ?>" class="btn btn-outline">Documents</a>
                                                    </div>
                                                </article>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="empty-state empty-state-compact">
                                            <h3>Aucun module</h3>
                                            <p>Ce semestre ne contient pas encore de module.</p>
                                        </div>
                                    <?php endif; ?>
                                </section>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>Aucun semestre trouvé</h3>
                            <p>Cette filière ne contient pas encore de semestre exploitable.</p>
                        </div>
                    <?php endif; ?>
                </article>
            </div>

            <aside class="module-sidebar">
                <article class="card">
                    <h3>Actions rapides</h3>
                    <div class="module-links">
                        <a href="<?= url('modules.php?filiere_id=' . (int)$filiere['id']) ?>">Voir tous les modules</a>
                        <a href="<?= url('documents.php?filiere_id=' . (int)$filiere['id']) ?>">Voir les documents publiés</a>
                        <a href="<?= url('filieres.php') ?>">Retour aux filières</a>
                    </div>
                </article>

                <article class="card">
                    <h3>RepÃ¨res acadÃ©miques</h3>
                    <div class="module-links">
                        <a href="<?= url('documents.php?filiere_id=' . (int)$filiere['id']) ?>">Documents de la filiÃ¨re</a>
                        <a href="<?= url('modules.php?filiere_id=' . (int)$filiere['id']) ?>">Parcourir les modules</a>
                    </div>
                </article>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
