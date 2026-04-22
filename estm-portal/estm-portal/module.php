<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    redirect('modules.php');
}

$moduleStmt = $pdo->prepare("
    SELECT
        m.*,
        f.nom AS filiere_nom,
        f.id AS filiere_id,
        s.nom AS semestre_nom,
        s.ordre AS semestre_ordre,
        e.nom AS enseignant_nom,
        e.email AS enseignant_email,
        e.telephone AS enseignant_telephone,
        e.departement AS enseignant_departement
    FROM module m
    INNER JOIN filiere f ON f.id = m.filiere_id
    INNER JOIN semestre s ON s.id = m.semestre_id
    LEFT JOIN enseignant e ON e.id = m.enseignant_id
    WHERE m.id = :id
    LIMIT 1
");
$moduleStmt->execute([':id' => $id]);
$module = $moduleStmt->fetch();

if (!$module) {
    redirect('modules.php');
}

$pageTitle = e($module['nom']) . ' - ' . APP_NAME;

$documentsStmt = $pdo->prepare("
    SELECT *
    FROM document
    WHERE module_id = :module_id AND is_published = 1
    ORDER BY
        CASE
            WHEN type = 'cours' THEN 1
            WHEN type = 'td' THEN 2
            WHEN type = 'tp' THEN 3
            ELSE 4
        END,
        created_at DESC
");
$documentsStmt->execute([':module_id' => $id]);
$documents = $documentsStmt->fetchAll();

$relatedStmt = $pdo->prepare("
    SELECT id, nom, code
    FROM module
    WHERE filiere_id = :filiere_id AND semestre_id = :semestre_id AND id != :id
    ORDER BY nom ASC
    LIMIT 6
");
$relatedStmt->execute([
    ':filiere_id' => $module['filiere_id'],
    ':semestre_id' => $module['semestre_id'],
    ':id' => $id,
]);
$relatedModules = $relatedStmt->fetchAll();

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
            <a href="<?= url('filiere.php?id=' . (int)$module['filiere_id']) ?>"><?= e($module['filiere_nom']) ?></a>
            <span>/</span>
            <span><?= e($module['nom']) ?></span>
        </div>

        <h1><?= e($module['nom']) ?></h1>
        <p>
            Module de la filière <strong><?= e($module['filiere_nom']) ?></strong>,
            <?= e($module['semestre_nom']) ?> (S<?= (int)$module['semestre_ordre'] ?>).
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="module-layout">
            <div class="module-main">
                <article class="card">
                    <div class="section-head section-head-compact">
                        <div>
                            <h2>Informations du module</h2>
                            <p>Détails académiques et ressources associées.</p>
                        </div>
                    </div>

                    <div class="module-info-grid">
                        <div class="module-info-item">
                            <span>Nom</span>
                            <strong><?= e($module['nom']) ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Code</span>
                            <strong><?= e($module['code'] ?: '-') ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Filière</span>
                            <strong><?= e($module['filiere_nom']) ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Semestre</span>
                            <strong><?= e($module['semestre_nom']) ?> (S<?= (int)$module['semestre_ordre'] ?>)</strong>
                        </div>
                    </div>

                    <div class="module-description">
                        <h3>Description</h3>
                        <p><?= e($module['description'] ?: 'Aucune description disponible pour ce module.') ?></p>
                    </div>
                </article>

                <article class="card">
                    <div class="section-head section-head-compact">
                        <div>
                            <h2>Documents du module</h2>
                            <p><?= count($documents) ?> ressource(s) publiée(s)</p>
                        </div>
                    </div>

                    <?php if (!empty($documents)): ?>
                        <div class="documents-grid documents-grid-module">
                            <?php foreach ($documents as $document): ?>
                                <article class="document-card">
                                    <div class="document-card-top">
                                        <span class="badge badge-type"><?= strtoupper(e($document['type'])) ?></span>
                                        <span class="document-ext"><?= strtoupper(e($document['extension'] ?: 'FILE')) ?></span>
                                    </div>

                                    <h3><?= e($document['titre']) ?></h3>

                                    <p class="document-desc">
                                        <?= e($document['description'] ?: 'Aucune description disponible pour ce document.') ?>
                                    </p>

                                    <div class="document-meta">
                                        <div><strong>Année :</strong> <?= e($document['annee_universitaire'] ?: '-') ?></div>
                                        <div><strong>Ajouté le :</strong> <?= e(date('d/m/Y', strtotime($document['created_at']))) ?></div>
                                        <div><strong>Téléchargements :</strong> <?= (int)$document['telechargements'] ?></div>
                                    </div>

                                    <div class="document-actions">
                                        <a href="<?= url($document['fichier_chemin']) ?>" target="_blank" class="btn btn-outline">Ouvrir</a>
                                        <a href="<?= url('download.php?id=' . (int)$document['id']) ?>" class="btn btn-primary">Télécharger</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>Aucun document disponible</h3>
                            <p>Ce module ne contient pas encore de ressources publiées.</p>
                        </div>
                    <?php endif; ?>
                </article>
            </div>

            <aside class="module-sidebar">
                <article class="card">
                    <h3>Enseignant</h3>

                    <?php if (!empty($module['enseignant_nom'])): ?>
                        <div class="teacher-card">
                            <strong><?= e($module['enseignant_nom']) ?></strong>
                            <span><?= e($module['enseignant_departement'] ?: 'Département non précisé') ?></span>

                            <?php if (!empty($module['enseignant_email'])): ?>
                                <a href="mailto:<?= e($module['enseignant_email']) ?>"><?= e($module['enseignant_email']) ?></a>
                            <?php endif; ?>

                            <?php if (!empty($module['enseignant_telephone'])): ?>
                                <a href="tel:<?= e($module['enseignant_telephone']) ?>"><?= e($module['enseignant_telephone']) ?></a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Aucun enseignant n’est associé à ce module.</p>
                    <?php endif; ?>
                </article>

                <article class="card">
                    <h3>Navigation rapide</h3>
                    <div class="module-links">
                        <a href="<?= url('documents.php?module_id=' . (int)$module['id']) ?>">Voir uniquement ses documents</a>
                        <a href="<?= url('filiere.php?id=' . (int)$module['filiere_id']) ?>">Voir la filière</a>
                        <a href="<?= url('modules.php?filiere_id=' . (int)$module['filiere_id']) ?>">Modules de la filière</a>
                        <a href="<?= url('modules.php') ?>">Tous les modules</a>
                    </div>
                </article>

                <article class="card">
                    <h3>Modules liés</h3>

                    <?php if (!empty($relatedModules)): ?>
                        <div class="related-modules">
                            <?php foreach ($relatedModules as $related): ?>
                                <a href="<?= url('module.php?id=' . (int)$related['id']) ?>" class="related-module-link">
                                    <strong><?= e($related['nom']) ?></strong>
                                    <span><?= e($related['code'] ?: 'Sans code') ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Aucun autre module lié dans ce semestre.</p>
                    <?php endif; ?>
                </article>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
