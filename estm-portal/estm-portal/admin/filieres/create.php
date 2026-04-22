<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Ajouter une filière - ' . APP_NAME;

$errors = [];
$nom = '';
$slug = '';
$description = '';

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

    $check = $pdo->prepare("SELECT COUNT(*) FROM filiere WHERE nom = :nom OR slug = :slug");
    $check->execute([
        ':nom' => $nom,
        ':slug' => $slug,
    ]);

    if ((int)$check->fetchColumn() > 0) {
        $errors[] = 'Une filière avec ce nom ou ce slug existe déjà.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO filiere (nom, slug, description)
            VALUES (:nom, :slug, :description)
        ");
        $stmt->execute([
            ':nom' => $nom,
            ':slug' => $slug,
            ':description' => $description !== '' ? $description : null,
        ]);

        redirect('admin/filieres/index.php?success=created');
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
                <h1>Ajouter une filière</h1>
                <p>Créez une nouvelle filière visible sur le portail.</p>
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
                    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" placeholder="Ex: IDIA" required>
                </div>

                <div class="form-group">
                    <label for="slug">Slug</label>
                    <input type="text" id="slug" name="slug" value="<?= e($slug) ?>" placeholder="Ex: idia">
                </div>

                <div class="form-group full-col">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Description courte de la filière"><?= e($description) ?></textarea>
                </div>

                <div class="form-actions full-col">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="<?= url('admin/filieres/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
