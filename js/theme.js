/**
 * YEA theme behaviour. Kept deliberately small: the header gains a stronger glass
 * surface after scrolling, and the legacy core-navigation drawer below covers sites
 * without a primary menu. Partner strip behavior is scoped to logo walls.
 */
(function () {
    'use strict';

    function initHeaderScroll() {
        const header = document.getElementById('header');
        if (!header) return;
        let ticking = false;
        function update() {
            header.classList.toggle('scrolled', window.scrollY > 24);
            ticking = false;
        }
        update();
        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initHeaderScroll);
    else initHeaderScroll();
})();


(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        const legacySelectors = [
            '#generate-slideout-menu',
            '.slideout-navigation.do-overlay',
            '.slideout-overlay',
        ];

        legacySelectors.forEach(function(selector) {
            document.querySelectorAll(selector).forEach(function(element) {
                element.remove();
            });
        });

        document.documentElement.classList.remove('slide-open');
        document.body.classList.remove('slide-open', 'offside-js--init', 'offside-js--interact');

        const header = document.getElementById('header');
        const navigation = header ? header.querySelector('.header-inner > .nav') : null;
        const openButton = navigation ? (navigation.querySelector('.wp-block-navigation__responsive-container-open') || header.querySelector('#menu-toggle')) : null;
        const responsiveContainer = navigation ? navigation.querySelector('.wp-block-navigation__responsive-container') : null;

        if (!header || !navigation || !openButton) return;
        const labels = window.yeaOptions || {};
        let menuDirty = true;
        let inertRegions = [];
        let scrollLocks = [];
        let returnFocus = null;

        function getMenuCandidates(root) {
            if (!root) {
                return [];
            }

            return Array.from(
                root.querySelectorAll('.wp-block-navigation__container, .wp-block-page-list, .wp-block-pages-list, #primary-menu')
            );
        }

        function getMenuLinks(root) {
            if (!root) {
                return [];
            }

            return Array.from(root.querySelectorAll('a')).filter(function(link) {
                return link.getAttribute('href') &&
                    link.textContent.trim() !== '' &&
                    !link.closest('.wp-block-navigation__responsive-container-open') &&
                    !link.closest('.wp-block-navigation__responsive-container-close');
            });
        }

        function getDesktopMenu() {
            const responsiveCandidates = getMenuCandidates(responsiveContainer);
            const primaryCandidates = getMenuCandidates(navigation).filter(function(candidate) {
                return !responsiveContainer || !responsiveContainer.contains(candidate);
            });
            const orderedCandidates = responsiveCandidates.concat(primaryCandidates);

            return orderedCandidates.find(function(candidate) {
                // Core's page-list fallback can wrap a list inside a container.
                // Clone the list that owns the items, not a wrapper whose only
                // child would otherwise be mistaken for a hidden submenu.
                return getMenuLinks(candidate).length > 0 && Array.from(candidate.children).some(function(child) {
                    return child.tagName === 'LI';
                });
            }) || null;
        }

        function buildFallbackMenuFromLinks() {
            const seen = new Set();
            const links = getMenuLinks(navigation);

            if (links.length === 0) {
                return null;
            }

            const menu = document.createElement('ul');
            menu.className = 'wp-block-navigation__container yea-mobile-nav-list';

            links.forEach(function(link) {
                const parentItem = link.closest('.wp-block-navigation-item, .wp-block-pages-list__item');
                const key = link.getAttribute('href') + '|' + link.textContent.trim();

                if (parentItem && parentItem.closest('.wp-block-navigation__submenu-container, .wp-block-page-list ul, .wp-block-pages-list ul')) {
                    return;
                }

                if (seen.has(key)) {
                    return;
                }

                seen.add(key);

                const item = document.createElement('li');
                item.className = 'wp-block-navigation-item';
                item.appendChild(link.cloneNode(true));
                menu.appendChild(item);
            });

            return menu.children.length > 0 ? menu : null;
        }

        function isMobileViewport() {
            return window.innerWidth <= 1024;
        }

        function ensureMobileDrawer() {
            let drawer = header.querySelector('.yea-mobile-drawer');

            if (!drawer) {
                drawer = document.createElement('div');
                drawer.className = 'yea-mobile-drawer';
                drawer.setAttribute('hidden', 'hidden');
                drawer.setAttribute('aria-hidden', 'true');
                drawer.id = 'yea-mobile-navigation';
                drawer.setAttribute('role', 'navigation');
                drawer.setAttribute('aria-label', labels.menuLabel || 'Navigation');
                drawer.innerHTML = '<div class="container yea-mobile-drawer__inner"></div>';
                header.appendChild(drawer);
            }

            return drawer;
        }

        function sanitizeClonedMenu(menu) {
            if (!menu) {
                return;
            }

            menu.classList.add('yea-mobile-nav-list');
            menu.querySelectorAll('.sub-menu').forEach(function(submenu) {
                submenu.classList.add('wp-block-navigation__submenu-container');
            });
            menu.removeAttribute('id');
            menu.removeAttribute('style');
            menu.removeAttribute('hidden');
            menu.setAttribute('aria-hidden', 'false');

            menu.querySelectorAll('[id]').forEach(function(element) {
                element.removeAttribute('id');
            });

            [menu].concat(Array.from(menu.querySelectorAll('*'))).forEach(function(element) {
                Array.from(element.attributes).forEach(function(attribute) {
                    if (attribute.name.indexOf('data-wp-') === 0) element.removeAttribute(attribute.name);
                });
            });

            menu.querySelectorAll('[style], [hidden]').forEach(function(element) {
                element.removeAttribute('style');
                element.removeAttribute('hidden');
            });

            menu.querySelectorAll('[aria-controls], [aria-expanded], [aria-haspopup], [data-wp-interactive], [data-wp-context], [data-wp-key], [data-wp-watch], [data-wp-on-async--click], [data-wp-on--click], [data-wp-bind--aria-expanded], [data-wp-bind--aria-label], [data-wp-class--has-child-selected], [data-wp-class--is-menu-open]').forEach(function(element) {
                element.removeAttribute('aria-controls');
                element.removeAttribute('aria-expanded');
                element.removeAttribute('aria-haspopup');
                element.removeAttribute('data-wp-interactive');
                element.removeAttribute('data-wp-context');
                element.removeAttribute('data-wp-key');
                element.removeAttribute('data-wp-watch');
                element.removeAttribute('data-wp-on-async--click');
                element.removeAttribute('data-wp-on--click');
                element.removeAttribute('data-wp-bind--aria-expanded');
                element.removeAttribute('data-wp-bind--aria-label');
                element.removeAttribute('data-wp-class--has-child-selected');
                element.removeAttribute('data-wp-class--is-menu-open');
            });

            menu.querySelectorAll('.wp-block-navigation__submenu-container, ul ul').forEach(function(submenu) {
                submenu.setAttribute('aria-hidden', 'false');
                submenu.classList.remove('is-menu-open');
                submenu.removeAttribute('hidden');
            });

            menu.querySelectorAll('.wp-block-navigation-submenu__toggle').forEach(function(button) { button.remove(); });
            menu.querySelectorAll('li').forEach(function(item) {
                if (Array.from(item.children).some(function(child) { return child.tagName === 'UL'; })) item.classList.add('yea-mobile-group');
            });
        }

        function renderMobileDrawer() {
            if (!menuDirty) return;
            const drawer = ensureMobileDrawer();
            const drawerInner = drawer.querySelector('.yea-mobile-drawer__inner');
            const desktopMenu = getDesktopMenu();

            if (!drawerInner) {
                return;
            }

            drawerInner.innerHTML = '';
            if (desktopMenu) {
                const clonedMenu = desktopMenu.cloneNode(true);
                clonedMenu.className = desktopMenu.className;
                sanitizeClonedMenu(clonedMenu);

                if (clonedMenu.querySelectorAll('a').length > 0) {
                    drawerInner.appendChild(clonedMenu);
                }
            }

            if (drawerInner.querySelectorAll('a').length === 0) {
                const fallbackMenu = buildFallbackMenuFromLinks();

                if (fallbackMenu) {
                    sanitizeClonedMenu(fallbackMenu);
                    drawerInner.appendChild(fallbackMenu);
                }
            }

            if (drawerInner.querySelectorAll('a').length === 0) return false;

            menuDirty = false;
        }

        function setMenuOpen(isOpen, restoreFocus) {
            const drawer = ensureMobileDrawer();
            const shouldOpen = isOpen && isMobileViewport();
            const wasOpen = header.classList.contains('menu-open');
            header.style.setProperty('--yea-header-height', header.offsetHeight + 'px');
            if (shouldOpen) renderMobileDrawer();
            header.classList.toggle('menu-open', shouldOpen);
            openButton.setAttribute('aria-expanded', String(shouldOpen));
            openButton.setAttribute('aria-label', shouldOpen ? (labels.closeMenu || 'Close menu') : (labels.openMenu || 'Open menu'));
            drawer.setAttribute('aria-hidden', String(!shouldOpen));
            drawer.hidden = !shouldOpen;
            // Core's desktop container remains intact. CSS suppresses it on mobile only.
            if (shouldOpen && !wasOpen) {
                returnFocus = document.activeElement;
                scrollLocks = [document.documentElement, document.body].map(function(element) {
                    const existed = element.classList.contains('has-modal-open');
                    element.classList.add('has-modal-open');
                    return {element: element, existed: existed};
                });
                inertRegions = Array.from(document.querySelectorAll('main, .site-footer, footer.wp-block-template-part'))
                    .filter(function(element) { return !element.contains(header); })
                    .map(function(element) {
                        const previous = element.inert;
                        element.inert = true;
                        return {element: element, previous: previous};
                    });
                openButton.focus();
            } else if (!shouldOpen && wasOpen) {
                inertRegions.forEach(function(region) { region.element.inert = region.previous; });
                scrollLocks.forEach(function(lock) { if (!lock.existed) lock.element.classList.remove('has-modal-open'); });
                inertRegions = [];
                scrollLocks = [];
                if (restoreFocus !== false && returnFocus && returnFocus.isConnected) returnFocus.focus();
                else if (drawer.contains(document.activeElement) || document.activeElement === openButton) {
                    const desktopLink = getMenuLinks(navigation)[0];
                    if (desktopLink) desktopLink.focus();
                }
            }
        }

        function toggleMenu() {
            setMenuOpen(!header.classList.contains('menu-open'));
        }

        openButton.addEventListener('click', function(event) {
            if (!isMobileViewport() || !header.classList.contains('yea-nav-ready')) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();

            if (typeof event.stopImmediatePropagation === 'function') {
                event.stopImmediatePropagation();
            }

            toggleMenu();
        }, true);

        const drawer = ensureMobileDrawer();

        drawer.addEventListener('click', function(event) {
            const link = event.target.closest('a, .wp-block-button__link');

            if (!link) {
                return;
            }

            if (isMobileViewport()) {
                setMenuOpen(false);
            }
        });

        document.addEventListener('keydown', function(event) {
            if (!header.classList.contains('menu-open')) return;
            if (event.key === 'Escape') {
                event.preventDefault();
                setMenuOpen(false);
            }
            if (event.key === 'Tab') {
                const items = [openButton].concat(Array.from(drawer.querySelectorAll('a[href], button:not([disabled]), [tabindex="0"]')))
                    .filter(function(element) { return element.getClientRects().length > 0; });
                const first = items[0];
                const last = items[items.length - 1];
                if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
                else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
            }
        });

        window.addEventListener('resize', function() {
            // Do not rebuild an open drawer: rotation/browser chrome must not lose focus.
            header.style.setProperty('--yea-header-height', header.offsetHeight + 'px');
            if (!isMobileViewport()) setMenuOpen(false, false);
        });

        if ('MutationObserver' in window) {
            const observer = new MutationObserver(function() {
                menuDirty = true;
            });

            observer.observe(navigation, {
                childList: true,
                subtree: true,
                attributes: true,
            });

        }

        renderMobileDrawer();
        if (!drawer.querySelector('a[href]')) return;
        openButton.setAttribute('aria-controls', drawer.id);
        header.classList.add('yea-nav-ready');
        setMenuOpen(false);
    });
})();

