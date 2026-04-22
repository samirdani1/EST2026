<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Ajouter un utilisateur - ' . APP_NAME;

$errors = [];
$nom = '';
$email = '';
$role = 'admin';
$statut = 1;

if (is_post()) {
    verify_csrf_or_die();

    $nom = trim((string)($_POST['nom'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['mot_de_passe'] ?? '');
    $confirm = (string)($_POST['confirmation'] ?? '');
    $role = trim((string)($_POST['role'] ?? 'admin'));
    $statut = isset($_POST['statut']) ? 1 : 0;

    if ($nom === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Une adresse email valide est obligatoire.';
    }

    if ($password === '' || strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    if ($password !== $confirm) {
        $errors[] = 'La confirmation du mot de passe ne correspond pas.';
    }

    if (!in_array($role, ['admin', 'moderateur'], true)) {
        $errors[] = 'Le rôle est invalide.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email");
        $check->execute([':email' => $email]);

        if ((int)$check->fetchColumn() > 0) {
            $errors[] = 'Cette adresse email existe déjà.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO utilisateur (nom, email, mot_de_passe, role, statut)
            VALUES (:nom, :email, :mot_de_passe, :role, :statut)
        ");
        $stmt->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
            ':role' => $role,
            ':statut' => $statut,
        ]);

        redirect('admin/users/index.php?success=created');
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
            <a href="<?= url('admin/enseignants/index.php') ?>">Enseignants</a>
            <a href="<?= url('admin/documents/index.php') ?>">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>" class="active">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar admin-topbar-row">
            <div>
                <h1>Ajouter un utilisateur</h1>
                <p>Créez un nouveau compte d’administration.</p>
            </div>

            <a href="<?= url('admin/users/index.php') ?>" class="btn btn-outline">Retour</a>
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
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>

                <div class="form-group">
                    <label for="confirmation">Confirmation</label>
                    <input type="password" id="confirmation" name="confirmation" required>
                </div>

                <div class="form-group">
                    <label for="role">Rôle</label>
                    <select id="role" name="role" required>
                        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="moderateur" <?= $role === 'moderateur' ? 'selected' : '' ?>>Modérateur</option>
                    </select>
                </div>

                <div class="form-group full-col admin-checkbox-wrap">
                    <label class="admin-checkbox">
                        <input type="checkbox" name="statut" value="1" <?= $statut === 1 ? 'checked' : '' ?>>
                        <span>Compte actif</span>
                    </label>
                </div>

                <div class="form-actions full-col">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="<?= url('admin/users/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
