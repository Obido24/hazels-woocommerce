(() => {
  const menuButton = document.querySelector('#menu-toggle');
  const navigation = document.querySelector('#main-nav');
  const searchButton = document.querySelector('.search-button');
  const searchPanel = document.querySelector('#header-search');
  const backToTop = document.querySelector('#back-to-top');
	const filterButton = document.querySelector('#filter-toggle');
	const closeFilters = document.querySelector('#close-filters');
	const filterSidebar = document.querySelector('#shop-sidebar');

  menuButton?.addEventListener('click', () => {
    const open = navigation?.classList.toggle('open') || false;
    menuButton.setAttribute('aria-expanded', String(open));
  });

  searchButton?.addEventListener('click', () => {
    if (!searchPanel) return;
    const open = searchPanel.hidden;
    searchPanel.hidden = !open;
    searchButton.setAttribute('aria-expanded', String(open));
    if (open) searchPanel.querySelector('input[type="search"]')?.focus();
  });

	filterButton?.addEventListener('click', () => {
		filterSidebar?.classList.add('open');
		filterButton.setAttribute('aria-expanded', 'true');
	});
	closeFilters?.addEventListener('click', () => {
		filterSidebar?.classList.remove('open');
		filterButton?.setAttribute('aria-expanded', 'false');
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		navigation?.classList.remove('open');
		menuButton?.setAttribute('aria-expanded', 'false');
		filterSidebar?.classList.remove('open');
		filterButton?.setAttribute('aria-expanded', 'false');
		if (searchPanel && !searchPanel.hidden) {
			searchPanel.hidden = true;
			searchButton?.setAttribute('aria-expanded', 'false');
		}
	});

  const updateBackToTop = () => {
    if (!backToTop) return;
    const footer = document.querySelector('.site-footer');
    const footerVisible = footer && footer.getBoundingClientRect().top < window.innerHeight - 12;
    backToTop.classList.toggle('visible', window.scrollY > 520 && !footerVisible);
  };

  window.addEventListener('scroll', updateBackToTop, { passive: true });
  updateBackToTop();
  backToTop?.addEventListener('click', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
  });

	const footerSections = document.querySelectorAll('.site-footer details.footer-col');
	const setFooterState = () => {
		if (window.innerWidth <= 620) {
			footerSections.forEach((section) => section.removeAttribute('open'));
		} else {
			footerSections.forEach((section) => section.setAttribute('open', ''));
		}
	};
	setFooterState();
	window.addEventListener('resize', setFooterState);

	const track = document.querySelector('#testimonial-track');
	let slide = 0;
	if (track) {
		const cards = track.querySelectorAll('.testimonial-card');
		const move = (direction) => {
			const perView = window.innerWidth < 621 ? 1 : window.innerWidth < 981 ? 2 : 3;
			slide = Math.max(0, Math.min(slide + direction, cards.length - perView));
			track.style.transform = `translateX(calc(-${slide} * ((100% + 20px) / ${perView})))`;
		};
		document.querySelector('#prev-testimonial')?.addEventListener('click', () => move(-1));
		document.querySelector('#next-testimonial')?.addEventListener('click', () => move(1));
		window.addEventListener('resize', () => {
			slide = 0;
			track.style.transform = 'none';
		});
	}

	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	if (!reducedMotion.matches && 'IntersectionObserver' in window) {
		document.body.classList.add('motion-enabled');
		const targets = document.querySelectorAll('main > section:not(.hero):not(.shop-hero)');
		const observer = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			});
		}, { rootMargin: '20% 0px 20% 0px', threshold: 0 });
		targets.forEach((target, index) => {
			target.classList.add('motion-section');
			target.style.setProperty('--motion-order', String(index % 4));
			observer.observe(target);
		});
	}
})();
