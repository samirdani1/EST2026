<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Gestion des modules - ' . APP_NAME;

$stmt = $pdo->query("
    SELECT
        m.*,
        f.nom AS filiere_nom,
        s.nom AS semestre_nom,
        s.ordre AS semestre_ordre,
        e.nom AS enseignant_nom,
        COUNT(DISTINCT d.id) AS total_documents
    FROM module m
    INNER JOIN filiere f ON f.id = m.filiere_id
    INNER JOIN semestre s ON s.id = m.semestre_id
    LEFT JOIN enseignant e ON e.id = m.enseignant_id
    LEFT JOIN document d ON d.module_id = m.id
    GROUP BY m.id
    ORDER BY f.nom ASC, s.ordre ASC, m.nom ASC
");
$modules = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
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
            <a href="<?= url('admin/dashboard.php') ?>">Dashboard</a>
            <a href="<?= url('admin/filieres/index.php') ?>">Filières</a>
            <a href="<?= url('admin/semestres/index.php') ?>">Semestres</a>
            <a href="<?= url('admin/modules/index.php') ?>" class="active">Modules</a>
            <a href="<?= url('admin/enseignants/index.php') ?>">Enseignants</a>
            <a href="<?= url('admin/documents/index.php') ?>">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar admin-topbar-row">
            <div>
                <h1>Gestion des modules</h1>
                <p>Gérez les modules, leurs codes, semestres et enseignants.</p>
            </div>

            <a href="<?= url('admin/modules/create.php') ?>" class="btn btn-primary">+ Ajouter un module</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                switch ($_GET['success']) {
                    case 'created':
                        echo 'Le module a été ajouté avec succès.';
                        break;
                    case 'updated':
                        echo 'Le module a été modifié avec succès.';
                        break;
                    case 'deleted':
                        echo 'Le module a été supprimé avec succès.';
                        break;
                    default:
                        echo 'Opération effectuée avec succès.';
                }
                ?>
            </div>
        <?php endif; ?>

        <section class="admin-panel">
            <?php if (!empty($modules)): ?>
                <div class="admin-table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Module</th>
                                <th>Code</th>
                                <th>Filière</th>
                                <th>Semestre</th>
                                <th>Enseignant</th>
                                <th>Documents</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modules as $module): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($module['nom']) ?></strong>
                                        <?php if (!empty($module['description'])): ?>
                                            <br><small><?= e($module['description']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($module['code'] ?: '-') ?></td>
                                    <td><?= e($module['filiere_nom']) ?></td>
                                    <td><?= e($module['semestre_nom']) ?> (S<?= (int)$module['semestre_ordre'] ?>)</td>
                                    <td><?= e($module['enseignant_nom'] ?: '-') ?></td>
                                    <td><?= (int)$module['total_documents'] ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="<?= url('admin/modules/edit.php?id=' . (int)$module['id']) ?>" class="btn btn-outline btn-sm">
                                                Modifier
                                            </a>
                                            <form method="post" action="<?= url('admin/modules/delete.php') ?>" style="display:inline">
                                                <?= csrf_input() ?>
                                                <input type="hidden" name="id" value="<?= (int)$module['id'] ?>">
                                                <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Supprimer ce module ?');">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>Aucun module enregistré</h3>
                    <p>Ajoutez votre premier module pour continuer.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
