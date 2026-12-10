document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Scroll Progress Bar & Sticky Header Shadow */
    const progressBar = document.getElementById('scrollProgress');
    const siteHeader = document.getElementById('siteHeader');

    const updateScrollUI = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
        if (progressBar) progressBar.style.width = `${pct}%`;
        if (siteHeader) siteHeader.classList.toggle('is-scrolled', scrollTop > 18);
    };
    window.addEventListener('scroll', updateScrollUI, { passive: true });
    updateScrollUI();

    /* 2. Active Navigation Indicator (Scroll Spy) */
    const sections = document.querySelectorAll('section[data-section]');
    const navLinks = document.querySelectorAll('.nav-link[data-nav]');

    if (sections.length && navLinks.length && 'IntersectionObserver' in window) {
        const spyObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('data-section');
                        navLinks.forEach((link) => {
                            link.classList.toggle('is-active', link.getAttribute('data-nav') === id);
                        });
                    }
                });
            },
            { rootMargin: '-32% 0px -56% 0px', threshold: 0 }
        );
        sections.forEach((sec) => spyObserver.observe(sec));
    }

    /* 3. Animated Section & Card Reveal Transitions */
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (!prefersReducedMotion && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-delay');
                        if (delay) {
                            entry.target.style.transitionDelay = `${delay}ms`;
                        }
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );
        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    /* 4. Custom Editorial Cursor (Desktop fine pointer only) */
    const cursorDot = document.getElementById('cursorDot');
    const cursorRing = document.getElementById('cursorRing');
    const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    if (cursorDot && cursorRing && isFinePointer && !prefersReducedMotion) {
        let mouseX = 0, mouseY = 0;
        let ringX = 0, ringY = 0;
        let visible = false;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            cursorDot.style.left = `${mouseX}px`;
            cursorDot.style.top = `${mouseY}px`;
            if (!visible) {
                visible = true;
                cursorDot.style.opacity = '1';
                cursorRing.style.opacity = '1';
            }
        });

        document.addEventListener('mouseleave', () => {
            visible = false;
            cursorDot.style.opacity = '0';
            cursorRing.style.opacity = '0';
        });

        const animateRing = () => {
            ringX += (mouseX - ringX) * 0.16;
            ringY += (mouseY - ringY) * 0.16;
            cursorRing.style.left = `${ringX}px`;
            cursorRing.style.top = `${ringY}px`;
            requestAnimationFrame(animateRing);
        };
        requestAnimationFrame(animateRing);

        document.querySelectorAll('a, button, .filter-pill, .skill-card').forEach((el) => {
            el.addEventListener('mouseenter', () => cursorRing.classList.add('is-hover'));
            el.addEventListener('mouseleave', () => cursorRing.classList.remove('is-hover'));
        });

        document.querySelectorAll('.project-card').forEach((el) => {
            el.addEventListener('mouseenter', () => {
                cursorRing.classList.remove('is-hover');
                cursorRing.classList.add('is-view');
            });
            el.addEventListener('mouseleave', () => cursorRing.classList.remove('is-view'));
        });
    }

    /* 5. Mobile Drawer Navigation */
    const menuToggle = document.getElementById('menuToggle');
    const menuClose = document.getElementById('menuClose');
    const mobileDrawer = document.getElementById('mobileDrawer');

    const closeDrawer = () => {
        if (!mobileDrawer) return;
        mobileDrawer.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    if (menuToggle && mobileDrawer) {
        menuToggle.addEventListener('click', () => {
            mobileDrawer.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        });
    }
    if (menuClose) menuClose.addEventListener('click', closeDrawer);
    document.querySelectorAll('.mobile-drawer__link').forEach((link) => {
        link.addEventListener('click', closeDrawer);
    });

    /* 6. Interactive Filters (Toolkit, Selected Works, My Journey) */
    const setupFilter = (groupName, itemSelector, attrName) => {
        const buttons = document.querySelectorAll(`[data-filter-group="${groupName}"]`);
        const items = document.querySelectorAll(itemSelector);
        if (!buttons.length || !items.length) return;

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const value = btn.getAttribute('data-filter');
                buttons.forEach((b) => b.classList.toggle('is-active', b === btn));

                items.forEach((item) => {
                    const itemVal = item.getAttribute(attrName);
                    const match = value === 'all' || itemVal === value;
                    item.classList.toggle('is-hidden', !match);
                });
            });
        });
    };

    setupFilter('skills', '.skill-card', 'data-category');
    setupFilter('projects', '.project-card', 'data-category');
    setupFilter('journeys', '.timeline-item', 'data-type');

    /* 7. Project Detail Modal */
    const modal = document.getElementById('projectModal');
    const modalClose = document.getElementById('modalClose');
    const modalImg = document.getElementById('modalImg');
    const modalMeta = document.getElementById('modalMeta');
    const modalTitle = document.getElementById('modalTitle');
    const modalDesc = document.getElementById('modalDesc');
    const modalTags = document.getElementById('modalTags');
    const modalLive = document.getElementById('modalLive');
    const modalGithub = document.getElementById('modalGithub');

    const closeModal = () => {
        if (!modal) return;
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('.project-card').forEach((card) => {
        card.addEventListener('click', () => {
            const raw = card.getAttribute('data-project');
            if (!raw || !modal) return;
            const data = JSON.parse(raw);

            modalImg.src = data.image_url;
            modalImg.alt = data.title;
            modalMeta.textContent = `${data.category} · ${data.year} · ${data.role}`;
            modalTitle.textContent = data.title;
            modalDesc.textContent = data.description || data.summary;

            modalTags.innerHTML = '';
            (data.tech_stack || []).forEach((tag) => {
                const span = document.createElement('span');
                span.className = 'kicker-pill';
                span.textContent = tag;
                modalTags.appendChild(span);
            });

            if (data.live_url) {
                modalLive.href = data.live_url;
                modalLive.style.display = 'inline-flex';
            } else {
                modalLive.style.display = 'none';
            }

            if (data.github_url) {
                modalGithub.href = data.github_url;
                modalGithub.style.display = 'inline-flex';
            } else {
                modalGithub.style.display = 'none';
            }

            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        });
    });

    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal();
            closeDrawer();
        }
    });

    /* 8. Copy Email to Clipboard */
    const copyBtn = document.getElementById('copyEmailBtn');
    if (copyBtn) {
        copyBtn.addEventListener('click', async () => {
            const email = copyBtn.getAttribute('data-email');
            if (!email) return;
            try {
                await navigator.clipboard.writeText(email);
                const original = copyBtn.textContent;
                copyBtn.textContent = 'COPIED ✓';
                setTimeout(() => {
                    copyBtn.textContent = original;
                }, 2000);
            } catch {
                window.location.href = `mailto:${email}`;
            }
        });
    }

    /* 9. AJAX Contact Form Enhancement */
    const contactForm = document.getElementById('contactForm');
    const contactFeedback = document.getElementById('contactFeedback');

    if (contactForm && contactFeedback) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalLabel = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
            contactFeedback.innerHTML = '';

            try {
                const res = await fetch(contactForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(contactForm),
                });

                const data = await res.json();
                if (res.ok && data.ok) {
                    contactFeedback.innerHTML = `<div class="form-alert form-alert--success">${data.message}</div>`;
                    contactForm.reset();
                } else {
                    const firstErr = data.errors
                        ? Object.values(data.errors)[0][0]
                        : (data.message || 'Please check your input and try again.');
                    contactFeedback.innerHTML = `<div class="form-alert form-alert--error">${firstErr}</div>`;
                }
            } catch {
                contactForm.submit();
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        });
    }
});
