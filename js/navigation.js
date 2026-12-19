/* Sector mega menu: hover/click panels, mobile sheet, Escape and outside-click handling. */
(function () {
    function init() {
        document.querySelectorAll('.yea-sector-nav').forEach(function(nav) {
            const mobile = nav.querySelector('.yea-sector-mobile');
            const toggles = Array.from(nav.querySelectorAll('.yea-sector-toggle'));
            const viewport = window.matchMedia('(max-width: 1024px)');
            const header = nav.closest('.site-header');
            let openToggle = null;
            function closePanel(restore) {
                if (!openToggle) return;
                const old = openToggle;
                document.getElementById(old.getAttribute('aria-controls')).hidden = true;
                old.setAttribute('aria-expanded','false');
                openToggle = null;
                if (restore) old.focus();
            }
            function setMobile(open, restore) {
                nav.classList.toggle('is-open',open);
                mobile.setAttribute('aria-expanded',String(open));
                if (header) nav.style.setProperty('--yea-sector-header-height',header.offsetHeight+'px');
                if (!open) closePanel(false);
                if (restore) mobile.focus();
            }
            mobile.addEventListener('click',function(){setMobile(!nav.classList.contains('is-open'),false);});
            const hoverViewport = window.matchMedia('(min-width: 1025px) and (any-hover: hover) and (any-pointer: fine)');
            let hoverTimer = null;
            function cancelHoverClose() {
                window.clearTimeout(hoverTimer);
                hoverTimer = null;
            }
            function openPanel(toggle) {
                cancelHoverClose();
                if (openToggle === toggle) return;
                closePanel(false);
                document.getElementById(toggle.getAttribute('aria-controls')).hidden = false;
                toggle.setAttribute('aria-expanded','true');
                openToggle = toggle;
            }
            function scheduleHoverClose() {
                cancelHoverClose();
                hoverTimer = window.setTimeout(function() {
                    if (openToggle && !openToggle.closest('.yea-sector-top').contains(document.activeElement)) closePanel(false);
                }, 240);
            }
            toggles.forEach(function(toggle) {
                const item = toggle.closest('.yea-sector-top');
                item.addEventListener('pointerenter',function(e) {
                    if (hoverViewport.matches && e.pointerType === 'mouse') openPanel(toggle);
                });
                item.addEventListener('pointerleave',function(e) {
                    if (hoverViewport.matches && e.pointerType === 'mouse' && openToggle === toggle) scheduleHoverClose();
                });
                toggle.addEventListener('click',function(){
                    cancelHoverClose();
                    if (openToggle === toggle) closePanel(false);
                    else openPanel(toggle);
                });
            });
            nav.querySelectorAll('.yea-sector-top:not(.has-sectors)').forEach(function(item) {
                item.addEventListener('pointerenter',function(e) {
                    if (hoverViewport.matches && e.pointerType === 'mouse') scheduleHoverClose();
                });
            });
            hoverViewport.addEventListener('change',function(){cancelHoverClose(); closePanel(false);});
            if (header) header.addEventListener('yea:header-hide',function(){cancelHoverClose(); closePanel(false);});
            document.addEventListener('pointerdown',function(e){
                if (!nav.contains(e.target)) { closePanel(false); if (viewport.matches) setMobile(false,false); }
            });
            document.addEventListener('keydown',function(e){
                if (e.key !== 'Escape') return;
                if (openToggle) { e.preventDefault(); closePanel(true); }
                else if (nav.classList.contains('is-open')) { e.preventDefault(); setMobile(false,true); }
            });
            nav.addEventListener('focusout',function(e){
                if (!viewport.matches && e.relatedTarget && !nav.contains(e.relatedTarget)) closePanel(false);
            });
            viewport.addEventListener('change',function(){setMobile(false,false);});
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init);
    else init();
})();
