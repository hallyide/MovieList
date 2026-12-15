(() => {
	const root = document.documentElement;
	const savedTheme = window.localStorage.getItem('cosmetigest-theme');

	if (savedTheme === 'dark') {
		root.setAttribute('data-theme', 'dark');
	}

	document.addEventListener('click', (event) => {
		const toggle = event.target.closest('[data-theme-toggle]');
		if (!toggle) {
			return;
		}

		const isDark = root.getAttribute('data-theme') === 'dark';
		if (isDark) {
			root.removeAttribute('data-theme');
			window.localStorage.setItem('cosmetigest-theme', 'light');
		} else {
			root.setAttribute('data-theme', 'dark');
			window.localStorage.setItem('cosmetigest-theme', 'dark');
		}
	});

	document.querySelectorAll('form[data-loading]').forEach((form) => {
		form.addEventListener('submit', () => {
			form.classList.add('is-loading');
			const submit = form.querySelector('button[type="submit"]');
			if (submit) {
				submit.disabled = true;
			}
		});
	});

	document.addEventListener('click', (event) => {
		const menuToggle = event.target.closest('[data-toggle-menu]');
		if (menuToggle) {
			document.body.classList.toggle('sidebar-open');
			return;
		}

		const dialogOpener = event.target.closest('[data-dialog]');
		if (dialogOpener) {
			const dialog = document.getElementById(dialogOpener.getAttribute('data-dialog'));
			if (dialog && typeof dialog.showModal === 'function') {
				dialog.showModal();
			}
			return;
		}

		const dialogCloser = event.target.closest('[data-close]');
		if (dialogCloser) {
			const dialog = dialogCloser.closest('dialog');
			if (dialog) {
				dialog.close();
			}
			return;
		}

		const dismissBtn = event.target.closest('[data-dismiss]');
		if (dismissBtn) {
			const alert = dismissBtn.closest('[data-dismissible]');
			if (alert) {
				alert.remove();
			}
		}
	});
})();
