import { animate, inView, scroll, stagger } from 'motion';

let loaderHideTimer = null;

const hidePageLoader = (immediate = false) => {
    const loader = document.getElementById('page-loader');
    const bar = document.getElementById('page-load-bar');
    if (loader) {
        if (loaderHideTimer) {
            clearTimeout(loaderHideTimer);
            loaderHideTimer = null;
        }
        const finishHide = () => {
            loader.classList.add('opacity-0', 'pointer-events-none');
            loaderHideTimer = setTimeout(() => loader.classList.add('hidden'), 280);
        };
        if (immediate) {
            finishHide();
        } else {
            setTimeout(finishHide, 240);
        }
    }
    if (bar && bar.style.width !== '0%' && bar.style.width !== '') {
        bar.style.width = '100%';
        setTimeout(() => {
            bar.classList.add('opacity-0');
            setTimeout(() => {
                bar.style.width = '0%';
            }, 250);
        }, 180);
    }
};

const showPageProgress = () => {
    const loader = document.getElementById('page-loader');
    const bar = document.getElementById('page-load-bar');
    if (loader) {
        if (loaderHideTimer) {
            clearTimeout(loaderHideTimer);
            loaderHideTimer = null;
        }
        loader.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
    }
    if (bar) {
        bar.classList.remove('opacity-0');
        bar.style.width = '72%';
    }
};

window.addEventListener('pageshow', (e) => {
    if (e.persisted) {
        hidePageLoader(true);
    }
});
window.addEventListener('load', () => hidePageLoader(false));
window.addEventListener('beforeunload', showPageProgress);
window.addEventListener('pagehide', showPageProgress);

// Safety fallback in case a slow third-party resource delays window.load
setTimeout(() => hidePageLoader(true), 2500);

