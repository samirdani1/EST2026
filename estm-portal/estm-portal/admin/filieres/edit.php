<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM filiere WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$filiere = $stmt->fetch();

if (!$filiere) {
    redirect('admin/filieres/index.php');
}

$pageTitle = 'Modifier une filière - ' . APP_NAME;

$errors = [];
$nom = (string)$filiere['nom'];
$slug = (string)$filiere['slug'];
$description = (string)($filiere['description'] ?? '');

if (is_post()) {
    verify_csrf_or_die();

    $nom = trim((string)($_POST['nom'] ?? ''));
    $slug = trim((string)($_POST['slug'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));

    if ($nom === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if ($slug === '') {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nom) ?? ''));
        $slug = trim($slug, '-');
    }

    if ($slug === '') {
        $errors[] = 'Le slug est invalide.';
    }

    $check = $pdo->prepare("
        SELECT COUNT(*) 
        FROM filiere 
        WHERE (nom = :nom OR slug = :slug) AND id != :id
    ");
    $check->execute([
        ':nom' => $nom,
        ':slug' => $slug,
        ':id' => $id,
    ]);

    if ((int)$check->fetchColumn() > 0) {
        $errors[] = 'Une autre filière avec ce nom ou ce slug existe déjà.';
    }

    if (empty($errors)) {
        $update = $pdo->prepare("
            UPDATE filiere
            SET nom = :nom, slug = :slug, description = :description
            WHERE id = :id
        ");
        $update->execute([
            ':nom' => $nom,
            ':slug' => $slug,
            ':description' => $description !== '' ? $description : null,
            ':id' => $id,
        ]);

        redirect('admin/filieres/index.php?success=updated');
    }
}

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
                <h1>Modifier une filière</h1>
                <p>Mettez à jour les informations de la filière sélectionnée.</p>
            </div>

            <a href="<?= url('admin/filieres/index.php') ?>" class="btn btn-outline">Retour</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="alert-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="admin-panel admin-form-panel">
            <form method="post" class="admin-form-grid">
                <?= csrf_input() ?>
                <div class="form-group">
                    <label for="nom">Nom de la filière</label>
                    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>
                </div>

                <div class="form-group">
                    <label for="slug">Slug</label>
                    <input type="text" id="slug" name="slug" value="<?= e($slug) ?>">
                </div>

                <div class="form-group full-col">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= e($description) ?></textarea>
                </div>

                <div class="form-actions full-col">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="<?= url('admin/filieres/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
