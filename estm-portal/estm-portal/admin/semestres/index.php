<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Gestion des semestres - ' . APP_NAME;

$stmt = $pdo->query("
    SELECT
        s.*,
        f.nom AS filiere_nom,
        COUNT(DISTINCT m.id) AS total_modules
    FROM semestre s
    INNER JOIN filiere f ON f.id = s.filiere_id
    LEFT JOIN module m ON m.semestre_id = s.id
    GROUP BY s.id
    ORDER BY f.nom ASC, s.ordre ASC, s.id DESC
");
$semestres = $stmt->fetchAll();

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
            <a href="<?= url('admin/semestres/index.php') ?>" class="active">Semestres</a>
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
                <h1>Gestion des semestres</h1>
                <p>Ajoutez et organisez les semestres par filière.</p>
            </div>

            <a href="<?= url('admin/semestres/create.php') ?>" class="btn btn-primary">+ Ajouter un semestre</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                switch ($_GET['success']) {
                    case 'created':
                        echo 'Le semestre a été ajouté avec succès.';
                        break;
                    case 'updated':
                        echo 'Le semestre a été modifié avec succès.';
                        break;
                    case 'deleted':
                        echo 'Le semestre a été supprimé avec succès.';
                        break;
                    default:
                        echo 'Opération effectuée avec succès.';
                }
                ?>
            </div>
        <?php endif; ?>

        <section class="admin-panel">
            <?php if (!empty($semestres)): ?>
                <div class="admin-table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Ordre</th>
                                <th>Filière</th>
                                <th>Modules</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($semestres as $semestre): ?>
                                <tr>
                                    <td><strong><?= e($semestre['nom']) ?></strong></td>
                                    <td><?= (int)$semestre['ordre'] ?></td>
                                    <td><?= e($semestre['filiere_nom']) ?></td>
                                    <td><?= (int)$semestre['total_modules'] ?></td>
                                    <td><?= e(date('d/m/Y', strtotime($semestre['created_at']))) ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="<?= url('admin/semestres/edit.php?id=' . (int)$semestre['id']) ?>" class="btn btn-outline btn-sm">
                                                Modifier
                                            </a>
                                            <form method="post" action="<?= url('admin/semestres/delete.php') ?>" style="display:inline">
                                                <?= csrf_input() ?>
                                                <input type="hidden" name="id" value="<?= (int)$semestre['id'] ?>">
                                                <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Supprimer ce semestre ?');">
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
                    <h3>Aucun semestre enregistré</h3>
                    <p>Ajoutez votre premier semestre pour continuer.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
