<?php
declare(strict_types=1);

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= url() ?>" class="brand">
            <img src="<?= url('assets/logo/estm-logo.png') ?>" alt="Logo EST Meknès" class="brand-logo">
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="<?= url() ?>" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Accueil</a>
            <a href="<?= url('filieres.php') ?>" class="<?= in_array($currentPage, ['filieres.php', 'filiere.php'], true) ? 'active' : '' ?>">Filières</a>
            <a href="<?= url('modules.php') ?>" class="<?= in_array($currentPage, ['modules.php', 'module.php'], true) ? 'active' : '' ?>">Modules</a>
            <a href="<?= url('documents.php') ?>" class="<?= in_array($currentPage, ['documents.php', 'document.php'], true) ? 'active' : '' ?>">Documents</a>

            <button type="button" class="nav-search-btn" id="openSearchOverlay">
                <i class="bi bi-search"></i>
                <span>Recherche</span>
            </button>

            <a href="<?= url('admin/login.php') ?>" class="btn btn-outline">Admin</a>
        </nav>
    </div>
</header>