<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM module WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$module = $stmt->fetch();

if (!$module) {
    redirect('admin/modules/index.php');
}

$pageTitle = 'Modifier un module - ' . APP_NAME;

$errors = [];
$nom = (string)$module['nom'];
$code = (string)($module['code'] ?? '');
$description = (string)($module['description'] ?? '');
$filiereId = (int)$module['filiere_id'];
$semestreId = (int)$module['semestre_id'];
$enseignantId = (int)($module['enseignant_id'] ?? 0);

$filieres = $pdo->query("SELECT id, nom FROM filiere ORDER BY nom ASC")->fetchAll();
$semestres = $pdo->query("
    SELECT s.id, s.nom, s.ordre, f.nom AS filiere_nom
    FROM semestre s
    INNER JOIN filiere f ON f.id = s.filiere_id
    ORDER BY f.nom ASC, s.ordre ASC
")->fetchAll();
$enseignants = $pdo->query("SELECT id, nom FROM enseignant ORDER BY nom ASC")->fetchAll();

if (is_post()) {
    verify_csrf_or_die();

    $nom = trim((string)($_POST['nom'] ?? ''));
    $code = trim((string)($_POST['code'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $filiereId = (int)($_POST['filiere_id'] ?? 0);
    $semestreId = (int)($_POST['semestre_id'] ?? 0);
    $enseignantId = (int)($_POST['enseignant_id'] ?? 0);

    if ($nom === '') {
        $errors[] = 'Le nom du module est obligatoire.';
    }

    if ($filiereId <= 0) {
        $errors[] = 'Veuillez sélectionner une filière.';
    }

    if ($semestreId <= 0) {
        $errors[] = 'Veuillez sélectionner un semestre.';
    }

    if (empty($errors)) {
        $checkSemestre = $pdo->prepare("
            SELECT COUNT(*) FROM semestre
            WHERE id = :semestre_id AND filiere_id = :filiere_id
        ");
        $checkSemestre->execute([
            ':semestre_id' => $semestreId,
            ':filiere_id' => $filiereId,
        ]);

        if ((int)$checkSemestre->fetchColumn() === 0) {
            $errors[] = 'Le semestre sélectionné ne correspond pas à la filière choisie.';
        }
    }

    if (empty($errors)) {
        $update = $pdo->prepare("
            UPDATE module
            SET nom = :nom,
                code = :code,
                description = :description,
                filiere_id = :filiere_id,
                semestre_id = :semestre_id,
                enseignant_id = :enseignant_id
            WHERE id = :id
        ");
        $update->execute([
            ':nom' => $nom,
            ':code' => $code !== '' ? $code : null,
            ':description' => $description !== '' ? $description : null,
            ':filiere_id' => $filiereId,
            ':semestre_id' => $semestreId,
            ':enseignant_id' => $enseignantId > 0 ? $enseignantId : null,
            ':id' => $id,
        ]);

        redirect('admin/modules/index.php?success=updated');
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
            <a href="<?= url('admin/modules/index.php') ?>" class="active">Modules</a>
            <a href="<?= url('admin/enseignants/index.php') ?>">Enseignants</a>
            <a href="<?= url('admin/documents/index.php') ?>">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar admin-topbar-row">
            <div>
                <h1>Modifier un module</h1>
                <p>Mettez à jour les informations du module.</p>
            </div>

            <a href="<?= url('admin/modules/index.php') ?>" class="btn btn-outline">Retour</a>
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
                    <label for="nom">Nom du module</label>
                    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>
                </div>

                <div class="form-group">
                    <label for="code">Code</label>
                    <input type="text" id="code" name="code" value="<?= e($code) ?>">
                </div>

                <div class="form-group">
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

                <div class="form-group">
                    <label for="semestre_id">Semestre</label>
                    <select id="semestre_id" name="semestre_id" required>
                        <option value="0">Sélectionner un semestre</option>
                        <?php foreach ($semestres as $semestre): ?>
                            <option value="<?= (int)$semestre['id'] ?>" <?= $semestreId === (int)$semestre['id'] ? 'selected' : '' ?>>
                                <?= e($semestre['filiere_nom']) ?> - <?= e($semestre['nom']) ?> (S<?= (int)$semestre['ordre'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group full-col">
                    <label for="enseignant_id">Enseignant</label>
                    <select id="enseignant_id" name="enseignant_id">
                        <option value="0">Aucun enseignant</option>
                        <?php foreach ($enseignants as $enseignant): ?>
                            <option value="<?= (int)$enseignant['id'] ?>" <?= $enseignantId === (int)$enseignant['id'] ? 'selected' : '' ?>>
                                <?= e($enseignant['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group full-col">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= e($description) ?></textarea>
                </div>

                <div class="form-actions full-col">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="<?= url('admin/modules/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
