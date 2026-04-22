<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Gestion des enseignants - ' . APP_NAME;

$stmt = $pdo->query("
    SELECT
        e.*,
        COUNT(DISTINCT m.id) AS total_modules
    FROM enseignant e
    LEFT JOIN module m ON m.enseignant_id = e.id
    GROUP BY e.id
    ORDER BY e.nom ASC
");
$enseignants = $stmt->fetchAll();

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
            <a href="<?= url('admin/modules/index.php') ?>">Modules</a>
            <a href="<?= url('admin/enseignants/index.php') ?>" class="active">Enseignants</a>
            <a href="<?= url('admin/documents/index.php') ?>">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar admin-topbar-row">
            <div>
                <h1>Gestion des enseignants</h1>
                <p>Ajoutez et gérez les enseignants associés aux modules.</p>
            </div>

            <a href="<?= url('admin/enseignants/create.php') ?>" class="btn btn-primary">+ Ajouter un enseignant</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                switch ($_GET['success']) {
                    case 'created':
                        echo 'L’enseignant a été ajouté avec succès.';
                        break;
                    case 'updated':
                        echo 'L’enseignant a été modifié avec succès.';
                        break;
                    case 'deleted':
                        echo 'L’enseignant a été supprimé avec succès.';
                        break;
                    default:
                        echo 'Opération effectuée avec succès.';
                }
                ?>
            </div>
        <?php endif; ?>

        <section class="admin-panel">
            <?php if (!empty($enseignants)): ?>
                <div class="admin-table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Département</th>
                                <th>Modules</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enseignants as $enseignant): ?>
                                <tr>
                                    <td><strong><?= e($enseignant['nom']) ?></strong></td>
                                    <td><?= e($enseignant['email'] ?: '-') ?></td>
                                    <td><?= e($enseignant['telephone'] ?: '-') ?></td>
                                    <td><?= e($enseignant['departement'] ?: '-') ?></td>
                                    <td><?= (int)$enseignant['total_modules'] ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="<?= url('admin/enseignants/edit.php?id=' . (int)$enseignant['id']) ?>" class="btn btn-outline btn-sm">
                                                Modifier
                                            </a>
                                            <form method="post" action="<?= url('admin/enseignants/delete.php') ?>" style="display:inline">
                                                <?= csrf_input() ?>
                                                <input type="hidden" name="id" value="<?= (int)$enseignant['id'] ?>">
                                                <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Supprimer cet enseignant ?');">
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
                    <h3>Aucun enseignant enregistré</h3>
                    <p>Ajoutez votre premier enseignant pour l’associer aux modules.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
