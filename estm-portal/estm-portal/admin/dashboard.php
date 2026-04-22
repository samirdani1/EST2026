<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$pageTitle = 'Dashboard - ' . APP_NAME;

$user = current_user();

$totalFilieres = (int)$pdo->query("SELECT COUNT(*) FROM filiere")->fetchColumn();
$totalSemestres = (int)$pdo->query("SELECT COUNT(*) FROM semestre")->fetchColumn();
$totalModules = (int)$pdo->query("SELECT COUNT(*) FROM module")->fetchColumn();
$totalDocuments = (int)$pdo->query("SELECT COUNT(*) FROM document")->fetchColumn();
$totalEnseignants = (int)$pdo->query("SELECT COUNT(*) FROM enseignant")->fetchColumn();
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM utilisateur")->fetchColumn();
$publishedDocuments = (int)$pdo->query("SELECT COUNT(*) FROM document WHERE is_published = 1")->fetchColumn();
$unpublishedDocuments = (int)$pdo->query("SELECT COUNT(*) FROM document WHERE is_published = 0")->fetchColumn();
$activeUsers = (int)$pdo->query("SELECT COUNT(*) FROM utilisateur WHERE statut = 1")->fetchColumn();
$inactiveUsers = (int)$pdo->query("SELECT COUNT(*) FROM utilisateur WHERE statut = 0")->fetchColumn();

