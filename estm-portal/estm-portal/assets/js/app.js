document.documentElement.classList.add('js');

let preloaderIsHidden = false;
let preloaderCleanupTimer = null;

function setPreloaderLock(locked) {
    if (!document.body) return;

    document.body.classList.toggle('preloader-lock', locked);
}

window.addEventListener('DOMContentLoaded', () => {
    setPreloaderLock(true);
});

function hidePreloader() {
    if (preloaderIsHidden) {
        setPreloaderLock(false);
        return;
    }

    const preloader = document.getElementById('sitePreloader');
    preloaderIsHidden = true;

    if (preloaderCleanupTimer !== null) {
        clearTimeout(preloaderCleanupTimer);
    }

    if (preloader) {
        preloader.classList.add('is-hidden');

        preloaderCleanupTimer = window.setTimeout(() => {
            if (preloader.parentNode) {
                preloader.remove();
            }
            setPreloaderLock(false);
        }, 500);
    } else {
        setPreloaderLock(false);
    }
}

window.addEventListener('load', hidePreloader);
window.addEventListener('error', hidePreloader);
window.addEventListener('pageshow', hidePreloader);
window.setTimeout(hidePreloader, 1800);

const navToggle = document.getElementById('navToggle');
const mainNav = document.getElementById('mainNav');

if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
        mainNav.classList.toggle('show');
    });

    const navLinks = mainNav.querySelectorAll('a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 992) {
                mainNav.classList.remove('show');
            }
        });
    });
}

const revealItems = document.querySelectorAll('[data-reveal]');

if (revealItems.length > 0) {
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                entry.target.style.setProperty('--reveal-delay', `${index * 40}ms`);
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12
    });

    revealItems.forEach(item => {
        item.classList.add('reveal-ready');
        revealObserver.observe(item);
    });
}

const header = document.querySelector('.site-header');

if (header) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 12) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    });
}

const searchOverlay = document.getElementById('searchOverlay');
const openSearchOverlay = document.getElementById('openSearchOverlay');
const openSearchOverlayFromHero = document.getElementById('openSearchOverlayFromHero');
const openSearchOverlayFromQuickLink = document.getElementById('openSearchOverlayFromQuickLink');
const homepageSearchInput = document.getElementById('homepage-search-box-input');

const closeSearchOverlay = document.getElementById('closeSearchOverlay');
const closeSearchOverlayBtn = document.getElementById('closeSearchOverlayBtn');
const instantSearchInput = document.getElementById('instantSearchInput');
const instantSearchResults = document.getElementById('instantSearchResults');
const instantSearchStatus = document.getElementById('instantSearchStatus');

let searchTimer = null;

function openOverlay(prefill = '') {
    if (!searchOverlay) return;

    searchOverlay.classList.add('is-open');
    searchOverlay.setAttribute('aria-hidden', 'false');

    setTimeout(() => {
        if (instantSearchInput) {
            instantSearchInput.focus();

            if (prefill && prefill.trim()) {
                instantSearchInput.value = prefill;
                performInstantSearch(prefill);
            }
        }
    }, 100);
}

function closeOverlay() {
    if (!searchOverlay) return;

    searchOverlay.classList.remove('is-open');
    searchOverlay.setAttribute('aria-hidden', 'true');
}

if (openSearchOverlay) {
    openSearchOverlay.addEventListener('click', () => openOverlay());
}

if (openSearchOverlayFromHero) {
    openSearchOverlayFromHero.addEventListener('click', () => {
        const value = homepageSearchInput ? homepageSearchInput.value : '';
        openOverlay(value);
    });
}

if (openSearchOverlayFromQuickLink) {
    openSearchOverlayFromQuickLink.addEventListener('click', () => openOverlay());
}

if (homepageSearchInput) {
    homepageSearchInput.addEventListener('click', () => openOverlay());
}

if (closeSearchOverlay) {
    closeSearchOverlay.addEventListener('click', closeOverlay);
}

if (closeSearchOverlayBtn) {
    closeSearchOverlayBtn.addEventListener('click', closeOverlay);
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeOverlay();
    }
});

if (instantSearchInput) {
    instantSearchInput.addEventListener('input', () => {
        const value = instantSearchInput.value;

        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            performInstantSearch(value);
        }, 250);
    });
}

function renderSearchGroup(title, items, renderItem) {
    if (!items || items.length === 0) return '';

    return `
        <div class="search-group">
            <h4>${title}</h4>
            <div class="search-group-list">
                ${items.map(renderItem).join('')}
            </div>
        </div>
    `;
}

