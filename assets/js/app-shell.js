// App shell: drawer, collapsible rail, user menu, connection pill. UI only.
// Reads one existing read-only endpoint (fetch_sensor.php) for the connection pill.

// Keyboard access for click-only controls marked role="button" (e.g. modal close icons).
document.addEventListener('keydown', function (e) {
    var el = e.target;
    if (!el || !el.getAttribute || el.getAttribute('role') !== 'button' || el.tagName === 'BUTTON') return;
    if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        el.click();
    }
});

(function () {
    'use strict';
    var app = document.getElementById('app');
    if (!app) return;
    var root = document.documentElement;

    /* ---------- Mobile drawer with focus trap ---------- */
    var menuBtn = document.getElementById('menuBtn');
    var sidebar = document.getElementById('sidebar');

    function focusables() {
        return Array.prototype.filter.call(
            sidebar.querySelectorAll('a[href], button:not([disabled])'),
            function (el) { return el.offsetParent !== null; }
        );
    }

    function setOpen(open) {
        app.classList.toggle('nav-open', open);
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            var f = focusables();
            if (f[0]) setTimeout(function () { f[0].focus(); }, 50);
        } else {
            menuBtn.focus();
        }
    }

    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', function () { setOpen(!app.classList.contains('nav-open')); });
        document.querySelectorAll('[data-nav-close]').forEach(function (el) {
            el.addEventListener('click', function () { setOpen(false); });
        });
        document.addEventListener('keydown', function (e) {
            if (!app.classList.contains('nav-open')) return;
            if (e.key === 'Escape') { setOpen(false); return; }
            if (e.key === 'Tab') {
                var f = focusables();
                if (!f.length) return;
                var first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });
    }

    /* ---------- Collapsible rail (desktop), remembered ---------- */
    var collapseBtn = document.getElementById('collapseBtn');
    function syncCollapse() {
        var c = root.classList.contains('sb-collapsed');
        if (!collapseBtn) return;
        collapseBtn.setAttribute('aria-pressed', c ? 'true' : 'false');
        collapseBtn.setAttribute('aria-label', c ? 'Expand menu' : 'Collapse menu');
    }
    if (collapseBtn) {
        syncCollapse();
        collapseBtn.addEventListener('click', function () {
            var c = root.classList.toggle('sb-collapsed');
            try { localStorage.setItem('sf.sidebar', c ? 'collapsed' : 'expanded'); } catch (e) {}
            syncCollapse();
            // Let charts and maps re-measure after the width change.
            setTimeout(function () { window.dispatchEvent(new Event('resize')); }, 220);
        });
    }

    /* ---------- User menu ---------- */
    var userBtn = document.getElementById('userMenuBtn');
    var userMenu = document.getElementById('userMenu');
    if (userBtn && userMenu) {
        var closeMenu = function (focusBtn) {
            userMenu.hidden = true;
            userBtn.setAttribute('aria-expanded', 'false');
            if (focusBtn) userBtn.focus();
        };
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = userMenu.hidden;
            userMenu.hidden = !open;
            userBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) { var a = userMenu.querySelector('a'); if (a) a.focus(); }
        });
        document.addEventListener('click', function (e) {
            if (!userMenu.hidden && !userMenu.contains(e.target)) closeMenu(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !userMenu.hidden) closeMenu(true);
        });
    }

    /* ---------- Unread count mirrored onto the sidebar item ---------- */
    var count = document.getElementById('notification-count');
    var navBadge = document.getElementById('navNotifBadge');
    if (count && navBadge) {
        var mirror = function () {
            var n = count.textContent.trim();
            var visible = count.style.display !== 'none' && n !== '' && n !== '0';
            navBadge.textContent = visible ? n : '';
            var bell = document.getElementById('notificationBell');
            if (bell) bell.setAttribute('aria-label', visible ? 'Notifications, ' + n + ' unread' : 'Notifications');
        };
        new MutationObserver(mirror).observe(count, { childList: true, characterData: true, subtree: true, attributes: true, attributeFilter: ['style'] });
        mirror();
    }

    /* ---------- Sensor summary poll (read-only fetch_sensor.php) ----------
       Feeds the dashboard via the sf:sensors event; renders a pill only if #connPill exists. */
    var pill = document.getElementById('connPill');
    {
        var label = pill && pill.querySelector('.conn-label');
        var render = function (cls, text) {
            if (!pill) return;
            pill.className = 'pill conn-pill ' + cls;
            label.textContent = text;
            pill.title = text;
            pill.hidden = false;
        };
        var check = function () {
            fetch('../api/fetch_sensor.php', { credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (rows) {
                    var mine = (rows || []).filter(function (s) { return s.isRegistered == 1; });
                    var online = mine.filter(function (s) { return s.sensorStatus == 1; }).length;
                    window.SF && (window.SF.sensorSummary = { total: mine.length, online: online, rows: mine });
                    document.dispatchEvent(new CustomEvent('sf:sensors', { detail: { total: mine.length, online: online, rows: mine } }));
                    if (!mine.length) render('pill-muted', 'No sensors yet');
                    else if (online === 0) render('pill-danger', 'All sensors offline');
                    else if (online < mine.length) render('pill-warn', online + ' of ' + mine.length + ' online');
                    else render('pill-ok badge-live', online + (online === 1 ? ' sensor online' : ' sensors online'));
                })
                .catch(function () { render('pill-muted', 'Status unavailable'); });
        };
        check();
        setInterval(check, 30000);
    }
})();
