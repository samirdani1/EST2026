<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Recherche - ' . APP_NAME;

$q = trim((string)($_GET['q'] ?? ''));
$modules = [];
$documents = [];

if ($q !== '') {
    $stmtModules = $pdo->prepare("
        SELECT
            m.id,
            m.nom,
            m.code,
            f.nom AS filiere_nom,
            s.ordre AS semestre_ordre
        FROM module m
        INNER JOIN filiere f ON m.filiere_id = f.id
        INNER JOIN semestre s ON m.semestre_id = s.id
        WHERE m.nom LIKE :q OR m.code LIKE :q OR f.nom LIKE :q
        ORDER BY m.nom ASC
        LIMIT 12
    ");
    $stmtModules->execute([':q' => '%' . $q . '%']);
    $modules = $stmtModules->fetchAll();

    $stmtDocuments = $pdo->prepare("
        SELECT
            d.id,
            d.titre,
            d.type,
            d.annee_universitaire,
            m.nom AS module_nom,
            f.nom AS filiere_nom
        FROM document d
        INNER JOIN module m ON d.module_id = m.id
        INNER JOIN filiere f ON m.filiere_id = f.id
        WHERE d.is_published = 1
          AND (
                d.titre LIKE :q
                OR d.description LIKE :q
                OR m.nom LIKE :q
                OR f.nom LIKE :q
          )
        ORDER BY d.created_at DESC
        LIMIT 20
    ");
    $stmtDocuments->execute([':q' => '%' . $q . '%']);
    $documents = $stmtDocuments->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Recherche</h1>
        <p>Recherchez des modules, cours, TD et TP.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="get" class="filter-bar" style="grid-template-columns: 1fr auto;">
            <div class="form-group">
                <label for="q">Mot-clé</label>
                <input type="text" id="q" name="q" value="<?= e($q) ?>" placeholder="Ex: algorithmique, IDIA, TD base de données">
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>
    </div>
</section>

<?php if ($q !== ''): ?>
<section class="section section-pt-0">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Résultats pour : "<?= e($q) ?>"</h2>
                <p><?= count($modules) ?> module(s) et <?= count($documents) ?> document(s)</p>
            </div>
        </div>

        <div class="module-layout">
            <div class="module-main">
                <article class="card">
                    <h3>Modules</h3>
                    <?php if (!empty($modules)): ?>
                        <div class="related-modules" style="margin-top:14px;">
                            <?php foreach ($modules as $module): ?>
                                <a href="<?= url('module.php?id=' . (int)$module['id']) ?>" class="related-module-link">
                                    <strong><?= e($module['nom']) ?></strong>
                                    <span><?= e($module['filiere_nom']) ?> - S<?= (int)$module['semestre_ordre'] ?> - <?= e($module['code'] ?: 'Sans code') ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Aucun module trouvé.</p>
                    <?php endif; ?>
                </article>

                <article class="card">
                    <h3>Documents</h3>
                    <?php if (!empty($documents)): ?>
                        <div class="related-modules" style="margin-top:14px;">
                            <?php foreach ($documents as $doc): ?>
                                <a href="<?= url('document.php?id=' . (int)$doc['id']) ?>" class="related-module-link">
                                    <strong><?= e($doc['titre']) ?></strong>
                                    <span><?= strtoupper(e($doc['type'])) ?> - <?= e($doc['module_nom']) ?> - <?= e($doc['filiere_nom']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Aucun document trouvé.</p>
                    <?php endif; ?>
                </article>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>