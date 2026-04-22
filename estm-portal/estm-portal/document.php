<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    redirect('documents.php');
}

$stmt = $pdo->prepare("
    SELECT
        d.*,
        m.nom AS module_nom,
        m.code AS module_code,
        m.id AS module_id,
        f.nom AS filiere_nom,
        f.id AS filiere_id,
        s.nom AS semestre_nom,
        s.ordre AS semestre_ordre
    FROM document d
    INNER JOIN module m ON d.module_id = m.id
    INNER JOIN filiere f ON m.filiere_id = f.id
    INNER JOIN semestre s ON m.semestre_id = s.id
    WHERE d.id = :id AND d.is_published = 1
    LIMIT 1
");
$stmt->execute([':id' => $id]);
$document = $stmt->fetch();

if (!$document) {
    redirect('documents.php');
}

$pageTitle = $document['titre'] . ' - ' . APP_NAME;

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= url() ?>">Accueil</a>
            <span>/</span>
            <a href="<?= url('filieres.php') ?>">Filieres</a>
            <span>/</span>
            <a href="<?= url('filiere.php?id=' . (int)$document['filiere_id']) ?>"><?= e($document['filiere_nom']) ?></a>
            <span>/</span>
            <a href="<?= url('module.php?id=' . (int)$document['module_id']) ?>"><?= e($document['module_nom']) ?></a>
            <span>/</span>
            <span><?= e($document['titre']) ?></span>
        </div>

        <h1><?= e($document['titre']) ?></h1>
        <p>Consultez les détails du document et téléchargez-le.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="module-layout">
            <div class="module-main">
                <article class="card">
                    <div class="section-head section-head-compact">
                        <div>
                            <h2>Détails du document</h2>
                            <p>Informations académiques liées à cette ressource.</p>
                        </div>
                    </div>

                    <div class="module-info-grid">
                        <div class="module-info-item">
                            <span>Titre</span>
                            <strong><?= e($document['titre']) ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Type</span>
                            <strong><?= strtoupper(e($document['type'])) ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Filière</span>
                            <strong><?= e($document['filiere_nom']) ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Semestre</span>
                            <strong><?= e($document['semestre_nom']) ?> (S<?= (int)$document['semestre_ordre'] ?>)</strong>
                        </div>

                        <div class="module-info-item">
                            <span>Module</span>
                            <strong><?= e($document['module_nom']) ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Code module</span>
                            <strong><?= e($document['module_code'] ?: '-') ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Année universitaire</span>
                            <strong><?= e($document['annee_universitaire'] ?: '-') ?></strong>
                        </div>

                        <div class="module-info-item">
                            <span>Téléchargements</span>
                            <strong><?= (int)$document['telechargements'] ?></strong>
                        </div>
                    </div>

                    <div class="module-description">
                        <h3>Description</h3>
                        <p><?= e($document['description'] ?: 'Aucune description disponible.') ?></p>
                    </div>

                    <div class="document-actions" style="margin-top:18px;">
                        <a href="<?= url($document['fichier_chemin']) ?>" target="_blank" class="btn btn-outline">Ouvrir</a>
                        <a href="<?= url('download.php?id=' . (int)$document['id']) ?>" class="btn btn-primary">Télécharger</a>
                    </div>
                </article>
            </div>

            <aside class="module-sidebar">
                <article class="card">
                    <h3>Navigation rapide</h3>
                    <div class="module-links">
                        <a href="<?= url('module.php?id=' . (int)$document['module_id']) ?>">Voir le module</a>
                        <a href="<?= url('documents.php?filiere_id=' . (int)$document['filiere_id']) ?>">Voir la filière</a>
                        <a href="<?= url('documents.php?type=' . e($document['type'])) ?>">Voir ce type de document</a>
                    </div>
                </article>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
