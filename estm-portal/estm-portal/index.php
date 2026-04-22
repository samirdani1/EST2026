<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Accueil - ' . APP_NAME;

$filieres = $pdo->query("
    SELECT *
    FROM filiere
    ORDER BY nom ASC
    LIMIT 8
")->fetchAll();

$documentsCount = (int)$pdo->query("
    SELECT COUNT(*)
    FROM document
    WHERE is_published = 1
")->fetchColumn();

$modulesCount = (int)$pdo->query("
    SELECT COUNT(*)
    FROM module
")->fetchColumn();

$filieresCount = (int)$pdo->query("
    SELECT COUNT(*)
    FROM filiere
")->fetchColumn();

$coursCount = (int)$pdo->query("
    SELECT COUNT(*)
    FROM document
    WHERE is_published = 1 AND type = 'cours'
")->fetchColumn();

$tdCount = (int)$pdo->query("
    SELECT COUNT(*)
    FROM document
    WHERE is_published = 1 AND type = 'td'
")->fetchColumn();

$tpCount = (int)$pdo->query("
    SELECT COUNT(*)
    FROM document
    WHERE is_published = 1 AND type = 'tp'
")->fetchColumn();

$latestModules = $pdo->query("
    SELECT
        m.id,
        m.nom,
        m.code,
        f.nom AS filiere_nom,
        s.ordre AS semestre_ordre
    FROM module m
    INNER JOIN filiere f ON f.id = m.filiere_id
    INNER JOIN semestre s ON s.id = m.semestre_id
    ORDER BY m.created_at DESC
    LIMIT 6
")->fetchAll();

$latestDocuments = $pdo->query("
    SELECT
        d.id,
        d.titre,
        d.type,
        d.extension,
        d.created_at,
        m.nom AS module_nom,
        f.nom AS filiere_nom
    FROM document d
    INNER JOIN module m ON m.id = d.module_id
    INNER JOIN filiere f ON f.id = m.filiere_id
    WHERE d.is_published = 1
    ORDER BY d.created_at DESC
    LIMIT 6
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="hero hero-home">
    <div class="container hero-grid hero-grid-home reveal-ready" data-reveal>
        <div class="hero-copy">
            <div class="home-hero-copy">
                <span class="home-hero-kicker">Plateforme académique EST Meknès</span>
                <h1 class="home-hero-title">Trouvez rapidement vos cours, TD et TP</h1>
                <p class="home-hero-text">
                    Explorez les ressources pédagogiques de l’EST Meknès par filière,
                    module, semestre ou type de document dans un portail moderne et structuré.
                </p>
            </div>

            <div class="hero-actions">
                <button type="button" class="btn btn-primary" id="openSearchOverlayFromHero">
                    <i class="bi bi-search"></i>
                    <span>Recherche rapide</span>
                </button>
                <a href="<?= url('documents.php') ?>" class="btn btn-outline">
                    <i class="bi bi-folder2-open"></i>
                    <span>Explorer les documents</span>
                </a>
            </div>

            <div class="hero-pill-row">
                <a href="<?= url('filieres.php') ?>" class="hero-pill">
                    <i class="bi bi-mortarboard"></i>
                    <span>Filières</span>
                    <strong><?= $filieresCount ?></strong>
                </a>
                <a href="<?= url('modules.php') ?>" class="hero-pill">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Modules</span>
                    <strong><?= $modulesCount ?></strong>
                </a>
                <a href="<?= url('documents.php') ?>" class="hero-pill">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Documents</span>
                    <strong><?= $documentsCount ?></strong>
                </a>
            </div>
        </div>

        <div class="hero-showcase">
            <div class="hero-card hero-card-showcase floating-card">
                <div class="hero-card-topline">
                    <div class="hero-logo-shell">
                        <img src="<?= url('assets/logo/estm-logo.png') ?>" alt="Logo EST Meknès" class="hero-logo-mark">
                    </div>
                    <div>
                        <span class="hero-card-label">Vue d’ensemble</span>
                        <h3>Des ressources classées intelligemment</h3>
                        <p class="hero-card-intro">Par filière, semestre, module et type de contenu.</p>
                    </div>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat">
                        <span>Cours publiés</span>
                        <strong><?= $coursCount ?></strong>
                    </div>
                    <div class="hero-stat">
                        <span>TD disponibles</span>
                        <strong><?= $tdCount ?></strong>
                    </div>
                    <div class="hero-stat">
                        <span>TP accessibles</span>
                        <strong><?= $tpCount ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section reveal-ready" data-reveal>
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Explorer par type de ressource</h2>
                <p>Accédez directement au format de contenu recherché.</p>
            </div>
        </div>

        <div class="quick-links quick-links-4">
            <a href="<?= url('documents.php?type=cours') ?>" class="quick-link">
                <strong><i class="bi bi-easel"></i> Cours</strong>
                <span>Supports de cours organisés par filière et module.</span>
            </a>

            <a href="<?= url('documents.php?type=td') ?>" class="quick-link">
                <strong><i class="bi bi-pencil-square"></i> TD</strong>
                <span>Travaux dirigés disponibles pour vos modules.</span>
            </a>

            <a href="<?= url('documents.php?type=tp') ?>" class="quick-link">
                <strong><i class="bi bi-pc-display"></i> TP</strong>
                <span>Travaux pratiques et contenus techniques associés.</span>
            </a>

            <button type="button" class="quick-link quick-link-button" id="openSearchOverlayFromQuickLink">
                <strong><i class="bi bi-search"></i> Recherche globale</strong>
                <span>Rechercher un module, une filière ou un document.</span>
            </button>
    </div>
</section>

<section class="section section-home-muted reveal-ready" data-reveal>
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Découvrir par filière</h2>
                <p>Commencez par votre parcours académique.</p>
            </div>
            <a href="<?= url('filieres.php') ?>" class="btn btn-outline">Toutes les filières</a>
        </div>

        <?php if (!empty($filieres)): ?>
            <div class="grid grid-3">
                <?php foreach ($filieres as $filiere): ?>
                    <article class="card">
                        <h3>
                            <a href="<?= url('filiere.php?id=' . (int)$filiere['id']) ?>" class="card-title-link">
                                <?= e($filiere['nom']) ?>
                            </a>
                        </h3>
                        <p><?= e($filiere['description'] ?: 'Description non disponible.') ?></p>
                        <div class="card-actions">
                            <a href="<?= url('filiere.php?id=' . (int)$filiere['id']) ?>" class="btn btn-primary">Explorer</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Aucune filière disponible</h3>
                <p>Ajoutez des filières depuis l’administration pour enrichir le portail.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section reveal-ready" data-reveal>
    <div class="container">
        <div class="home-feature-grid">
            <div class="card">
                <div class="section-head section-head-compact">
                    <div>
                        <h2>Derniers modules</h2>
                        <p>Modules récemment ajoutés au portail.</p>
                    </div>
                    <a href="<?= url('modules.php') ?>" class="btn btn-outline">Tous les modules</a>
                </div>

                <?php if (!empty($latestModules)): ?>
                    <div class="grid grid-2">
                        <?php foreach ($latestModules as $module): ?>
                            <article class="card module-card">
                                <div class="module-card-top">
                                    <span class="badge"><?= e($module['filiere_nom']) ?></span>
                                    <span class="module-code"><?= e($module['code'] ?: 'Sans code') ?></span>
                                </div>

                                <h3><?= e($module['nom']) ?></h3>

                                <div class="module-meta-list">
                                    <div><strong>Semestre :</strong> S<?= (int)$module['semestre_ordre'] ?></div>
                                </div>

                                <div class="document-actions">
                                    <a href="<?= url('module.php?id=' . (int)$module['id']) ?>" class="btn btn-primary">Voir le module</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>Aucun module disponible</h3>
                        <p>Ajoutez des modules depuis l’administration pour alimenter le portail.</p>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="card home-visual-panel">
                <h3>Comment utiliser la plateforme</h3>

                <div class="home-visual-stack">
                    <div class="home-visual-step">
                        <strong>1</strong>
                        <div>
                            <span>Choisir une filière</span>
                            <p>Sélectionnez votre parcours académique.</p>
                        </div>
                    </div>

                    <div class="home-visual-step">
                        <strong>2</strong>
                        <div>
                            <span>Explorer les modules</span>
                            <p>Retrouvez rapidement les contenus par semestre.</p>
                        </div>
                    </div>

                    <div class="home-visual-step">
                        <strong>3</strong>
                        <div>
                            <span>Ouvrir les ressources</span>
                            <p>Consultez les cours, TD et TP disponibles.</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section reveal-ready" data-reveal>
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Nouveautés publiées</h2>
                <p>Les derniers documents mis à disposition sur la plateforme.</p>
            </div>
            <a href="<?= url('documents.php') ?>" class="btn btn-outline">Tous les documents</a>
        </div>

        <?php if (!empty($latestDocuments)): ?>
            <div class="documents-grid">
                <?php foreach ($latestDocuments as $doc): ?>
                    <article class="document-card home-surface-card">
                        <div class="document-card-top">
                            <span class="badge badge-type"><?= strtoupper(e($doc['type'])) ?></span>
                            <span class="document-ext"><?= strtoupper(e($doc['extension'] ?: 'DOC')) ?></span>
                        </div>

                        <h3><?= e($doc['titre']) ?></h3>

                        <div class="document-meta">
                            <div><strong>Module :</strong> <?= e($doc['module_nom']) ?></div>
                            <div class="home-meta-filiere"><strong>Filière :</strong> <?= e($doc['filiere_nom']) ?></div>
                            <div><strong>Ajouté le :</strong> <?= e(date('d/m/Y', strtotime($doc['created_at']))) ?></div>
                        </div>

                        <div class="document-actions">
                            <a href="<?= url('document.php?id=' . (int)$doc['id']) ?>" class="btn btn-outline">Détails</a>
                            <a href="<?= url('download.php?id=' . (int)$doc['id']) ?>" class="btn btn-primary">Télécharger</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Aucun document publié</h3>
                <p>Ajoutez et publiez des documents depuis l’administration.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-home-muted reveal-ready" data-reveal>
    <div class="container">
        <div class="home-feature-grid home-about-grid">
            <div class="card home-about-visual">
                <div class="home-about-logo-shell">
                    <img src="<?= url('assets/logo/estm-logo.png') ?>" alt="Logo EST Meknès" class="home-about-logo">
                </div>

                <div class="home-feature-list">
                    <div class="home-feature-item">
    <strong><i class="bi bi-collection"></i> Centralisé</strong>
    <span>Une seule plateforme pour les ressources pédagogiques.</span>
</div>
<div class="home-feature-item">
    <strong><i class="bi bi-diagram-3"></i> Organisé</strong>
    <span>Classement par filière, semestre, module et type.</span>
</div>
<div class="home-feature-item">
    <strong><i class="bi bi-phone"></i> Accessible</strong>
    <span>Navigation simple, claire et responsive.</span>
</div>
                </div>
            </div>

            <div class="card home-about-copy">
                <div class="section-head section-head-compact">
                    <div>
                        <h2>À propos du portail</h2>
                        <p>Une expérience de découverte plus claire, adaptée au contexte EST Meknès.</p>
                    </div>
                </div>

                <p>
                    Ce portail met en avant la recherche, l’exploration par filière
                    et l’accès rapide aux ressources académiques les plus utiles
                    pour les étudiants de l’EST Meknès.
                </p>

                <div class="contact-list home-contact-list">
                    <div class="contact-item">
                        <span>Email</span>
                        <strong><?= e(ESTM_EMAIL) ?></strong>
                    </div>
                    <div class="contact-item">
                        <span>Téléphone 1</span>
                        <strong><?= e(ESTM_PHONE_1) ?></strong>
                    </div>
                    <div class="contact-item">
                        <span>Téléphone 2</span>
                        <strong><?= e(ESTM_PHONE_2) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>