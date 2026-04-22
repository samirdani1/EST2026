document.addEventListener('DOMContentLoaded', function () {
    const dangerLinks = document.querySelectorAll('.btn-danger-outline');

    dangerLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const ok = confirm('Confirmer cette action ?');
            if (!ok) {
                e.preventDefault();
            }
        });
    });
});