/**
 * CISF Academic Theme interactive behaviors (vanilla JS, zero dependencies).
 */
(function () {
	'use strict';

	// Sticky header shadow
	const header = document.getElementById('siteHeader');
	if (header) {
		const onScroll = () => {
			header.classList.toggle('is-scrolled', window.scrollY > 12);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	// Search panel toggle
	const searchToggle = document.getElementById('searchToggle');
	const searchPanel = document.getElementById('searchPanel');
	if (searchToggle && searchPanel) {
		searchToggle.addEventListener('click', () => {
			const isHidden = searchPanel.hasAttribute('hidden');
			if (isHidden) {
				searchPanel.removeAttribute('hidden');
				const input = searchPanel.querySelector('input');
				if (input) input.focus();
			} else {
				searchPanel.setAttribute('hidden', '');
			}
		});
	}

	// Mobile drawer toggle
	const mobileBtn = document.getElementById('mobileMenuToggle');
	const mobileDrawer = document.getElementById('mobileDrawer');
	if (mobileBtn && mobileDrawer) {
		mobileBtn.addEventListener('click', () => {
			const isHidden = mobileDrawer.hasAttribute('hidden');
			if (isHidden) {
				mobileDrawer.removeAttribute('hidden');
				mobileBtn.classList.add('is-active');
				mobileBtn.setAttribute('aria-expanded', 'true');
			} else {
				mobileDrawer.setAttribute('hidden', '');
				mobileBtn.classList.remove('is-active');
				mobileBtn.setAttribute('aria-expanded', 'false');
			}
		});
	}

	// Accessible keyboard toggle for desktop dropdown buttons
	document.querySelectorAll('.nav-dropdown-btn').forEach((btn) => {
		btn.addEventListener('click', (e) => {
			e.stopPropagation();
			const li = btn.closest('li');
			const willOpen = !li.classList.contains('is-open');
			document.querySelectorAll('.has-dropdown.is-open').forEach((el) => {
				el.classList.remove('is-open');
				const b = el.querySelector('.nav-dropdown-btn');
				if (b) b.setAttribute('aria-expanded', 'false');
			});
			if (willOpen) {
				li.classList.add('is-open');
				btn.setAttribute('aria-expanded', 'true');
			}
		});
	});
	document.addEventListener('click', () => {
		document.querySelectorAll('.has-dropdown.is-open').forEach((el) => el.classList.remove('is-open'));
	});

	// Hero carousel
	const slides = Array.from(document.querySelectorAll('.hero__slide'));
	const dots = Array.from(document.querySelectorAll('.hero__dot'));
	const heroTitle = document.getElementById('heroTitle');
	const heroSub = document.getElementById('heroSub');
	if (slides.length > 1) {
		let idx = 0;
		let timer = null;

		const showSlide = (nextIdx) => {
			idx = (nextIdx + slides.length) % slides.length;
			slides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
			dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
			if (heroTitle) heroTitle.textContent = slides[idx].dataset.title || '';
			if (heroSub) heroSub.textContent = slides[idx].dataset.sub || '';
		};

		const startTimer = () => {
			if (timer) clearInterval(timer);
			timer = setInterval(() => showSlide(idx + 1), 5500);
		};

		dots.forEach((dot) => {
			dot.addEventListener('click', () => {
				showSlide(parseInt(dot.dataset.index || '0', 10));
				startTimer();
			});
		});

		startTimer();
	}

	// Webinar YouTube playlist switcher
	const iframe = document.getElementById('webinarIframe');
	const playlist = document.getElementById('webinarPlaylist');
	if (iframe && playlist) {
		playlist.querySelectorAll('.video-item').forEach((item) => {
			item.addEventListener('click', () => {
				const vid = item.dataset.vid;
				const title = item.dataset.title || 'CISF Webinar';
				if (!vid) return;
				iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(vid) + '?rel=0&autoplay=1';
				iframe.title = title;
				playlist.querySelectorAll('.video-item').forEach((b) => b.classList.remove('is-active'));
				item.classList.add('is-active');
			});
		});
	}

	// Back to top button
	const backTop = document.getElementById('backToTop');
	if (backTop) {
		backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
	}

	// Reveal on scroll
	const reveals = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window && reveals.length) {
		const io = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						io.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.1 }
		);
		reveals.forEach((el) => io.observe(el));
	} else {
		reveals.forEach((el) => el.classList.add('is-visible'));
	}
})();
