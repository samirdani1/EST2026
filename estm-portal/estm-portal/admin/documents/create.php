<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Ajouter un document - ' . APP_NAME;

$errors = [];
$titre = '';
$type = '';
$description = '';
$annee = '';
$moduleId = 0;
$isPublished = 1;

$allowedTypes = ['cours', 'td', 'tp'];
$modules = $pdo->query("
    SELECT
        m.id,
        m.nom,
        f.nom AS filiere_nom,
        s.nom AS semestre_nom,
        s.ordre AS semestre_ordre
    FROM module m
    INNER JOIN filiere f ON f.id = m.filiere_id
    INNER JOIN semestre s ON s.id = m.semestre_id
    ORDER BY f.nom ASC, s.ordre ASC, m.nom ASC
")->fetchAll();

if (is_post()) {
    verify_csrf_or_die();

    $titre = trim((string)($_POST['titre'] ?? ''));
    $type = trim((string)($_POST['type'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $annee = trim((string)($_POST['annee_universitaire'] ?? ''));
    $moduleId = (int)($_POST['module_id'] ?? 0);
    $isPublished = isset($_POST['is_published']) ? 1 : 0;

    if ($titre === '') {
        $errors[] = 'Le titre est obligatoire.';
    }

    if (!in_array($type, $allowedTypes, true)) {
        $errors[] = 'Le type de document est invalide.';
    }

    if ($moduleId <= 0) {
        $errors[] = 'Veuillez sélectionner un module.';
    }

    if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Veuillez sélectionner un fichier.';
    }

    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Erreur lors de l’envoi du fichier.';
        } else {
            $originalName = $_FILES['fichier']['name'];
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if (!in_array($extension, allowed_document_extensions(), true)) {
                $errors[] = 'Extension non autorisée. Formats acceptés : pdf, doc, docx, ppt, pptx, xls, xlsx, zip.';
            }

            if ((int)$_FILES['fichier']['size'] > MAX_FILE_SIZE) {
                $errors[] = 'Le fichier dépasse la taille maximale autorisée.';
            }
        }
    }

    if (empty($errors)) {
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0777, true);
        }

        $originalName = $_FILES['fichier']['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $generatedName = generate_filename($originalName);
        $destinationFull = UPLOAD_DIR . $generatedName;
        $relativePath = 'uploads/documents/' . $generatedName;

        if (!move_uploaded_file($_FILES['fichier']['tmp_name'], $destinationFull)) {
            $errors[] = 'Impossible d’enregistrer le fichier sur le serveur.';
        } else {
            $user = current_user();

            $stmt = $pdo->prepare("
                INSERT INTO document (
                    titre,
                    type,
                    description,
                    fichier_nom_original,
                    fichier_chemin,
                    extension,
                    taille,
                    annee_universitaire,
                    is_published,
                    module_id,
                    uploaded_by
                ) VALUES (
                    :titre,
                    :type,
                    :description,
                    :fichier_nom_original,
                    :fichier_chemin,
                    :extension,
                    :taille,
                    :annee_universitaire,
                    :is_published,
                    :module_id,
                    :uploaded_by
                )
            ");

            $stmt->execute([
                ':titre' => $titre,
                ':type' => $type,
                ':description' => $description !== '' ? $description : null,
                ':fichier_nom_original' => $originalName,
                ':fichier_chemin' => $relativePath,
                ':extension' => $extension ?: null,
                ':taille' => (int)$_FILES['fichier']['size'],
                ':annee_universitaire' => $annee !== '' ? $annee : null,
                ':is_published' => $isPublished,
                ':module_id' => $moduleId,
                ':uploaded_by' => $user['id'] ?? null,
            ]);

            redirect('admin/documents/index.php?success=created');
        }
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
            <a href="<?= url('admin/documents/index.php') ?>" class="active">Documents</a>
            <a href="<?= url('admin/users/index.php') ?>">Utilisateurs</a>
            <a href="<?= url('admin/logout.php') ?>" class="danger-link">Déconnexion</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar admin-topbar-row">
            <div>
                <h1>Ajouter un document</h1>
                <p>Ajoutez un cours, TD ou TP avec son fichier associé.</p>
            </div>

            <a href="<?= url('admin/documents/index.php') ?>" class="btn btn-outline">Retour</a>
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
            <form method="post" enctype="multipart/form-data" class="admin-form-grid">
                <?= csrf_input() ?>
                <div class="form-group">
                    <label for="titre">Titre</label>
                    <input type="text" id="titre" name="titre" value="<?= e($titre) ?>" required>
                </div>

                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type" required>
                        <option value="">Sélectionner</option>
                        <option value="cours" <?= $type === 'cours' ? 'selected' : '' ?>>Cours</option>
                        <option value="td" <?= $type === 'td' ? 'selected' : '' ?>>TD</option>
                        <option value="tp" <?= $type === 'tp' ? 'selected' : '' ?>>TP</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="annee_universitaire">Année universitaire</label>
                    <input type="text" id="annee_universitaire" name="annee_universitaire" value="<?= e($annee) ?>" placeholder="Ex: 2025/2026">
                </div>

                <div class="form-group">
                    <label for="module_id">Module</label>
                    <select id="module_id" name="module_id" required>
                        <option value="0">Sélectionner un module</option>
                        <?php foreach ($modules as $module): ?>
                            <option value="<?= (int)$module['id'] ?>" <?= $moduleId === (int)$module['id'] ? 'selected' : '' ?>>
                                <?= e($module['filiere_nom']) ?> - <?= e($module['semestre_nom']) ?> - <?= e($module['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group full-col">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= e($description) ?></textarea>
                </div>

                <div class="form-group full-col">
                    <label for="fichier">Fichier</label>
                    <input type="file" id="fichier" name="fichier" required>
                    <small>Formats acceptés : pdf, doc, docx, ppt, pptx, xls, xlsx, zip</small>
                </div>

                <div class="form-group full-col admin-checkbox-wrap">
                    <label class="admin-checkbox">
                        <input type="checkbox" name="is_published" value="1" <?= $isPublished === 1 ? 'checked' : '' ?>>
                        <span>Publier immédiatement</span>
                    </label>
                </div>

                <div class="form-actions full-col">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="<?= url('admin/documents/index.php') ?>" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </section>
    </main>
</div>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
