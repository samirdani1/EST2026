<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM enseignant WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$enseignant = $stmt->fetch();

if (!$enseignant) {
    redirect('admin/enseignants/index.php');
}

$pageTitle = 'Modifier un enseignant - ' . APP_NAME;

$errors = [];
$nom = (string)$enseignant['nom'];
$email = (string)($enseignant['email'] ?? '');
$telephone = (string)($enseignant['telephone'] ?? '');
$departement = (string)($enseignant['departement'] ?? '');

if (is_post()) {
    verify_csrf_or_die();

    $nom = trim((string)($_POST['nom'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $telephone = trim((string)($_POST['telephone'] ?? ''));
    $departement = trim((string)($_POST['departement'] ?? ''));

    if ($nom === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L’adresse email est invalide.';
    }

    if (empty($errors)) {
        $update = $pdo->prepare("
            UPDATE enseignant
            SET nom = :nom,
                email = :email,
                telephone = :telephone,
                departement = :departement
            WHERE id = :id
        ");
        $update->execute([
            ':nom' => $nom,
            ':email' => $email !== '' ? $email : null,
            ':telephone' => $telephone !== '' ? $telephone : null,
            ':departement' => $departement !== '' ? $departement : null,
            ':id' => $id,
        ]);

        redirect('admin/enseignants/index.php?success=updated');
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
                <h1>Modifier un enseignant</h1>
                <p>Mettez à jour les informations de l’enseignant.</p>
            </div>

            <a href="<?= url('admin/enseignants/index.php') ?>" class="btn btn-outline">Retour</a>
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
                    <label for="nom">Nom complet</label>
                    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="<?= e($email) ?>">
                </div>

                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" value="<?= e($telephone) ?>">
                </div>

                <div class="form-group">
                    <label for="departement">Département</label>
                    <input type="text" id="departement" name="departement" value="<?= e($departement) ?>">
                </div>

                <div class="form-actions full-col">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="<?= url('admin/enseignants/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
