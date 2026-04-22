<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Documents - ' . APP_NAME;

$type = trim((string)($_GET['type'] ?? ''));
$filiereId = (int)($_GET['filiere_id'] ?? 0);
$moduleId = (int)($_GET['module_id'] ?? 0);
$search = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;

$allowedTypes = ['cours', 'td', 'tp'];

$baseSql = "
    FROM document d
    INNER JOIN module m ON d.module_id = m.id
    INNER JOIN filiere f ON m.filiere_id = f.id
    INNER JOIN semestre s ON m.semestre_id = s.id
    WHERE d.is_published = 1
";

$params = [];

if ($type !== '' && in_array($type, $allowedTypes, true)) {
    $baseSql .= " AND d.type = :type";
    $params[':type'] = $type;
}

if ($filiereId > 0) {
    $baseSql .= " AND f.id = :filiere_id";
    $params[':filiere_id'] = $filiereId;
}

if ($moduleId > 0) {
    $baseSql .= " AND m.id = :module_id";
    $params[':module_id'] = $moduleId;
}

if ($search !== '') {
    $baseSql .= " AND (
        d.titre LIKE :search
        OR d.description LIKE :search
        OR m.nom LIKE :search
        OR f.nom LIKE :search
        OR s.nom LIKE :search
    )";
    $params[':search'] = '%' . $search . '%';
}

$countSql = "SELECT COUNT(*) $baseSql";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalResults = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalResults / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = "
    SELECT
        d.*,
        m.nom AS module_nom,
        m.code AS module_code,
        f.nom AS filiere_nom,
        s.nom AS semestre_nom,
        s.ordre AS semestre_ordre
    $baseSql
    ORDER BY d.created_at DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$documents = $stmt->fetchAll();

$filieresStmt = $pdo->query("SELECT id, nom FROM filiere ORDER BY nom ASC");
$filieres = $filieresStmt->fetchAll();

$modulesStmt = $pdo->query("
    SELECT
        m.id,
        m.nom,
        f.nom AS filiere_nom,
        s.ordre AS semestre_ordre
    FROM module m
    INNER JOIN filiere f ON m.filiere_id = f.id
    INNER JOIN semestre s ON m.semestre_id = s.id
    ORDER BY f.nom ASC, s.ordre ASC, m.nom ASC
");
$modules = $modulesStmt->fetchAll();
$paginationPages = pagination_pages($page, $totalPages);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Documents académiques</h1>
        <p>Retrouvez les cours, TD et TP des différentes filières de l’EST Meknès.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="get" class="filter-bar filter-bar-docs">
            <div class="form-group">
                <label for="q">Recherche</label>
                <input type="text" id="q" name="q" value="<?= e($search) ?>" placeholder="Titre, module, filière...">
            </div>

            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">Tous</option>
                    <option value="cours" <?= $type === 'cours' ? 'selected' : '' ?>>Cours</option>
                    <option value="td" <?= $type === 'td' ? 'selected' : '' ?>>TD</option>
                    <option value="tp" <?= $type === 'tp' ? 'selected' : '' ?>>TP</option>
                </select>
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

            <div class="form-group">
                <label for="module_id">Module</label>
                <select id="module_id" name="module_id">
                    <option value="0">Tous</option>
                    <?php foreach ($modules as $module): ?>
                        <option value="<?= (int)$module['id'] ?>" <?= $moduleId === (int)$module['id'] ? 'selected' : '' ?>>
                            <?= e($module['filiere_nom']) ?> - S<?= (int)$module['semestre_ordre'] ?> - <?= e($module['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="<?= url('documents.php') ?>" class="btn btn-outline">Réinitialiser</a>
            </div>
        </form>
    </div>
</section>

<section class="section section-pt-0">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Ressources disponibles</h2>
                <p class="results-total"><?= $totalResults ?> document(s) trouvés</p>
                <p><?= count($documents) ?> document(s) trouvé(s)</p>
            </div>
        </div>

        <?php if (!empty($documents)): ?>
            <div class="documents-grid">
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
                            <div><strong>Filière :</strong> <?= e($document['filiere_nom']) ?></div>
                            <div><strong>Semestre :</strong> <?= e($document['semestre_nom']) ?> (S<?= (int)$document['semestre_ordre'] ?>)</div>
                            <div>
    <strong>Module :</strong>
    <a href="<?= url('module.php?id=' . (int)$document['module_id']) ?>">
        <?= e($document['module_nom']) ?>
    </a>
</div>
                            <div><strong>Code :</strong> <?= e($document['module_code'] ?: '-') ?></div>
                            <div><strong>Année :</strong> <?= e($document['annee_universitaire'] ?: '-') ?></div>
                            <div><strong>Ajouté le :</strong> <?= e(date('d/m/Y', strtotime($document['created_at']))) ?></div>
                        </div>

                        <div class="document-actions">
                            <a href="<?= url($document['fichier_chemin']) ?>" target="_blank" class="btn btn-outline">Ouvrir</a>
                            <a href="<?= url('download.php?id=' . (int)$document['id']) ?>" class="btn btn-primary">Télécharger</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Pagination des documents">
                    <a href="<?= e(query_url(['page' => max(1, $page - 1)])) ?>" class="pagination-link <?= $page <= 1 ? 'is-disabled' : '' ?>" <?= $page <= 1 ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Précédent</a>
                    <?php foreach ($paginationPages as $pageNumber): ?>
                        <a href="<?= e(query_url(['page' => $pageNumber])) ?>" class="pagination-link <?= $pageNumber === $page ? 'is-active' : '' ?>"><?= $pageNumber ?></a>
                    <?php endforeach; ?>
                    <a href="<?= e(query_url(['page' => min($totalPages, $page + 1)])) ?>" class="pagination-link <?= $page >= $totalPages ? 'is-disabled' : '' ?>" <?= $page >= $totalPages ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Suivant</a>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <h3>Aucun document trouvé</h3>
                <p>Aucune ressource ne correspond à votre recherche ou aux filtres sélectionnés.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
