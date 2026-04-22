<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Modules - ' . APP_NAME;

$filiereId = (int)($_GET['filiere_id'] ?? 0);
$search = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$activeFiliere = null;

$baseSql = "
    FROM module m
    INNER JOIN filiere f ON f.id = m.filiere_id
    INNER JOIN semestre s ON s.id = m.semestre_id
    LEFT JOIN enseignant e ON e.id = m.enseignant_id
    LEFT JOIN document d ON d.module_id = m.id AND d.is_published = 1
    WHERE 1=1
";

$params = [];

if ($filiereId > 0) {
    $baseSql .= " AND f.id = :filiere_id";
    $params[':filiere_id'] = $filiereId;
}

if ($search !== '') {
    $baseSql .= " AND (
        m.nom LIKE :search
        OR m.code LIKE :search
        OR f.nom LIKE :search
        OR s.nom LIKE :search
        OR e.nom LIKE :search
    )";
    $params[':search'] = '%' . $search . '%';
}

$countSql = "
    SELECT COUNT(*) AS total
    FROM (
        SELECT m.id
        $baseSql
        GROUP BY m.id
    ) AS modules_count
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalResults = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalResults / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = "
    SELECT
        m.*,
        f.nom AS filiere_nom,
        s.nom AS semestre_nom,
        s.ordre AS semestre_ordre,
        e.nom AS enseignant_nom,
        COUNT(DISTINCT d.id) AS total_documents
    $baseSql
    GROUP BY m.id
    ORDER BY f.nom ASC, s.ordre ASC, m.nom ASC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$modules = $stmt->fetchAll();

$filieres = $pdo->query("SELECT id, nom FROM filiere ORDER BY nom ASC")->fetchAll();
$paginationPages = pagination_pages($page, $totalPages);

if ($filiereId > 0) {
    $activeFiliereStmt = $pdo->prepare("SELECT id, nom FROM filiere WHERE id = :id LIMIT 1");
    $activeFiliereStmt->execute([':id' => $filiereId]);
    $activeFiliere = $activeFiliereStmt->fetch() ?: null;
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="page-hero">
    <div class="container">
        <?php if ($activeFiliere): ?>
            <div class="breadcrumb">
                <a href="<?= url() ?>">Accueil</a>
                <span>/</span>
                <a href="<?= url('filieres.php') ?>">FiliÃ¨res</a>
                <span>/</span>
                <a href="<?= url('filiere.php?id=' . (int)$activeFiliere['id']) ?>"><?= e($activeFiliere['nom']) ?></a>
                <span>/</span>
                <span>Modules</span>
            </div>
        <?php endif; ?>

        <h1>Modules</h1>
        <?php if ($activeFiliere): ?>
            <p class="hero-context">Explorez les modules de la filiÃ¨re <strong><?= e($activeFiliere['nom']) ?></strong>.</p>
        <?php endif; ?>
        <p>Explorez les modules par filière, semestre et ressources disponibles.</p>
    </div>
</section>

<?php if ($activeFiliere): ?>
<section class="section section-pt-0">
    <div class="container">
        <div class="context-links">
            <a href="<?= url('filiere.php?id=' . (int)$activeFiliere['id']) ?>" class="context-link">Voir la fiche de la filiÃ¨re</a>
            <a href="<?= url('documents.php?filiere_id=' . (int)$activeFiliere['id']) ?>" class="context-link">Voir ses documents publiÃ©s</a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <form method="get" class="filter-bar filter-bar-modules">
            <div class="form-group">
                <label for="q">Recherche</label>
                <input type="text" id="q" name="q" value="<?= e($search) ?>" placeholder="Nom, code, enseignant...">
            </div>

            <div class="form-group">
                <label for="filiere_id">Filière</label>
                <select id="filiere_id" name="filiere_id">
                    <option value="0">Toutes</option>
                    <?php foreach ($filieres as $filiere): ?>
                        <option value="<?= (int)$filiere['id'] ?>" <?= $filiereId === (int)$filiere['id'] ? 'selected' : '' ?>>
                            <?= e($filiere['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="<?= url('modules.php') ?>" class="btn btn-outline">Réinitialiser</a>
            </div>
        </form>
    </div>
</section>

<section class="section section-pt-0">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Liste des modules</h2>
                <p class="results-total"><?= $totalResults ?> module(s) trouvés</p>
                <p><?= count($modules) ?> module(s) trouvé(s)</p>
            </div>
        </div>

        <?php if (!empty($modules)): ?>
            <div class="grid grid-3">
                <?php foreach ($modules as $module): ?>
                    <article class="card module-card">
                        <div class="module-card-top">
                            <span class="badge"><?= e($module['filiere_nom']) ?></span>
                            <span class="module-code"><?= e($module['code'] ?: 'Sans code') ?></span>
                        </div>

                        <h3><?= e($module['nom']) ?></h3>
                        <p><?= e($module['description'] ?: 'Aucune description disponible pour ce module.') ?></p>

                        <div class="module-meta-list">
                            <div><strong>Semestre :</strong> <?= e($module['semestre_nom']) ?> (S<?= (int)$module['semestre_ordre'] ?>)</div>
                            <div><strong>Enseignant :</strong> <?= e($module['enseignant_nom'] ?: '-') ?></div>
                            <div><strong>Documents :</strong> <?= (int)$module['total_documents'] ?></div>
                        </div>

                        <div class="document-actions">
                            <a href="<?= url('module.php?id=' . (int)$module['id']) ?>" class="btn btn-primary">Voir le module</a>
                            <a href="<?= url('documents.php?module_id=' . (int)$module['id']) ?>" class="btn btn-outline">Documents</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Pagination des modules">
                    <a href="<?= e(query_url(['page' => max(1, $page - 1)])) ?>" class="pagination-link <?= $page <= 1 ? 'is-disabled' : '' ?>" <?= $page <= 1 ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Précédent</a>
                    <?php foreach ($paginationPages as $pageNumber): ?>
                        <a href="<?= e(query_url(['page' => $pageNumber])) ?>" class="pagination-link <?= $pageNumber === $page ? 'is-active' : '' ?>"><?= $pageNumber ?></a>
                    <?php endforeach; ?>
                    <a href="<?= e(query_url(['page' => min($totalPages, $page + 1)])) ?>" class="pagination-link <?= $page >= $totalPages ? 'is-disabled' : '' ?>" <?= $page >= $totalPages ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Suivant</a>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <h3>Aucun module trouvé</h3>
                <p>Aucun module ne correspond à votre recherche.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
