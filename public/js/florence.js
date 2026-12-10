/* ==========================================================================
   FLORENCE. — Interactive Animation Engine (Vanilla ES6+)
   Implements all 6 requested portfolio animations + scroll-spy + folder modal
   ========================================================================== */

(() => {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.addEventListener('DOMContentLoaded', () => {
        initMobileDrawer();
        initScrollSpy();
        initGenericReveals();
        initFloatingBubbles();      // Req #1: About Me bubbles float + grow when cursor nears
        initAboutSideCards();       // About Me Personal & Professional expandable items
        initToolkitReveal();        // Req #2: Toolkit table + text fade in from bottom
        initInteractiveFolders();   // Req #3: Works folders grow + jump to front + click modal
        initJourneyTimeline();      // Req #4: Journey line & dots rise from bottom, then text
        initBeyondFrames();         // Req #5: Beyond frames grow + tilt when cursor nears
        initConnectReveal();        // Req #6: Let's Connect all transition up from bottom
    });

    /* ----------------------------------------------------------------------
       0. Mobile Navigation Drawer
       ---------------------------------------------------------------------- */
    function initMobileDrawer() {
        const toggle = document.getElementById('flMenuToggle');
        const closeBtn = document.getElementById('flMenuClose');
        const drawer = document.getElementById('flMobileDrawer');
        const backdrop = document.getElementById('flDrawerBackdrop');
        if (!toggle || !drawer || !backdrop) return;

        const setOpen = (open) => {
            drawer.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
            drawer.setAttribute('aria-hidden', String(!open));
            toggle.setAttribute('aria-expanded', String(open));
        };

        toggle.addEventListener('click', () => setOpen(!drawer.classList.contains('is-open')));
        closeBtn?.addEventListener('click', () => setOpen(false));
        backdrop.addEventListener('click', () => setOpen(false));
        drawer.querySelectorAll('[data-mobile-link]').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });
    }

    /* ----------------------------------------------------------------------
       0b. Active Navigation Pill Scroll-Spy
       ---------------------------------------------------------------------- */
    function initScrollSpy() {
        const sections = Array.from(document.querySelectorAll('section[data-section]'));
        const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
        if (!sections.length || !navLinks.length) return;

        const setActive = (id) => {
            navLinks.forEach((link) => {
                link.classList.toggle('is-active', link.dataset.navLink === id);
            });
        };

        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((e) => e.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                if (visible.length) {
                    setActive(visible[0].target.dataset.section);
                }
            },
            {
                rootMargin: '-30% 0px -45% 0px',
                threshold: [0.1, 0.25, 0.5, 0.75],
            }
        );

        sections.forEach((sec) => observer.observe(sec));
    }

    /* ----------------------------------------------------------------------
       0c. Generic Bottom-Up Section Copy Reveals
       ---------------------------------------------------------------------- */
    function initGenericReveals() {
        const targets = document.querySelectorAll('.fl-reveal-up');
        if (!targets.length) return;

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            targets.forEach((el) => el.classList.add('is-revealed'));
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );

        targets.forEach((el) => observer.observe(el));
    }

    /* ----------------------------------------------------------------------
       REQ #1: About Me — Floating Character Bubbles + Cursor Proximity Growth
       ---------------------------------------------------------------------- */
    function initFloatingBubbles() {
        const stage = document.querySelector('[data-bubble-stage]');
        if (!stage) return;

        const bubbles = Array.from(stage.querySelectorAll('[data-bubble]'));
        if (!bubbles.length || prefersReducedMotion) return;

        const pointer = { x: -9999, y: -9999, active: false };
        const PROXIMITY_RADIUS = 215;

        const states = bubbles.map((el, i) => ({
            el,
            speed: parseFloat(el.dataset.speed || '1'),
            amp: parseFloat(el.dataset.amp || '7'),
            phase: parseFloat(el.dataset.phase || String(i * 0.9)),
            scale: 1,
            pushX: 0,
            pushY: 0,
        }));

        window.addEventListener('pointermove', (e) => {
            pointer.x = e.clientX;
            pointer.y = e.clientY;
            pointer.active = true;
        }, { passive: true });

        window.addEventListener('pointerleave', () => {
            pointer.active = false;
        });

        let startTime = performance.now();

        function tick(now) {
            const t = (now - startTime) * 0.001;

            // Only compute proximity smoothly when stage is near viewport
            const stageRect = stage.getBoundingClientRect();
            const inView = stageRect.bottom > -120 && stageRect.top < window.innerHeight + 120;

            if (inView) {
                states.forEach((s) => {
                    // Organic soap-bubble float (independent X/Y bobbing + subtle squash/stretch)
                    const floatX = Math.cos(t * s.speed * 0.85 + s.phase) * (s.amp * 0.55);
                    const floatY = Math.sin(t * s.speed * 1.15 + s.phase) * s.amp;
                    const breath = 1 + Math.sin(t * s.speed * 1.4 + s.phase) * 0.018;

                    let targetScale = 1;
                    let targetPushX = 0;
                    let targetPushY = 0;
                    let nearAmount = 0;

                    if (pointer.active) {
                        const rect = s.el.getBoundingClientRect();
                        const cx = rect.left + rect.width / 2;
                        const cy = rect.top + rect.height / 2;
                        const dx = pointer.x - cx;
                        const dy = pointer.y - cy;
                        const dist = Math.hypot(dx, dy);

                        if (dist < PROXIMITY_RADIUS) {
                            const norm = 1 - dist / PROXIMITY_RADIUS;
                            // Smooth cubic falloff so growth feels elastic and natural
                            nearAmount = norm * norm * (3 - 2 * norm);
                            targetScale = 1 + nearAmount * 0.30;

                            // Subtle gentle magnetic pull toward cursor
                            targetPushX = (dx / (dist || 1)) * nearAmount * 8;
                            targetPushY = (dy / (dist || 1)) * nearAmount * 8;
                        }
                    }

                    // Smooth spring-like lerp
                    s.scale += (targetScale - s.scale) * 0.13;
                    s.pushX += (targetPushX - s.pushX) * 0.12;
                    s.pushY += (targetPushY - s.pushY) * 0.12;

                    const sx = s.scale * breath;
                    const sy = s.scale * (2 - breath);

                    s.el.style.transform = `translate3d(${(floatX + s.pushX).toFixed(2)}px, ${(floatY + s.pushY).toFixed(2)}px, 0) scale(${sx.toFixed(3)}, ${sy.toFixed(3)})`;
                    s.el.style.zIndex = nearAmount > 0.12 ? String(Math.round(10 + nearAmount * 20)) : '1';
                    s.el.classList.toggle('is-near', nearAmount > 0.22);
                });
            }

            requestAnimationFrame(tick);
        }

        requestAnimationFrame(tick);
    }

    /* ----------------------------------------------------------------------
       0d. About Me — Click/Tap Toggle for Personal & Professional Side Items
       (Hover works automatically via CSS; clicking pins/toggles on touch & desktop)
       ---------------------------------------------------------------------- */
    function initAboutSideCards() {
        const items = Array.from(document.querySelectorAll('[data-side-item]'));
        if (!items.length) return;

        items.forEach((item) => {
            item.addEventListener('click', () => {
                const isOpen = item.classList.contains('is-open');
                const parentList = item.closest('.fl-side-card__list');
                if (parentList) {
                    parentList.querySelectorAll('[data-side-item].is-open').forEach((other) => {
                        if (other !== item) other.classList.remove('is-open');
                    });
                }
                item.classList.toggle('is-open', !isOpen);
            });
        });
    }

    /* ----------------------------------------------------------------------
       REQ #2: Toolkit — Table + Rows & Text Fade In from Bottom
       ---------------------------------------------------------------------- */
    function initToolkitReveal() {
        const tableWrap = document.querySelector('[data-toolkit-reveal]');
        if (!tableWrap) return;

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            tableWrap.classList.add('is-revealed');
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.18, rootMargin: '0px 0px -50px 0px' }
        );

        observer.observe(tableWrap);
    }

    /* ----------------------------------------------------------------------
       REQ #3: My Works — Interactive Overlapping Folders + Project Modal
       Cursor nears/hovers folder -> immediately grows & jumps to very front!
       Clicking folder -> opens modal with project photos & full descriptions.
       ---------------------------------------------------------------------- */
    function initInteractiveFolders() {
        const stage = document.querySelector('[data-folder-stage]');
        const folders = stage ? Array.from(stage.querySelectorAll('[data-folder]')) : [];
        const quickPills = Array.from(document.querySelectorAll('[data-open-folder]'));

        // Parse Laravel JSON folder payload
        let foldersData = [];
        const dataEl = document.getElementById('florence-folders-data');
        if (dataEl) {
            try {
                foldersData = JSON.parse(dataEl.textContent || '[]');
            } catch (err) {
                console.error('Failed to parse folder project data:', err);
            }
        }

        // --- Folder Proximity & Front-Promotion Interaction ---
        if (stage && folders.length) {
            let activeFolder = null;

            const setActiveFolder = (folderEl) => {
                if (activeFolder === folderEl) return;
                activeFolder = folderEl;
                stage.classList.toggle('has-active', Boolean(folderEl));
                folders.forEach((f) => {
                    f.classList.toggle('is-active', f === folderEl);
                });
            };

            // Direct hover & keyboard focus always promote that exact folder to front
            folders.forEach((folder) => {
                folder.addEventListener('pointerenter', () => setActiveFolder(folder));
                folder.addEventListener('focus', () => setActiveFolder(folder));
                folder.addEventListener('click', () => openFolderModal(folder.dataset.folderKey));
            });

            // Proximity detection inside the folder stage: even approaching a back folder's
            // exposed tab or corner immediately pulls it to the very front!
            stage.addEventListener('pointermove', (e) => {
                const direct = e.target.closest('[data-folder]');
                if (direct) {
                    setActiveFolder(direct);
                    return;
                }

                // If cursor is in the gaps near a folder, pick the closest folder within 110px
                let closest = null;
                let minDist = 110;

                folders.forEach((folder) => {
                    const r = folder.getBoundingClientRect();
                    const clampedX = Math.max(r.left, Math.min(e.clientX, r.right));
                    const clampedY = Math.max(r.top, Math.min(e.clientY, r.bottom));
                    const dist = Math.hypot(e.clientX - clampedX, e.clientY - clampedY);
                    if (dist < minDist) {
                        minDist = dist;
                        closest = folder;
                    }
                });

                setActiveFolder(closest);
            });

            stage.addEventListener('pointerleave', () => setActiveFolder(null));
            stage.addEventListener('focusout', (e) => {
                if (!stage.contains(e.relatedTarget)) {
                    setActiveFolder(null);
                }
            });
        }

        // Quick pills on the right also open the corresponding folder modal
        quickPills.forEach((pill) => {
            pill.addEventListener('click', () => openFolderModal(pill.dataset.openFolder));
        });

        // --- Interactive Project Showcase Modal ---
        const modal = document.getElementById('flFolderModal');
        const modalTitle = document.getElementById('flModalTitle');
        const modalSubtitle = document.getElementById('flModalSubtitle');
        const modalTabs = document.getElementById('flModalFolderTabs');
        const modalBody = document.getElementById('flModalBody');

        if (!modal || !modalBody) return;

        const closeModal = () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');
        };

        modal.querySelectorAll('[data-modal-close]').forEach((btn) => {
            btn.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        function openFolderModal(folderKey) {
            const folder =
                foldersData.find((f) => f.key.toLowerCase() === String(folderKey || '').toLowerCase()) ||
                foldersData[0];

            if (!folder) return;

            renderFolderTabs(folder.key);
            renderFolderContent(folder);

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
        }

        function renderFolderTabs(activeKey) {
            if (!modalTabs) return;
            modalTabs.innerHTML = '';

            foldersData.forEach((f) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'fl-modal__tab' + (f.key === activeKey ? ' is-active' : '');
                btn.textContent = `${f.label} (${f.count})`;
                btn.addEventListener('click', () => {
                    renderFolderTabs(f.key);
                    renderFolderContent(f);
                });
                modalTabs.appendChild(btn);
            });
        }

        function renderFolderContent(folder) {
            if (modalTitle) modalTitle.textContent = folder.label;
            if (modalSubtitle) {
                modalSubtitle.textContent = `${folder.subtitle} — ${folder.count} ${folder.count === 1 ? 'project' : 'projects'}`;
            }

            if (!folder.projects || !folder.projects.length) {
                modalBody.innerHTML = `
                    <div class="fl-modal__empty">
                        <p>No projects in <strong>${escapeHtml(folder.label)}</strong> yet. Check back soon!</p>
                    </div>
                `;
                return;
            }

            modalBody.innerHTML = folder.projects
                .map((proj) => {
                    const tagsHtml = (proj.tech_stack || [])
                        .map((tag) => `<span class="fl-project-card__tag">${escapeHtml(tag)}</span>`)
                        .join('');

                    const links = [];
                    if (proj.live_url && proj.live_url !== '#') {
                        links.push(
                            `<a href="${escapeAttr(proj.live_url)}" target="_blank" rel="noopener noreferrer" class="fl-project-btn fl-project-btn--primary">Live Preview &nearr;</a>`
                        );
                    }
                    if (proj.github_url) {
                        links.push(
                            `<a href="${escapeAttr(proj.github_url)}" target="_blank" rel="noopener noreferrer" class="fl-project-btn fl-project-btn--ghost">Source Code &rarr;</a>`
                        );
                    }

                    return `
                        <article class="fl-project-card">
                            <div class="fl-project-card__media">
                                <img src="${escapeAttr(proj.image_url)}" alt="${escapeAttr(proj.title)}" loading="lazy">
                            </div>
                            <div class="fl-project-card__content">
                                <div class="fl-project-card__meta">
                                    <span class="fl-project-card__year">${escapeHtml(proj.year || '2026')}</span>
                                    <span>${escapeHtml(proj.role || 'Developer')}</span>
                                </div>
                                <h4 class="fl-project-card__title">${escapeHtml(proj.title)}</h4>
                                ${proj.summary ? `<p class="fl-project-card__summary">${escapeHtml(proj.summary)}</p>` : ''}
                                ${proj.description ? `<p class="fl-project-card__desc">${escapeHtml(proj.description)}</p>` : ''}
                                ${tagsHtml ? `<div class="fl-project-card__tags">${tagsHtml}</div>` : ''}
                                ${links.length ? `<div class="fl-project-card__links">${links.join('')}</div>` : ''}
                            </div>
                        </article>
                    `;
                })
                .join('');
        }
    }

    /* ----------------------------------------------------------------------
       REQ #4: Journey — Straight Bottom-Up Line & Dots, then Text from Bottom
       ---------------------------------------------------------------------- */
    function initJourneyTimeline() {
        const timeline = document.querySelector('[data-journey-timeline]');
        if (!timeline) return;

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            timeline.classList.add('is-revealed');
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.2, rootMargin: '0px 0px -40px 0px' }
        );

        observer.observe(timeline);
    }

    /* ----------------------------------------------------------------------
       REQ #5: Beyond — Frames Enlarge & Tilt When Cursor Approaches / Hovers
       ---------------------------------------------------------------------- */
    function initBeyondFrames() {
        const grid = document.querySelector('[data-beyond-grid]');
        if (!grid || prefersReducedMotion) return;

        const frames = Array.from(grid.querySelectorAll('[data-beyond-frame]'));
        if (!frames.length) return;

        const pointer = { x: -9999, y: -9999, inside: false };
        const PROXIMITY_BUFFER = 140;

        const states = frames.map((el) => ({
            el,
            baseTilt: parseFloat(el.dataset.tilt || '2'),
            scale: 1,
            rotZ: 0,
            rotX: 0,
            rotY: 0,
            liftY: 0,
        }));

        window.addEventListener('pointermove', (e) => {
            pointer.x = e.clientX;
            pointer.y = e.clientY;
            pointer.inside = true;
        }, { passive: true });

        window.addEventListener('pointerleave', () => {
            pointer.inside = false;
        });

        function animateFrames() {
            const gridRect = grid.getBoundingClientRect();
            const inView = gridRect.bottom > -120 && gridRect.top < window.innerHeight + 120;

            if (inView) {
                states.forEach((s) => {
                    let targetScale = 1;
                    let targetRotZ = 0;
                    let targetRotX = 0;
                    let targetRotY = 0;
                    let targetLiftY = 0;
                    let activeStrength = 0;

                    if (pointer.inside) {
                        const r = s.el.getBoundingClientRect();
                        const clampedX = Math.max(r.left, Math.min(pointer.x, r.right));
                        const clampedY = Math.max(r.top, Math.min(pointer.y, r.bottom));
                        const edgeDist = Math.hypot(pointer.x - clampedX, pointer.y - clampedY);

                        if (edgeDist < PROXIMITY_BUFFER) {
                            const norm = 1 - edgeDist / PROXIMITY_BUFFER;
                            activeStrength = norm * norm * (3 - 2 * norm);

                            // Smoothly enlarge and apply playful tilt
                            targetScale = 1 + activeStrength * 0.048;
                            targetRotZ = s.baseTilt * activeStrength;
                            targetLiftY = -8 * activeStrength;

                            // Extra subtle 3D lean toward cursor when hovering inside frame
                            if (edgeDist === 0) {
                                const relX = (pointer.x - (r.left + r.width / 2)) / (r.width / 2);
                                const relY = (pointer.y - (r.top + r.height / 2)) / (r.height / 2);
                                targetRotY = relX * 4.5;
                                targetRotX = -relY * 4.5;
                            }
                        }
                    }

                    s.scale += (targetScale - s.scale) * 0.12;
                    s.rotZ += (targetRotZ - s.rotZ) * 0.12;
                    s.rotX += (targetRotX - s.rotX) * 0.12;
                    s.rotY += (targetRotY - s.rotY) * 0.12;
                    s.liftY += (targetLiftY - s.liftY) * 0.12;

                    s.el.style.transform = `translate3d(0, ${s.liftY.toFixed(2)}px, 0) rotateX(${s.rotX.toFixed(2)}deg) rotateY(${s.rotY.toFixed(2)}deg) rotateZ(${s.rotZ.toFixed(2)}deg) scale(${s.scale.toFixed(4)})`;
                    s.el.classList.toggle('is-prox-active', activeStrength > 0.35);
                });
            }

            requestAnimationFrame(animateFrames);
        }

        requestAnimationFrame(animateFrames);
    }

    /* ----------------------------------------------------------------------
       REQ #6: Let's Connect — Everything Transitions Up from Bottom
       ---------------------------------------------------------------------- */
    function initConnectReveal() {
        const section = document.querySelector('[data-connect-section]');
        if (!section) return;

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            section.classList.add('is-revealed');
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.14, rootMargin: '0px 0px -30px 0px' }
        );

        observer.observe(section);
    }

    /* ----------------------------------------------------------------------
       HTML Escaping Helpers for Modal Rendering
       ---------------------------------------------------------------------- */
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function escapeAttr(str) {
        return escapeHtml(str);
    }
})();