function renderResults(data) {
    if (!instantSearchResults || !instantSearchStatus) return;

    const filieresHtml = renderSearchGroup('Filières', data.filieres, item => `
        <a href="filiere.php?id=${item.id}" class="search-result-item">
            <strong><i class="bi bi-mortarboard"></i>${item.nom}</strong>
            <span>${item.description ?? 'Filière académique'}</span>
        </a>
    `);

    const modulesHtml = renderSearchGroup('Modules', data.modules, item => `
        <a href="module.php?id=${item.id}" class="search-result-item">
            <strong><i class="bi bi-journal-bookmark"></i>${item.nom}</strong>
            <span>${item.filiere_nom} - S${item.semestre_ordre}${item.code ? ' - ' + item.code : ''}</span>
        </a>
    `);

    const documentsHtml = renderSearchGroup('Documents', data.documents, item => `
        <a href="document.php?id=${item.id}" class="search-result-item">
            <strong><i class="bi bi-file-earmark-text"></i>${item.titre}</strong>
            <span>${item.type.toUpperCase()} - ${item.module_nom} - ${item.filiere_nom}</span>
        </a>
    `);

    instantSearchResults.innerHTML = filieresHtml + modulesHtml + documentsHtml;

    if (!filieresHtml && !modulesHtml && !documentsHtml) {
        instantSearchStatus.textContent = 'Aucun résultat trouvé.';
    } else {
        instantSearchStatus.textContent = 'Résultats trouvés.';
    }
}

async function performInstantSearch(query) {
    if (!instantSearchResults || !instantSearchStatus) return;

    const cleanedQuery = query.trim();

    if (cleanedQuery.length < 2) {
        instantSearchResults.innerHTML = '';
        instantSearchStatus.textContent = 'Tapez au moins 2 caractères.';
        return;
    }

    instantSearchStatus.textContent = 'Recherche en cours...';

    try {
        const apiUrl = `${window.location.origin}/estm-portal/search_api.php?q=${encodeURIComponent(cleanedQuery)}`;

        const response = await fetch(apiUrl, {
            method: 'GET',
            headers: {
                Accept: 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        renderResults(data);
    } catch (error) {
        console.error('Instant search error:', error);
        instantSearchStatus.textContent = 'Erreur pendant la recherche.';
        instantSearchResults.innerHTML = '';
    }
}

const devCards = document.querySelectorAll('.estm-dev-card');
const devOverlay = document.getElementById('devOverlay');
const closeDevOverlay = document.getElementById('closeDevOverlay');
const closeDevOverlayBtn = document.getElementById('closeDevOverlayBtn');

const devOverlayImage = document.getElementById('devOverlayImage');
const devOverlayName = document.getElementById('devOverlayName');
const devOverlayRole = document.getElementById('devOverlayRole');
const devOverlayAcademic = document.getElementById('devOverlayAcademic');
const devOverlayPersonal = document.getElementById('devOverlayPersonal');
const devOverlayPhone = document.getElementById('devOverlayPhone');
const devOverlayLinkedin = document.getElementById('devOverlayLinkedin');

function openDevOverlay(card) {
    if (!devOverlay || !card) return;

    const img = card.querySelector('.estm-dev-card__avatar');

    if (devOverlayImage && img) {
        devOverlayImage.src = img.src;
        devOverlayImage.alt = img.alt;
    }

    if (devOverlayName) devOverlayName.textContent = card.dataset.devName || 'Développeur';
    if (devOverlayRole) devOverlayRole.textContent = card.dataset.devRole || 'Profil';
    if (devOverlayAcademic) devOverlayAcademic.textContent = card.dataset.devAcademic || '-';
    if (devOverlayPersonal) devOverlayPersonal.textContent = card.dataset.devPersonal || '-';
    if (devOverlayPhone) devOverlayPhone.textContent = card.dataset.devPhone || '-';
    if (devOverlayLinkedin) devOverlayLinkedin.href = card.dataset.devLinkedin || '#';

    devOverlay.classList.add('is-open');
    devOverlay.setAttribute('aria-hidden', 'false');
}

function closeDevOverlayFn() {
    if (!devOverlay) return;

    devOverlay.classList.remove('is-open');
    devOverlay.setAttribute('aria-hidden', 'true');
}

if (devCards.length > 0) {
    devCards.forEach(card => {
        card.addEventListener('click', (e) => {
            const clickedLink = e.target.closest('a');
            if (clickedLink) return;
            openDevOverlay(card);
        });
    });
}

if (closeDevOverlay) {
    closeDevOverlay.addEventListener('click', closeDevOverlayFn);
}

if (closeDevOverlayBtn) {
    closeDevOverlayBtn.addEventListener('click', closeDevOverlayFn);
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeDevOverlayFn();
    }
});
