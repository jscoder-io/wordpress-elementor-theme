/**
 * Firman Dev — Accessible Navigation & Scroll Behavior (Vanilla ES6+)
 *
 * @package FirmanDev
 * @since   1.0.0
 */

(() => {
	const header = document.getElementById('site-header');
	const menuToggle = document.getElementById('firman-menu-toggle');
	const primaryNav = document.getElementById('primary-navigation');

	if (header) {
		const syncScrollState = () => {
			header.classList.toggle('is-scrolled', window.scrollY > 18);
		};

		syncScrollState();
		window.addEventListener('scroll', syncScrollState, { passive: true });
	}

	if (menuToggle && primaryNav) {
		const setMenuState = (open) => {
			menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			primaryNav.classList.toggle('is-open', open);
		};

		menuToggle.addEventListener('click', () => {
			const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
			setMenuState(!isOpen);
		});

		primaryNav.querySelectorAll('a').forEach((link) => {
			link.addEventListener('click', () => {
				if (window.innerWidth <= 860) {
					setMenuState(false);
				}
			});
		});

		document.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
				setMenuState(false);
				menuToggle.focus();
			}
		});

		document.addEventListener('click', (event) => {
			if (menuToggle.getAttribute('aria-expanded') !== 'true') {
				return;
			}
			const target = event.target;
			if (target instanceof Node && !primaryNav.contains(target) && !menuToggle.contains(target)) {
				setMenuState(false);
			}
		});
	}

	// Highlight active anchor link on scroll
	const navLinks = Array.from(document.querySelectorAll('.firman-nav-list a[href*="#"]'));
	const sectionMap = new Map();

	navLinks.forEach((link) => {
		const href = link.getAttribute('href') || '';
		const hashIndex = href.indexOf('#');
		if (hashIndex === -1) {
			return;
		}
		const id = href.slice(hashIndex + 1);
		if (!id) {
			return;
		}
		const section = document.getElementById(id);
		if (section) {
			sectionMap.set(section, link);
		}
	});

	if (sectionMap.size > 0 && 'IntersectionObserver' in window) {
		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (!entry.isIntersecting) {
						return;
					}
					navLinks.forEach((item) => item.classList.remove('is-active'));
					const activeLink = sectionMap.get(entry.target);
					if (activeLink) {
						activeLink.classList.add('is-active');
					}
				});
			},
			{
				rootMargin: '-35% 0px -55% 0px',
				threshold: 0,
			}
		);

		sectionMap.forEach((_link, section) => observer.observe(section));
	}
})();
