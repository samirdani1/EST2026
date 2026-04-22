<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';


if (is_logged_in()) {
    redirect('admin/dashboard.php');
}

$pageTitle = 'Connexion admin - ' . APP_NAME;
$error = '';

if (is_post()) {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    verify_csrf_or_die();

    if ($email === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email AND statut = 1 LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            login_user($user);

            redirect('admin/dashboard.php');
        } else {
            usleep(500000);
            $error = 'Email ou mot de passe incorrect.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-auth-page">
    <div class="admin-auth-card">
        <div class="admin-auth-brand">
            <img src="<?= url('assets/logo/estm-logo.png') ?>" alt="Logo EST Meknès" class="admin-auth-logo">
            <div>
                <h1>Administration</h1>
                <p>Connexion à l’espace de gestion</p>
            </div>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" class="admin-auth-form">
            <?= csrf_input() ?>
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" placeholder="admin@estm.local" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>

            <button type="submit" class="btn btn-primary admin-auth-btn">Se connecter</button>
        </form>

        <div class="admin-auth-back">
            <a href="<?= url() ?>">← Retour au site</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
