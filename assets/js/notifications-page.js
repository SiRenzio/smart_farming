/* Full notifications list. Reads api/fetch_notifications.php (read-only, latest 25).
 * "Mark all as read" uses the same endpoint the bell already uses. */
(function () {
    'use strict';
    var list = document.getElementById('notifPageList');
    var meta = document.getElementById('notifMeta');
    var fmt = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' });
    var data = [];
    var filter = 'all';

    function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }
    function isWarn(m) { return /disconnect|offline|fail|error|low|stuck/i.test(m); }

    function render() {
        var rows = data.filter(function (n) {
            if (filter === 'unread') return n.isRead == 0;
            if (filter === 'warn') return isWarn(n.message);
            return true;
        });
        var unread = data.filter(function (n) { return n.isRead == 0; }).length;
        meta.textContent = data.length + ' notifications · ' + unread + ' unread';
        document.getElementById('markAllRead').disabled = unread === 0;
        if (!rows.length) {
            list.innerHTML = '<li class="empty-state"><div class="empty-icon"><i class="fas fa-bell" aria-hidden="true"></i></div><h3>Nothing here</h3><p>' +
                (filter === 'all' ? 'Sensor and tank events will appear here.' : 'No notifications match this view.') + '</p></li>';
            return;
        }
        list.innerHTML = rows.map(function (n) {
            var w = isWarn(n.message);
            var d = new Date(String(n.createdAt).replace(' ', 'T'));
            return '<li class="notif-row' + (n.isRead == 0 ? ' is-unread' : '') + '">' +
                '<span class="n-icon ' + (w ? 'is-warn' : 'is-info') + '"><i class="fas ' + (w ? 'fa-triangle-exclamation' : 'fa-circle-info') + '" aria-hidden="true"></i></span>' +
                '<div class="n-body"><p>' + esc(n.message) + '</p><time datetime="' + esc(n.createdAt) + '">' + (isNaN(d) ? esc(n.createdAt) : fmt.format(d)) + '</time></div>' +
                (n.isRead == 0 ? '<span class="pill pill-ok">New</span>' : '') + '</li>';
        }).join('');
    }

    function load() {
        fetch('../api/fetch_notifications.php?last_id=0', { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) { data = Array.isArray(d) ? d : []; render(); })
            .catch(function () {
                meta.textContent = '';
                list.innerHTML = '<li class="empty-state"><div class="empty-icon"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i></div><h3>Notifications could not load</h3><p>Check the connection to the farm server, then refresh the page.</p></li>';
            });
    }

    document.querySelectorAll('.seg-btn').forEach(function (b) {
        b.addEventListener('click', function () {
            filter = b.dataset.filter;
            document.querySelectorAll('.seg-btn').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
            render();
        });
    });

    document.getElementById('markAllRead').addEventListener('click', function () {
        var btn = this;
        btn.classList.add('is-loading');
        fetch('../api/update_notification_indicator.php', { method: 'POST', credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function () {
                data.forEach(function (n) { n.isRead = 1; });
                render();
                var c = document.getElementById('notification-count');
                if (c) c.style.display = 'none';
                document.querySelectorAll('.notif-item.unread').forEach(function (i) { i.classList.remove('unread'); });
                window.SF && SF.toast('All notifications marked as read.', { type: 'success' });
            })
            .catch(function () { window.SF && SF.toast('Could not mark notifications as read. Try again.', { type: 'danger' }); })
            .finally(function () { btn.classList.remove('is-loading'); });
    });

    load();
    setInterval(load, 30000);
})();
