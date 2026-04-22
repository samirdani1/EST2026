<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Filières - ' . APP_NAME;

$stmt = $pdo->query("
    SELECT 
        f.*,
        COUNT(DISTINCT m.id) AS total_modules,
        COUNT(DISTINCT d.id) AS total_documents
    FROM filiere f
    LEFT JOIN module m ON m.filiere_id = f.id
    LEFT JOIN document d ON d.module_id = m.id AND d.is_published = 1
    GROUP BY f.id
    ORDER BY f.nom ASC
");
$filieres = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Filières</h1>
        <p>Consultez les différentes filières disponibles et leur volume de ressources académiques.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($filieres)): ?>
            <div class="grid grid-3">
                <?php foreach ($filieres as $filiere): ?>
                    <article class="card">
                        <h3>
                            <a href="<?= url('filiere.php?id=' . (int)$filiere['id']) ?>" class="card-title-link">
                                <?= e($filiere['nom']) ?>
                            </a>
                        </h3>
                        <p><?= e($filiere['description'] ?: 'Description non disponible.') ?></p>

                        <div class="stats-inline">
                            <div class="mini-stat">
                                <span>Modules</span>
                                <strong><?= (int)$filiere['total_modules'] ?></strong>
                            </div>
                            <div class="mini-stat">
                                <span>Documents</span>
                                <strong><?= (int)$filiere['total_documents'] ?></strong>
                            </div>
                        </div>

                        <div class="card-actions">
                            <a href="<?= url('filiere.php?id=' . (int)$filiere['id']) ?>" class="btn btn-primary">
                                Voir la filière
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Aucune filière trouvée</h3>
                <p>Ajoutez des filières depuis l’espace d’administration.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