$recentDocuments = $pdo->query("
    SELECT d.id, d.titre, d.type, d.created_at, m.nom AS module_nom
    FROM document d
    LEFT JOIN module m ON m.id = d.module_id
    ORDER BY d.created_at DESC
    LIMIT 6
")->fetchAll();

$recentModules = $pdo->query("
    SELECT m.id, m.nom, m.code, m.created_at, f.nom AS filiere_nom
    FROM module m
    LEFT JOIN filiere f ON f.id = m.filiere_id
    ORDER BY m.created_at DESC
    LIMIT 6
")->fetchAll();

$recentFilieres = $pdo->query("
    SELECT id, nom, slug, created_at
    FROM filiere
    ORDER BY created_at DESC
    LIMIT 6
")->fetchAll();

$documentsByType = $pdo->query("
    SELECT
        SUM(CASE WHEN type = 'cours' THEN 1 ELSE 0 END) AS total_cours,
        SUM(CASE WHEN type = 'td' THEN 1 ELSE 0 END) AS total_td,
        SUM(CASE WHEN type = 'tp' THEN 1 ELSE 0 END) AS total_tp
    FROM document
")->fetch() ?: [
    'total_cours' => 0,
    'total_td' => 0,
    'total_tp' => 0,
];

$topFilieres = $pdo->query("
    SELECT
        f.id,
        f.nom,
        COUNT(DISTINCT m.id) AS total_modules,
        COUNT(DISTINCT d.id) AS total_published_documents
    FROM filiere f
    LEFT JOIN module m ON m.filiere_id = f.id
    LEFT JOIN document d ON d.module_id = m.id AND d.is_published = 1
    GROUP BY f.id
    ORDER BY total_published_documents DESC, total_modules DESC, f.nom ASC
    LIMIT 5
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="<?= url('admin/dashboard.php') ?>" class="admin-brand">
            <img src="<?= url('assets/logo/estm-logo.png') ?>" alt="Logo EST Meknès" class="admin-brand-logo">
            <div>
                <strong>EST Meknès</strong>
                <span>Administration</span>
            </div>
        </a>

        <nav class="admin-menu">
            <a href="<?= url('admin/dashboard.php') ?>" class="active">Dashboard</a>
            <a href="<?= url('admin/filieres/index.php') ?>">Filières</a>
            <a href="<?= url('admin/semestres/index.php') ?>">Semestres</a>
            <a href="<?= url('admin/modules/index.php') ?>">Modules</a>
            <a href="<?= url('admin/enseignants/index.php') ?>">Enseignants</a>
            <a href="<?= url('admin/documents/index.php') ?>">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Bienvenue, <?= e($user['nom'] ?? 'Administrateur') ?></p>
            </div>
        </div>

        <section class="admin-stats-grid">
            <article class="admin-stat-card">
                <span>Filières</span>
                <strong><?= $totalFilieres ?></strong>
                <small>Structures académiques</small>
            </article>

            <article class="admin-stat-card">
                <span>Semestres</span>
                <strong><?= $totalSemestres ?></strong>
                <small>Liés aux filières</small>
            </article>

            <article class="admin-stat-card">
                <span>Modules</span>
                <strong><?= $totalModules ?></strong>
                <small>Ressources par matière</small>
            </article>

            <article class="admin-stat-card">
                <span>Documents</span>
                <strong><?= $totalDocuments ?></strong>
                <small><?= $publishedDocuments ?> publiés</small>
            </article>

            <article class="admin-stat-card">
                <span>Enseignants</span>
                <strong><?= $totalEnseignants ?></strong>
                <small>Référencés dans le portail</small>
            </article>

            <article class="admin-stat-card">
                <span>Utilisateurs</span>
                <strong><?= $totalUsers ?></strong>
                <small><?= $activeUsers ?> actifs</small>
            </article>
        </section>

        <section class="admin-dashboard-grid">
            <article class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Accès rapide</h2>
                </div>

                <div class="admin-shortcuts">
                    <a href="<?= url('admin/filieres/create.php') ?>" class="admin-shortcut">+ Ajouter une filière</a>
                    <a href="<?= url('admin/semestres/create.php') ?>" class="admin-shortcut">+ Ajouter un semestre</a>
                    <a href="<?= url('admin/modules/create.php') ?>" class="admin-shortcut">+ Ajouter un module</a>
                    <a href="<?= url('admin/enseignants/create.php') ?>" class="admin-shortcut">+ Ajouter un enseignant</a>
                    <a href="<?= url('admin/documents/create.php') ?>" class="admin-shortcut">+ Ajouter un document</a>
                    <a href="<?= url('admin/users/create.php') ?>" class="admin-shortcut">+ Ajouter un utilisateur</a>
                </div>
            </article>

            <article class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Documents récents</h2>
                </div>

                <?php if (!empty($recentDocuments)): ?>
                    <div class="admin-recent-list">
                        <?php foreach ($recentDocuments as $doc): ?>
                            <div class="admin-recent-item">
                                <div>
                                    <strong><?= e($doc['titre']) ?></strong>
                                    <span><?= strtoupper(e($doc['type'])) ?> — <?= e($doc['module_nom'] ?? '-') ?></span>
                                </div>
                                <small><?= e(date('d/m/Y', strtotime($doc['created_at']))) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="admin-muted">Aucun document récent pour le moment.</p>
                <?php endif; ?>
            </article>
        </section>

        <section class="admin-dashboard-grid admin-dashboard-grid-3">
            <article class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Documents par type</h2>
                </div>

                <div class="admin-overview-grid">
                    <div class="admin-overview-item">
                        <span>Cours</span>
                        <strong><?= (int)($documentsByType['total_cours'] ?? 0) ?></strong>
                    </div>
                    <div class="admin-overview-item">
                        <span>TD</span>
                        <strong><?= (int)($documentsByType['total_td'] ?? 0) ?></strong>
                    </div>
                    <div class="admin-overview-item">
                        <span>TP</span>
                        <strong><?= (int)($documentsByType['total_tp'] ?? 0) ?></strong>
                    </div>
                </div>
            </article>

            <article class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Vue d'ensemble rapide</h2>
                </div>

                <div class="admin-overview-grid">
                    <div class="admin-overview-item">
                        <span>Documents publiés</span>
                        <strong><?= $publishedDocuments ?></strong>
                    </div>
                    <div class="admin-overview-item">
                        <span>Documents non publiés</span>
                        <strong><?= $unpublishedDocuments ?></strong>
                    </div>
                    <div class="admin-overview-item">
                        <span>Utilisateurs actifs</span>
                        <strong><?= $activeUsers ?></strong>
                    </div>
                    <div class="admin-overview-item">
                        <span>Utilisateurs inactifs</span>
                        <strong><?= $inactiveUsers ?></strong>
                    </div>
                </div>
            </article>
        </section>

        <section class="admin-panel admin-panel-spaced">
            <div class="admin-panel-head">
                <h2>Top filiÃ¨res</h2>
            </div>

            <?php if (!empty($topFilieres)): ?>
                <div class="admin-summary-list">
                    <?php foreach ($topFilieres as $filiere): ?>
                        <div class="admin-summary-item">
                            <div>
                                <strong><?= e($filiere['nom']) ?></strong>
                                <span><?= (int)$filiere['total_modules'] ?> module(s)</span>
                            </div>
                            <small><?= (int)$filiere['total_published_documents'] ?> doc(s) publiÃ©s</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="admin-muted">Aucune filiÃ¨re disponible pour calculer les statistiques.</p>
            <?php endif; ?>
        </section>

        <section class="admin-panel admin-panel-spaced">
            <div class="admin-panel-head">
                <h2>ActivitÃ© rÃ©cente</h2>
            </div>

            <div class="admin-activity-grid">
                <div>
                    <h3 class="admin-subtitle">Documents ajoutÃ©s</h3>
                    <?php if (!empty($recentDocuments)): ?>
                        <div class="admin-recent-list">
                            <?php foreach ($recentDocuments as $doc): ?>
                                <div class="admin-recent-item">
                                    <div>
                                        <strong><?= e($doc['titre']) ?></strong>
                                        <span><?= strtoupper(e($doc['type'])) ?> - <?= e($doc['module_nom'] ?? '-') ?></span>
                                    </div>
                                    <small><?= e(date('d/m/Y', strtotime($doc['created_at']))) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="admin-muted">Aucun document rÃ©cent pour le moment.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <h3 class="admin-subtitle">Modules ajoutÃ©s</h3>
                    <?php if (!empty($recentModules)): ?>
                        <div class="admin-recent-list">
                            <?php foreach ($recentModules as $module): ?>
                                <div class="admin-recent-item">
                                    <div>
                                        <strong><?= e($module['nom']) ?></strong>
                                        <span><?= e($module['filiere_nom'] ?? '-') ?> - <?= e($module['code'] ?: 'Sans code') ?></span>
                                    </div>
                                    <small><?= e(date('d/m/Y', strtotime($module['created_at']))) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="admin-muted">Aucun module rÃ©cent pour le moment.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <h3 class="admin-subtitle">FiliÃ¨res ajoutÃ©es</h3>
                    <?php if (!empty($recentFilieres)): ?>
                        <div class="admin-recent-list">
                            <?php foreach ($recentFilieres as $filiere): ?>
                                <div class="admin-recent-item">
                                    <div>
                                        <strong><?= e($filiere['nom']) ?></strong>
                                        <span><?= e($filiere['slug']) ?></span>
                                    </div>
                                    <small><?= e(date('d/m/Y', strtotime($filiere['created_at']))) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="admin-muted">Aucune filiÃ¨re rÃ©cente pour le moment.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
