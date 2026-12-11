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
})();
