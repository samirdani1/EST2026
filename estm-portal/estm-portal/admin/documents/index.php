<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Gestion des documents - ' . APP_NAME;

$stmt = $pdo->query("
    SELECT
        d.*,
        m.nom AS module_nom,
        f.nom AS filiere_nom,
        s.nom AS semestre_nom
    FROM document d
    INNER JOIN module m ON m.id = d.module_id
    INNER JOIN filiere f ON f.id = m.filiere_id
    INNER JOIN semestre s ON s.id = m.semestre_id
    ORDER BY d.created_at DESC
");
$documents = $stmt->fetchAll();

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
            <a href="<?= url('admin/enseignants/index.php') ?>">Enseignants</a>
            <a href="<?= url('admin/documents/index.php') ?>" class="active">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar admin-topbar-row">
            <div>
                <h1>Gestion des documents</h1>
                <p>Ajoutez et gérez les cours, TD et TP avec leurs fichiers.</p>
            </div>

            <a href="<?= url('admin/documents/create.php') ?>" class="btn btn-primary">+ Ajouter un document</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                switch ($_GET['success']) {
                    case 'created':
                        echo 'Le document a été ajouté avec succès.';
                        break;
                    case 'updated':
                        echo 'Le document a été modifié avec succès.';
                        break;
                    case 'deleted':
                        echo 'Le document a été supprimé avec succès.';
                        break;
                    default:
                        echo 'Opération effectuée avec succès.';
                }
                ?>
            </div>
        <?php endif; ?>

        <section class="admin-panel">
            <?php if (!empty($documents)): ?>
                <div class="admin-table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Type</th>
                                <th>Module</th>
                                <th>Filière</th>
                                <th>Semestre</th>
                                <th>Année</th>
                                <th>Fichier</th>
                                <th>Publié</th>
                                <th>Téléchargements</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($documents as $document): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($document['titre']) ?></strong>
                                        <?php if (!empty($document['description'])): ?>
                                            <br><small><?= e($document['description']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= strtoupper(e($document['type'])) ?></td>
                                    <td><?= e($document['module_nom']) ?></td>
                                    <td><?= e($document['filiere_nom']) ?></td>
                                    <td><?= e($document['semestre_nom']) ?></td>
                                    <td><?= e($document['annee_universitaire'] ?: '-') ?></td>
                                    <td>
                                        <a href="<?= url($document['fichier_chemin']) ?>" target="_blank">Ouvrir</a>
                                    </td>
                                    <td><?= (int)$document['is_published'] === 1 ? 'Oui' : 'Non' ?></td>
                                    <td><?= (int)$document['telechargements'] ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="<?= url('admin/documents/edit.php?id=' . (int)$document['id']) ?>" class="btn btn-outline btn-sm">
                                                Modifier
                                            </a>
                                            <form method="post" action="<?= url('admin/documents/delete.php') ?>" style="display:inline">
                                                <?= csrf_input() ?>
                                                <input type="hidden" name="id" value="<?= (int)$document['id'] ?>">
                                                <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Supprimer ce document ?');">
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
                    <h3>Aucun document enregistré</h3>
                    <p>Ajoutez votre premier document avec fichier joint.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