document.addEventListener('DOMContentLoaded', () => {
    // Show branded loader & top progress bar on internal navigation & form submit
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        const href = link.getAttribute('href') || '';
        if (href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
        if (link.origin === window.location.origin && link.pathname !== window.location.pathname) {
            showPageProgress();
        }
    });

    document.addEventListener('submit', () => {
        showPageProgress();
    });

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Sticky header elevation on scroll
    const header = document.getElementById('site-header');
    if (header) {
        const updateHeader = () => {
            header.classList.toggle('shadow-hero', window.scrollY > 12);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    // Mobile menu toggle
    const menuBtn = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    // Floating Pill Navbar hover & keyboard dropdowns
    document.querySelectorAll('[data-nav-dropdown]').forEach((wrapper) => {
        const panel = wrapper.querySelector('[data-dropdown-panel]');
        if (!panel) return;
        let closeTimer = null;

        const open = () => {
            if (closeTimer) {
                clearTimeout(closeTimer);
                closeTimer = null;
            }
            const wasHidden = panel.classList.contains('hidden');
            panel.classList.remove('hidden');
            if (wasHidden && !reducedMotion) {
                animate(panel, { opacity: [0, 1], y: [6, 0], scale: [0.98, 1] }, { duration: 0.18, easing: [0.16, 1, 0.3, 1] });
            }
        };

        const close = (immediate = false) => {
            if (closeTimer) clearTimeout(closeTimer);
            if (immediate) {
                panel.classList.add('hidden');
                return;
            }
            closeTimer = setTimeout(() => panel.classList.add('hidden'), 120);
        };

        wrapper.addEventListener('mouseenter', open);
        wrapper.addEventListener('mouseleave', () => close(false));
        wrapper.addEventListener('focusin', open);
        wrapper.addEventListener('focusout', (e) => {
            if (!wrapper.contains(e.relatedTarget)) {
                close(true);
            }
        });
        wrapper.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                close(true);
            }
        });
    });

    // Motion.dev choreographed animations (automatically skipped when reducedMotion is true)
    if (!reducedMotion) {
        // 1. Hero entrance & geometric SVG parallax on scroll
        const heroFeature = document.querySelector('main section:first-of-type h1');
        if (heroFeature) {
            animate(
                heroFeature,
                { opacity: [0.35, 1], y: [18, 0] },
                { duration: 0.6, easing: [0.16, 1, 0.3, 1] }
            );
        }

        const heroSvg = document.querySelector('.motion-float');
        if (heroSvg) {
            scroll(animate(heroSvg, { y: [0, 48], rotate: [0, 12] }), {
                target: heroSvg.parentElement,
                offset: ['start start', 'end start'],
            });
        }

        // 2. Scroll-triggered section reveals using Motion inView
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            inView(
                el,
                () => {
                    animate(
                        el,
                        { opacity: [0, 1], y: [22, 0] },
                        { duration: 0.55, easing: [0.16, 1, 0.3, 1] }
                    );
                },
                { amount: 0.1 }
            );
        });

        // 3. Staggered card grids using Motion inView + stagger
        document.querySelectorAll('[data-stagger]').forEach((container) => {
            const children = Array.from(container.children);
            if (children.length === 0) return;

            inView(
                container,
                () => {
                    animate(
                        children,
                        { opacity: [0, 1], y: [20, 0], scale: [0.97, 1] },
                        {
                            duration: 0.5,
                            delay: stagger(0.08),
                            easing: [0.16, 1, 0.3, 1],
                        }
                    );
                },
                { amount: 0.1 }
            );
        });
        // 4. 21st.dev-style cursor-tracking spotlight & spring hover feedback
        document.querySelectorAll('[data-spotlight]').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                card.style.setProperty('--my', `${e.clientY - rect.top}px`);
            });
        });

        const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        if (canHover) {
            document.querySelectorAll('[data-spring-hover]').forEach((el) => {
                el.addEventListener('mouseenter', () => {
                    animate(el, { y: -4, scale: 1.01 }, { duration: 0.22, easing: [0.16, 1, 0.3, 1] });
                });
                el.addEventListener('mouseleave', () => {
                    animate(el, { y: 0, scale: 1 }, { duration: 0.22, easing: [0.16, 1, 0.3, 1] });
                });
            });

            // 5. Subtle 21st.dev-style 3D Tilt on the Hero showcase card
            document.querySelectorAll('[data-tilt-card]').forEach((card) => {
                card.style.transformStyle = 'preserve-3d';
                card.addEventListener('pointermove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const px = (e.clientX - rect.left) / rect.width - 0.5;
                    const py = (e.clientY - rect.top) / rect.height - 0.5;
                    const rotateY = px * 8;
                    const rotateX = -py * 8;
                    animate(
                        card,
                        { transform: `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg)` },
                        { duration: 0.18, easing: 'ease-out' }
                    );
                });
                card.addEventListener('pointerleave', () => {
                    animate(
                        card,
                        { transform: 'perspective(1000px) rotateX(0deg) rotateY(0deg)' },
                        { duration: 0.45, easing: [0.16, 1, 0.3, 1] }
                    );
                });
            });
        }
    }

    // Product category filter pills on /produk
    const filterButtons = Array.from(document.querySelectorAll('[data-product-filter]'));
    const productCards = Array.from(document.querySelectorAll('[data-product-card]'));
    if (filterButtons.length > 0 && productCards.length > 0) {
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-product-filter');
                filterButtons.forEach((b) => {
                    const active = b.getAttribute('data-product-filter') === selected;
                    const isLight = b.getAttribute('data-filter-theme') === 'light';
                    b.setAttribute('aria-pressed', String(active));

                    if (isLight) {
                        b.classList.toggle('bg-brand-navy', active);
                        b.classList.toggle('text-white', active);
                        b.classList.toggle('shadow-soft', active);
                        b.classList.toggle('bg-white', !active);
                        b.classList.toggle('text-slate-600', !active);
                        b.classList.toggle('ring-1', !active);
                        b.classList.toggle('ring-slate-200', !active);
                    } else {
                        b.classList.toggle('bg-white', active);
                        b.classList.toggle('text-brand-navy', active);
                        b.classList.toggle('bg-white/12', !active);
                        b.classList.toggle('text-white', !active);
                    }
                });

                productCards.forEach((card) => {
                    const cat = card.getAttribute('data-product-card');
                    const show = selected === 'all' || cat === selected;
                    card.classList.toggle('hidden', !show);
                    if (show && !reducedMotion) {
                        animate(card, { opacity: [0, 1], y: [14, 0] }, { duration: 0.35, easing: [0.16, 1, 0.3, 1] });
                    }
                });
            });
        });
    }

    // News filter pills & live title search on /berita
    const newsFilters = Array.from(document.querySelectorAll('[data-news-filter]'));
    const newsSearch = document.getElementById('news-search-input');
    const articlesSection = document.getElementById('news-articles-section');
    const videosSection = document.getElementById('video');
    const newsItems = Array.from(document.querySelectorAll('[data-news-item]'));
    const newsEmptySearch = document.getElementById('news-empty-search');

    if (newsFilters.length > 0 || newsSearch) {
        let activeTab = 'all';

        const applyNewsState = () => {
            const q = (newsSearch?.value || '').trim().toLowerCase();

            if (articlesSection) {
                articlesSection.classList.toggle('hidden', activeTab === 'videos');
            }
            if (videosSection) {
                videosSection.classList.toggle('hidden', activeTab === 'articles');
            }

            if (newsItems.length > 0 && activeTab !== 'videos') {
                let visibleCount = 0;
                newsItems.forEach((item) => {
                    const title = (item.getAttribute('data-news-title') || '').toLowerCase();
                    const match = !q || title.includes(q);
                    item.classList.toggle('hidden', !match);
                    if (match) {
                        visibleCount++;
                        if (!reducedMotion && q) {
                            animate(item, { opacity: [0.4, 1], y: [8, 0] }, { duration: 0.25 });
                        }
                    }
                });
                if (newsEmptySearch) {
                    newsEmptySearch.classList.toggle('hidden', visibleCount > 0);
                }
            }
        };

        newsFilters.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeTab = btn.getAttribute('data-news-filter') || 'all';
                newsFilters.forEach((b) => {
                    const active = b.getAttribute('data-news-filter') === activeTab;
                    b.setAttribute('aria-pressed', String(active));
                    b.classList.toggle('bg-white', active);
                    b.classList.toggle('text-brand-navy', active);
                    b.classList.toggle('bg-white/12', !active);
                    b.classList.toggle('text-white', !active);
                });
                applyNewsState();
            });
        });

        newsSearch?.addEventListener('input', applyNewsState);
    }

    // Promo banner carousel with Motion.dev animated progress bar
    const slides = Array.from(document.querySelectorAll('[data-carousel-slide]'));
    const dots = Array.from(document.querySelectorAll('[data-carousel-dot]'));
    const prevBtn = document.querySelector('[data-carousel-prev]');
    const nextBtn = document.querySelector('[data-carousel-next]');
    const pauseBtn = document.querySelector('[data-carousel-pause]');
    const counter = document.querySelector('[data-carousel-counter]');
    const progressBar = document.querySelector('[data-carousel-progress]');
    const carouselRegion = document.querySelector('[data-carousel-region]');

    if (slides.length > 0) {
        const intervalMs = 4500;
        let activeIndex = 0;
        let paused = reducedMotion;
        let hovering = false;
        let timerId = null;
        let progressAnimation = null;

        const resetProgress = () => {
            if (!progressBar) return;
            progressAnimation?.stop();
            progressBar.style.width = '0%';
            if (!paused && !hovering && !reducedMotion) {
                progressAnimation = animate(
                    progressBar,
                    { width: ['0%', '100%'] },
                    { duration: intervalMs / 1000, easing: 'linear' }
                );
            }
        };

        const render = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => {
                const isActive = i === activeIndex;
                slide.classList.toggle('opacity-100', isActive);
                slide.classList.toggle('z-10', isActive);
                slide.classList.toggle('opacity-0', !isActive);
                slide.classList.toggle('z-0', !isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
                if (isActive && !reducedMotion) {
                    animate(slide, { opacity: [0.35, 1], scale: [1.02, 1] }, { duration: 0.45, easing: [0.16, 1, 0.3, 1] });
                }
            });
            dots.forEach((dot, i) => {
                const isActive = i === activeIndex;
                dot.classList.toggle('w-7', isActive);
                dot.classList.toggle('bg-brand-gold', isActive);
                dot.classList.toggle('w-2', !isActive);
                dot.classList.toggle('bg-white/35', !isActive);
            });
            if (counter) {
                counter.textContent = `${activeIndex + 1} / ${slides.length}`;
            }
        };

        const syncTimer = () => {
            if (timerId) {
                clearInterval(timerId);
                timerId = null;
            }
            if (!paused && !hovering) {
                timerId = setInterval(() => {
                    render(activeIndex + 1);
                    resetProgress();
                }, intervalMs);
            }
            if (pauseBtn) {
                pauseBtn.textContent = paused ? 'Putar' : 'Jeda';
                pauseBtn.setAttribute('aria-pressed', String(paused));
            }
            resetProgress();
        };

        prevBtn?.addEventListener('click', () => {
            render(activeIndex - 1);
            syncTimer();
        });

        nextBtn?.addEventListener('click', () => {
            render(activeIndex + 1);
            syncTimer();
        });

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                render(i);
                syncTimer();
            });
        });

        pauseBtn?.addEventListener('click', () => {
            paused = !paused;
            syncTimer();
        });

        carouselRegion?.addEventListener('mouseenter', () => {
            hovering = true;
            syncTimer();
        });

        carouselRegion?.addEventListener('mouseleave', () => {
            hovering = false;
            syncTimer();
        });

        render(0);
        syncTimer();
    }

    // YouTube click-to-load facade
    document.querySelectorAll('[data-youtube-id]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const videoId = btn.getAttribute('data-youtube-id');
            const start = btn.getAttribute('data-youtube-start') || '0';
            const title = btn.getAttribute('data-youtube-title') || 'Video Bank Mitra Syariah';
            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&start=${start}`;
            iframe.title = title;
            iframe.className = 'h-full w-full border-0';
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
            iframe.allowFullscreen = true;
            btn.replaceWith(iframe);
        }, { once: true });
    });

    // Gallery lightbox dialog
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImg = document.getElementById('gallery-lightbox-img');
    const lightboxClose = document.getElementById('gallery-lightbox-close');
    if (lightbox && lightboxImg) {
        document.querySelectorAll('[data-lightbox-src]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                lightboxImg.src = trigger.getAttribute('data-lightbox-src') || '';
                lightboxImg.alt = trigger.getAttribute('data-lightbox-alt') || '';
                lightbox.showModal();
            });
        });

        lightboxClose?.addEventListener('click', () => lightbox.close());
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                lightbox.close();
            }
        });
    }

    // Form submit loading state
    document.querySelectorAll('form[data-loading-text]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = form.getAttribute('data-loading-text') || 'Memproses...';
            }
        });
    });
});
