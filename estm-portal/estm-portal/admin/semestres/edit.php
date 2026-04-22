<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM semestre WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$semestre = $stmt->fetch();

if (!$semestre) {
    redirect('admin/semestres/index.php');
}

$pageTitle = 'Modifier un semestre - ' . APP_NAME;

$errors = [];
$nom = (string)$semestre['nom'];
$ordre = (string)$semestre['ordre'];
$filiereId = (int)$semestre['filiere_id'];

$filieresStmt = $pdo->query("SELECT id, nom FROM filiere ORDER BY nom ASC");
$filieres = $filieresStmt->fetchAll();

if (is_post()) {
    verify_csrf_or_die();

    $nom = trim((string)($_POST['nom'] ?? ''));
    $ordre = trim((string)($_POST['ordre'] ?? ''));
    $filiereId = (int)($_POST['filiere_id'] ?? 0);

    if ($nom === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if ($ordre === '' || !ctype_digit($ordre) || (int)$ordre <= 0) {
        $errors[] = 'L’ordre doit être un nombre positif.';
    }

    if ($filiereId <= 0) {
        $errors[] = 'Veuillez sélectionner une filière.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare("
            SELECT COUNT(*) 
            FROM semestre 
            WHERE filiere_id = :filiere_id AND ordre = :ordre AND id != :id
        ");
        $check->execute([
            ':filiere_id' => $filiereId,
            ':ordre' => (int)$ordre,
            ':id' => $id,
        ]);

        if ((int)$check->fetchColumn() > 0) {
            $errors[] = 'Un autre semestre avec cet ordre existe déjà dans cette filière.';
        }
    }

    if (empty($errors)) {
        $update = $pdo->prepare("
            UPDATE semestre
            SET nom = :nom, ordre = :ordre, filiere_id = :filiere_id
            WHERE id = :id
        ");
        $update->execute([
            ':nom' => $nom,
            ':ordre' => (int)$ordre,
            ':filiere_id' => $filiereId,
            ':id' => $id,
        ]);

        redirect('admin/semestres/index.php?success=updated');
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
                <h1>Modifier un semestre</h1>
                <p>Mettez à jour les informations du semestre.</p>
            </div>

            <a href="<?= url('admin/semestres/index.php') ?>" class="btn btn-outline">Retour</a>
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
                    <label for="nom">Nom du semestre</label>
                    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>
                </div>

                <div class="form-group">
                    <label for="ordre">Ordre</label>
                    <input type="number" id="ordre" name="ordre" value="<?= e($ordre) ?>" min="1" required>
                </div>

                <div class="form-group full-col">
                    <label for="filiere_id">Filière</label>
                    <select id="filiere_id" name="filiere_id" required>
                        <option value="0">Sélectionner une filière</option>
                        <?php foreach ($filieres as $filiere): ?>
                            <option value="<?= (int)$filiere['id'] ?>" <?= $filiereId === (int)$filiere['id'] ? 'selected' : '' ?>>
                                <?= e($filiere['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-actions full-col">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="<?= url('admin/semestres/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
