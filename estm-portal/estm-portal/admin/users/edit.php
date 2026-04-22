<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    redirect('admin/users/index.php');
}

$pageTitle = 'Modifier un utilisateur - ' . APP_NAME;

$errors = [];
$nom = (string)$item['nom'];
$email = (string)$item['email'];
$role = (string)$item['role'];
$statut = (int)$item['statut'];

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

    if (!in_array($role, ['admin', 'moderateur'], true)) {
        $errors[] = 'Le rôle est invalide.';
    }

    if ($password !== '' && strlen($password) < 6) {
        $errors[] = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
    }

    if ($password !== '' && $password !== $confirm) {
        $errors[] = 'La confirmation du mot de passe ne correspond pas.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare("
            SELECT COUNT(*) 
            FROM utilisateur 
            WHERE email = :email AND id != :id
        ");
        $check->execute([
            ':email' => $email,
            ':id' => $id,
        ]);

        if ((int)$check->fetchColumn() > 0) {
            $errors[] = 'Cette adresse email existe déjà.';
        }
    }

    if (empty($errors)) {
        if ($password !== '') {
            $update = $pdo->prepare("
                UPDATE utilisateur
                SET nom = :nom,
                    email = :email,
                    mot_de_passe = :mot_de_passe,
                    role = :role,
                    statut = :statut
                WHERE id = :id
            ");
            $update->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
                ':role' => $role,
                ':statut' => $statut,
                ':id' => $id,
            ]);
        } else {
            $update = $pdo->prepare("
                UPDATE utilisateur
                SET nom = :nom,
                    email = :email,
                    role = :role,
                    statut = :statut
                WHERE id = :id
            ");
            $update->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':role' => $role,
                ':statut' => $statut,
                ':id' => $id,
            ]);
        }

        redirect('admin/users/index.php?success=updated');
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
                <h1>Modifier un utilisateur</h1>
                <p>Mettez à jour les informations du compte.</p>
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
                    <label for="mot_de_passe">Nouveau mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Laisser vide pour garder l’ancien">
                </div>

                <div class="form-group">
                    <label for="confirmation">Confirmation</label>
                    <input type="password" id="confirmation" name="confirmation" placeholder="Confirmer le nouveau mot de passe">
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
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="<?= url('admin/users/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