// Measure the artwork inside padded image files. Keep the original accessible image and link.
(function () {
    'use strict';

    function fitMark(img, copies) {
        const source = new URL(img.src, document.baseURI);
        if (/^i\d\.wp\.com$/.test(source.hostname) && source.pathname.startsWith('/' + location.host + '/')) {
            source.href = location.origin + source.pathname.slice(location.host.length + 1);
        }
        const probe = new Image();
        probe.crossOrigin = 'anonymous';
        probe.onload = function () {
            const canvas = document.createElement('canvas');
            const scale = 240 / Math.max(probe.width, probe.height);
            const w = canvas.width = Math.max(1, Math.round(probe.width * scale));
            const h = canvas.height = Math.max(1, Math.round(probe.height * scale));
            const ctx = canvas.getContext('2d', {willReadFrequently:true});
            if (!ctx) return;
            ctx.drawImage(probe, 0, 0, w, h);
            const pixels = ctx.getImageData(0, 0, w, h).data;
            let left = w, top = h, right = -1, bottom = -1;
            for (let y = 0; y < h; y++) {
                for (let x = 0; x < w; x++) {
                    const i = (y * w + x) * 4;
                    if (pixels[i+3] < 30 || Math.min(pixels[i],pixels[i+1],pixels[i+2]) > 240) continue;
                    left = Math.min(left, x);
                    right = Math.max(right, x);
                    top = Math.min(top, y);
                    bottom = Math.max(bottom, y);
                }
            }
            if (right < left || bottom < top) return;
            const bw = right - left + 1, bh = bottom - top + 1;
            // Fit within 156 x 84 and temper the visual weight of square marks.
            const zoom = Math.min(156 / bw, 84 / bh, 78 / Math.sqrt(bw * bh));
            const factor = zoom / Math.min(168 / w, 96 / h);
            const dx = (w - left - right - 1) * zoom / 2;
            const dy = (h - top - bottom - 1) * zoom / 2;
            for (const el of [img, ...copies]) {
                el.style.transform = 'translate(' + dx + 'px,' + dy + 'px) scale(' + factor + ')';
            }
        };
        probe.src = source.href;
    }

    function init() {
        const walls = document.querySelectorAll('.logo-wall-grid');
        if (!walls.length) return;
        const style = document.createElement('style');
        style.textContent = `
            .logo-wall-grid.yea-strip {
                display:flex!important; flex-wrap:nowrap!important; gap:0!important;
                overflow-x:auto; overflow-y:hidden; max-width:100%; padding:0!important; scrollbar-width:none;
                scroll-behavior:auto!important; direction:ltr; align-items:center;
            }
            .yea-strip::-webkit-scrollbar {display:none}
            .yea-strip > .logo-wall-card {
                flex:0 0 196px!important; box-sizing:border-box; margin:0!important;
                padding:0!important; display:grid; place-items:center; overflow:hidden;
                height:116px; min-height:0;
            }
            .yea-strip .logo-wall-card :is(.partner-logo-frame,figure,a) {
                display:grid; place-items:center; width:168px; height:96px;
                margin:0!important; overflow:hidden;
            }
            .yea-strip .logo-wall-card a:focus-visible {outline-offset:-3px}
            .logo-wall-grid.yea-strip .logo-wall-card img {
                width:168px!important; height:96px!important; max-width:none!important;
                max-height:none!important; object-fit:contain!important; transform-origin:center;
            }
            .yea-strip-control {
                display:block; margin:8px auto 0; cursor:pointer; color:inherit;
                background:transparent; border:1px solid currentColor; border-radius:50%;
                width:36px; height:36px; padding:0; font-size:14px;
            }`;
        document.head.appendChild(style);
        walls.forEach(function (wall) {
            const cards = Array.from(wall.querySelectorAll(':scope > .logo-wall-card'));
            if (cards.length < 2 || wall.classList.contains('yea-strip')) return;
            wall.classList.add('yea-strip');
            wall.tabIndex = 0;
            const motion = matchMedia('(prefers-reduced-motion: reduce)');
            const repeat = cards.map(function (card) {
                const copy = card.cloneNode(true);
                copy.dataset.partnerRepeat = 'true';
                copy.setAttribute('aria-hidden', 'true');
                copy.removeAttribute('id');
                copy.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
                copy.querySelectorAll('a').forEach(el => el.tabIndex = -1);
                wall.appendChild(copy);
                return copy;
            });
            cards.forEach(function (card, i) {
                const img = card.querySelector('img');
                if (!img) return;
                const copy = repeat[i].querySelector('img');
                img.loading = copy.loading = 'eager';
                fitMark(img, [copy]);
            });
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'yea-strip-control';
            wall.after(button);
            let period = repeat[0].offsetLeft - cards[0].offsetLeft;
            new ResizeObserver(() => {
                period = repeat[0].offsetLeft - cards[0].offsetLeft;
            }).observe(wall);
            let paused = motion.matches, hovered = false, touched = false, visible = true;
            let last = 0, frame = 0, fraction = 0;
            function step(now) {
                const delta = last ? Math.min(64, now - last) : 0;
                last = now;
                fraction += delta * 0.032;
                const distance = Math.floor(fraction);
                fraction -= distance;
                if (distance && period > 0) wall.scrollLeft = (wall.scrollLeft + distance) % period;
                frame = requestAnimationFrame(step);
            }
            function sync() {
                cancelAnimationFrame(frame);
                last = 0;
                button.textContent = paused ? '▶' : 'Ⅱ';
                button.setAttribute('aria-label', paused ? 'Play partner logos' : 'Pause partner logos');
                if (!paused && !hovered && !touched && visible && !wall.matches(':focus-within')) {
                    frame = requestAnimationFrame(step);
                }
            }
            button.onclick = function () { paused = !paused; sync(); };
            wall.addEventListener('pointerenter', e => { hovered = e.pointerType === 'mouse'; sync(); });
            wall.addEventListener('pointerleave', () => { hovered = false; sync(); });
            wall.addEventListener('touchstart', () => { touched = true; sync(); }, {passive:true});
            for (const event of ['touchend','touchcancel']) {
                wall.addEventListener(event, () => { touched = false; sync(); });
            }
            wall.addEventListener('focusin', sync);
            wall.addEventListener('focusout', () => queueMicrotask(sync));
            motion.addEventListener('change', () => { paused = motion.matches; sync(); });
            new IntersectionObserver(entries => { visible = entries[0].isIntersecting; sync(); }).observe(wall);
            sync();
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
