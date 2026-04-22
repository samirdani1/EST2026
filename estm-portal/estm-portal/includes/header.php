<?php
declare(strict_types=1);

if (!isset($pageTitle)) {
    $pageTitle = APP_NAME;
}

$isAdminPage = str_contains($_SERVER['PHP_SELF'], '/admin/');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0d3b66">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="Plateforme de gestion des cours, TD et TP de l'EST Meknès">
    <link rel="stylesheet" href="<?= url('assets/css/variables.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/footer-dev.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
    <?php if ($isAdminPage): ?>
        <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div id="sitePreloader" class="site-preloader" aria-hidden="true">
    <div class="site-preloader-inner">
        <div class="site-preloader-spinner"></div>
        <p class="site-preloader-text">Chargement ...</p>
    </div>
</div>
