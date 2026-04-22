<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Gestion des filières - ' . APP_NAME;

$stmt = $pdo->query("
    SELECT 
        f.*,
        COUNT(DISTINCT m.id) AS total_modules,
        COUNT(DISTINCT s.id) AS total_semestres,
        COUNT(DISTINCT d.id) AS total_documents
    FROM filiere f
    LEFT JOIN module m ON m.filiere_id = f.id
    LEFT JOIN semestre s ON s.filiere_id = f.id
    LEFT JOIN document d ON d.module_id = m.id
    GROUP BY f.id
    ORDER BY f.created_at DESC
");
$filieres = $stmt->fetchAll();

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
            <a href="<?= url('admin/filieres/index.php') ?>" class="active">Filières</a>
            <a href="<?= url('admin/semestres/index.php') ?>">Semestres</a>
            <a href="<?= url('admin/modules/index.php') ?>">Modules</a>
            <a href="<?= url('admin/enseignants/index.php') ?>">Enseignants</a>
            <a href="<?= url('admin/documents/index.php') ?>">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar admin-topbar-row">
            <div>
                <h1>Gestion des filières</h1>
                <p>Ajoutez, modifiez et organisez les filières du portail.</p>
            </div>

            <a href="<?= url('admin/filieres/create.php') ?>" class="btn btn-primary">+ Ajouter une filière</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                switch ($_GET['success']) {
                    case 'created':
                        echo 'La filière a été ajoutée avec succès.';
                        break;
                    case 'updated':
                        echo 'La filière a été modifiée avec succès.';
                        break;
                    case 'deleted':
                        echo 'La filière a été supprimée avec succès.';
                        break;
                    default:
                        echo 'Opération effectuée avec succès.';
                }
                ?>
            </div>
        <?php endif; ?>

        <section class="admin-panel">
            <?php if (!empty($filieres)): ?>
                <div class="admin-table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Slug</th>
                                <th>Semestres</th>
                                <th>Modules</th>
                                <th>Documents</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filieres as $filiere): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($filiere['nom']) ?></strong>
                                        <?php if (!empty($filiere['description'])): ?>
                                            <br><small><?= e($filiere['description']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($filiere['slug']) ?></td>
                                    <td><?= (int)$filiere['total_semestres'] ?></td>
                                    <td><?= (int)$filiere['total_modules'] ?></td>
                                    <td><?= (int)$filiere['total_documents'] ?></td>
                                    <td><?= e(date('d/m/Y', strtotime($filiere['created_at']))) ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="<?= url('admin/filieres/edit.php?id=' . (int)$filiere['id']) ?>" class="btn btn-outline btn-sm">
                                                Modifier
                                            </a>
                                            <form method="post" action="<?= url('admin/filieres/delete.php') ?>" style="display:inline">
                                                <?= csrf_input() ?>
                                                <input type="hidden" name="id" value="<?= (int)$filiere['id'] ?>">
                                                <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Supprimer cette filière ?');">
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
                    <h3>Aucune filière enregistrée</h3>
                    <p>Commencez par ajouter votre première filière.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
