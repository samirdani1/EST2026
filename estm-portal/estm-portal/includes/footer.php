<?php
declare(strict_types=1);
?>
<footer class="estm-dev-footer">
    <div class="container estm-dev-footer__grid">
        <section class="estm-dev-footer__col">
            <div class="estm-dev-footer__titleRow">
                <img src="<?= url('assets/logo/estm-logo.png') ?>" alt="Logo EST Meknès" class="estm-dev-footer__logo">
                <h3>Développer par :</h3>
            </div>

            <article class="estm-dev-card"
                     data-dev-name="Ourida Abdelwahed"
                     data-dev-role="Développeur web"
                     data-dev-academic="abdelwahed.ourida1@usms.ac.ma"
                     data-dev-personal="ouridaabdelwahed@gmail.com"
                     data-dev-phone="06 74 95 94 42"
                     data-dev-linkedin="https://www.linkedin.com/in/ourida-abdelwahed-a92956370/">
                <a href="https://www.linkedin.com/in/ourida-abdelwahed-a92956370/" target="_blank" rel="noopener" class="estm-dev-card__avatarLink">
                    <img src="<?= url('assets/images/ourida.png') ?>" alt="Ourida Abdelwahed" class="estm-dev-card__avatar">
                </a>

                <div class="estm-dev-card__content">
                    <a href="https://www.linkedin.com/in/ourida-abdelwahed-a92956370/" target="_blank" rel="noopener" class="estm-dev-card__name">
                        Ourida Abdelwahed
                    </a>

                    <div class="estm-dev-card__infos">
                        <span class="estm-dev-card__contactTitle">contact :</span>
                        <p>Académique : abdelwahed.ourida1@usms.ac.ma</p>
                        <p>Personnel : ouridaabdelwahed@gmail.com</p>
                        <p>tel : 06 74 95 94 42</p>
                    </div>
                </div>
            </article>

            <article class="estm-dev-card"
                     data-dev-name="Samir Dani"
                     data-dev-role="Développeur web"
                     data-dev-academic="sa.dani@edu.umi.ac.ma"
                     data-dev-personal="samirdani237@gmail.com"
                     data-dev-phone="06 00 00 00 00"
                     data-dev-linkedin="https://www.linkedin.com/in/samirdani/">
                <a href="https://www.linkedin.com/in/samirdani/" target="_blank" rel="noopener" class="estm-dev-card__avatarLink">
                    <img src="<?= url('assets/images/dani.jpeg') ?>" alt="Samir Dani" class="estm-dev-card__avatar">
                </a>

                <div class="estm-dev-card__content">
                    <a href="https://www.linkedin.com/in/samirdani/" target="_blank" rel="noopener" class="estm-dev-card__name">
                        Samir Dani
                    </a>

                    <div class="estm-dev-card__infos">
                        <span class="estm-dev-card__contactTitle">contact :</span>
                        <p>Académique : sa.dani@edu.umi.ac.ma</p>
                        <p>Personnel : samirdani237@gmail.com</p>
                        <p>tel : 06 76 80 17 07</p>
                    </div>
                </div>
            </article>
        </section>

        <div class="estm-dev-footer__divider"></div>

        <section class="estm-dev-footer__col">
            <h4>Navigation</h4>
            <ul class="estm-dev-footer__links">
                <li><a href="<?= url() ?>">Accueil</a></li>
                <li><a href="<?= url('filieres.php') ?>">Filières</a></li>
                <li><a href="<?= url('modules.php') ?>">Modules</a></li>
                <li><a href="<?= url('documents.php') ?>">Documents</a></li>
                <li><a href="<?= url('contact.php') ?>">Contact</a></li>
            </ul>
        </section>

        <div class="estm-dev-footer__divider"></div>

        <section class="estm-dev-footer__col">
            <h4>Contact</h4>
            <ul class="estm-dev-footer__links">
                <li>Email : <a href="mailto:<?= e(ESTM_EMAIL) ?>"><?= e(ESTM_EMAIL) ?></a></li>
                <li>Tél 1 : <a href="tel:<?= e(ESTM_PHONE_1) ?>"><?= e(ESTM_PHONE_1) ?></a></li>
                <li>Tél 2 : <a href="tel:<?= e(ESTM_PHONE_2) ?>"><?= e(ESTM_PHONE_2) ?></a></li>
            </ul>
        </section>
    </div>

    <div class="estm-dev-footer__bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> - Tous droits réservés.</p>
        </div>
    </div>
</footer>

<div class="estm-dev-overlay" id="devOverlay" aria-hidden="true">
    <div class="estm-dev-overlay__backdrop" id="closeDevOverlay"></div>

    <div class="estm-dev-overlay__panel">
        <button type="button" class="estm-dev-overlay__close" id="closeDevOverlayBtn" aria-label="Fermer">×</button>

        <div class="estm-dev-overlay__body">
            <div class="estm-dev-overlay__header">
                <img src="" alt="" id="devOverlayImage" class="estm-dev-overlay__avatar">
                <div>
                    <h3 id="devOverlayName">Développeur</h3>
                    <p id="devOverlayRole">Etudiant data engineering and Ai</p>
                </div>
            </div>

            <div class="estm-dev-overlay__info">
                <p><strong>Académique :</strong> <span id="devOverlayAcademic"></span></p>
                <p><strong>Personnel :</strong> <span id="devOverlayPersonal"></span></p>
                <p><strong>Téléphone :</strong> <span id="devOverlayPhone"></span></p>
            </div>

            <div class="estm-dev-overlay__actions">
                <a href="#" target="_blank" rel="noopener" id="devOverlayLinkedin" class="btn btn-primary">
                    <i class="bi bi-linkedin"></i>
                    <span>Voir LinkedIn</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="search-overlay" id="searchOverlay" aria-hidden="true">
    <div class="search-overlay-backdrop" id="closeSearchOverlay"></div>

    <div class="search-overlay-panel">
        <div class="search-overlay-head">
            <h3>
                <i class="bi bi-search"></i>
                Recherche</h3>
            <button type="button" class="search-overlay-close" id="closeSearchOverlayBtn" aria-label="Fermer">×</button>
        </div>

        <div class="search-overlay-body">
            <div class="search-overlay-form">
                <input
                    type="text"
                    id="instantSearchInput"
                    class="search-overlay-input"
                    placeholder="Rechercher une filière, un module, un document..."
                    autocomplete="off"
                >
            </div>

            <div id="instantSearchStatus" class="search-overlay-status">
                Commencez à taper pour rechercher.
            </div>

            <div id="instantSearchResults" class="search-overlay-results"></div>
        </div>
    </div>
</div>

<script src="<?= url('assets/js/app.js') ?>"></script>
<script src="<?= url('assets/js/admin.js') ?>"></script>
</body>
</html>