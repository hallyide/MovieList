document.addEventListener('DOMContentLoaded', () => {
    // Menu mobile
    const sidebar = document.getElementById('sidebar');
    document.querySelectorAll('[data-toggle-menu]').forEach(btn =>
        btn.addEventListener('click', () => sidebar && sidebar.classList.toggle('open'))
    );

    // Ouverture des fenêtres de confirmation
    document.querySelectorAll('[data-dialog]').forEach(btn =>
        btn.addEventListener('click', () => {
            const dialog = document.getElementById(btn.dataset.dialog);
            if (dialog) dialog.showModal();
        })
    );

    // Fermeture des fenêtres de confirmation
    document.querySelectorAll('dialog [data-close]').forEach(btn =>
        btn.addEventListener('click', () => btn.closest('dialog').close())
    );
    document.querySelectorAll('dialog').forEach(dialog =>
        dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); })
    );

    // Fermeture des alertes
    document.querySelectorAll('[data-dismiss]').forEach(btn =>
        btn.addEventListener('click', () => btn.closest('.alert').remove())
    );

    // Indicateur de chargement sur les formulaires
    document.querySelectorAll('form[data-loading]').forEach(form =>
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.classList.add('loading');
                setTimeout(() => (btn.disabled = true), 0); // laisse partir le formulaire
            }
        })
    );
});