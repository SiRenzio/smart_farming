/* Smart Farming UI helpers — presentation only.
 * Loaded in <head> (no defer) so window.alert is replaced before page scripts run.
 * Never calls backend endpoints itself.
 */
(function () {
    'use strict';

    var SF = window.SF = window.SF || {};
    var ICONS = { success: 'fa-circle-check', warning: 'fa-triangle-exclamation', danger: 'fa-circle-exclamation', info: 'fa-circle-info' };
    var recent = [];

    function stack() {
        var s = document.getElementById('toast-stack');
        if (!s) {
            s = document.createElement('div');
            s.id = 'toast-stack';
            s.className = 'toast-stack';
            s.setAttribute('role', 'status');
            s.setAttribute('aria-live', 'polite');
            document.body.appendChild(s);
        }
        return s;
    }

    function guessType(text) {
        var t = String(text || '').toLowerCase();
        if (/(error|fail|could not|cannot|unable|invalid|not supported|denied)/.test(t)) return 'danger';
        if (/(warning|please|first|already|no more|all available)/.test(t)) return 'warning';
        if (/(success|saved|added|updated|connected|disconnected|deployed|reset|switched|registered)/.test(t)) return 'success';
        return 'info';
    }

    /* SF.toast(message, {type, html, duration}) */
    SF.toast = function (message, opts) {
        opts = opts || {};
        var type = opts.type || guessType(message);
        var run = function () {
            var el = document.createElement('div');
            el.className = 'toast ' + type;
            var icon = document.createElement('i');
            icon.className = 'fas ' + (ICONS[type] || ICONS.info);
            icon.setAttribute('aria-hidden', 'true');
            var body = document.createElement('div');
            body.className = 'toast-body';
            if (opts.html) body.innerHTML = message; else body.textContent = message;
            var close = document.createElement('button');
            close.type = 'button';
            close.className = 'toast-close';
            close.setAttribute('aria-label', 'Dismiss');
            close.innerHTML = '<i class="fas fa-xmark" aria-hidden="true"></i>';
            el.appendChild(icon); el.appendChild(body); el.appendChild(close);
            stack().appendChild(el);

            var timer;
            var dismiss = function () {
                clearTimeout(timer);
                el.classList.add('is-leaving');
                setTimeout(function () { el.remove(); }, 220);
            };
            close.addEventListener('click', dismiss);
            var duration = opts.duration || (type === 'danger' ? 7000 : 4500);
            timer = setTimeout(dismiss, duration);
            el.addEventListener('mouseenter', function () { clearTimeout(timer); });
            el.addEventListener('mouseleave', function () { timer = setTimeout(dismiss, 2000); });
        };
        recent.push({ m: message, t: type, h: !!opts.html, at: Date.now() });
        if (document.body) run(); else document.addEventListener('DOMContentLoaded', run);
    };

    /* alert() -> toast. A toast shown right before a redirect is replayed on the next page. */
    window.alert = function (msg) { SF.toast(String(msg)); };

    window.addEventListener('pagehide', function () {
        var fresh = recent.filter(function (r) { return Date.now() - r.at < 2500; });
        if (fresh.length) {
            try { sessionStorage.setItem('sf.toasts', JSON.stringify(fresh)); } catch (e) {}
        }
    });

    /* ---------- Confirm dialog ---------- */
    SF.confirm = function (o) {
        return new Promise(function (resolve) {
            var prev = document.activeElement;
            var layer = document.createElement('div');
            layer.className = 'confirm-layer';
            layer.innerHTML =
                '<div class="confirm-box' + (o.danger ? ' is-danger' : '') + '" role="alertdialog" aria-modal="true" aria-labelledby="cf-title" aria-describedby="cf-body">' +
                '<div class="confirm-icon"><i class="fas ' + (o.danger ? 'fa-triangle-exclamation' : 'fa-circle-question') + '" aria-hidden="true"></i></div>' +
                '<h2 id="cf-title"></h2><p id="cf-body"></p>' +
                '<div class="confirm-actions">' +
                '<button type="button" class="btn btn-ghost" data-act="cancel"></button>' +
                '<button type="button" class="btn ' + (o.danger ? 'btn-danger' : 'btn-primary') + '" data-act="ok"></button>' +
                '</div></div>';
            layer.querySelector('#cf-title').textContent = o.title || 'Are you sure?';
            layer.querySelector('#cf-body').textContent = o.body || '';
            layer.querySelector('[data-act="cancel"]').textContent = o.cancel || 'Cancel';
            layer.querySelector('[data-act="ok"]').textContent = o.ok || 'Confirm';
            document.body.appendChild(layer);
            document.body.classList.add('modal-open');

            var buttons = layer.querySelectorAll('button');
            var done = function (val) {
                layer.remove();
                document.body.classList.remove('modal-open');
                document.removeEventListener('keydown', onKey, true);
                if (prev && prev.focus) prev.focus();
                resolve(val);
            };
            var onKey = function (e) {
                if (e.key === 'Escape') { e.preventDefault(); done(false); }
                if (e.key === 'Tab') { // trap focus between the two buttons
                    var first = buttons[0], last = buttons[buttons.length - 1];
                    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
                }
            };
            document.addEventListener('keydown', onKey, true);
            layer.addEventListener('click', function (e) {
                if (e.target === layer) return done(false);
                var b = e.target.closest('button');
                if (b) done(b.dataset.act === 'ok');
            });
            (o.danger ? buttons[0] : buttons[1]).focus();
        });
    };

    /* Confirmation rules: [{ sel, title, body, ok, danger }]. Pages push to SF.confirmRules.
       Elements with data-confirm="Title|Body|OK label" also qualify. */
    SF.confirmRules = SF.confirmRules || [];

    function ruleFor(el) {
        if (!el || !el.closest) return null;
        var tagged = el.closest('[data-confirm]');
        if (tagged) {
            var p = tagged.getAttribute('data-confirm').split('|');
            return { el: tagged, rule: { title: p[0], body: p[1], ok: p[2], danger: tagged.hasAttribute('data-danger') } };
        }
        for (var i = 0; i < SF.confirmRules.length; i++) {
            var r = SF.confirmRules[i];
            if (r.event === 'submit') continue;
            var hit = el.closest(r.sel);
            if (hit) return { el: hit, rule: r };
        }
        return null;
    }

    // Capture phase on window: runs before inline onclick handlers and page listeners.
    window.addEventListener('click', function (e) {
        var found = ruleFor(e.target);
        if (!found) return;
        var el = found.el;
        if (el.disabled) return;
        if (el.__sfConfirmed) { el.__sfConfirmed = false; return; }
        e.preventDefault();
        e.stopImmediatePropagation();
        var rule = found.rule;
        SF.confirm({
            title: typeof rule.title === 'function' ? rule.title(el) : rule.title,
            body: typeof rule.body === 'function' ? rule.body(el) : rule.body,
            ok: rule.ok, danger: rule.danger
        }).then(function (yes) {
            if (!yes) return;
            el.__sfConfirmed = true;
            el.click();
        });
    }, true);

    window.addEventListener('submit', function (e) {
        var form = e.target;
        var rule = null;
        for (var i = 0; i < SF.confirmRules.length; i++) {
            var r = SF.confirmRules[i];
            if (r.event === 'submit' && form.matches(r.sel)) { rule = r; break; }
        }
        if (!rule) return;
        if (form.__sfConfirmed) { form.__sfConfirmed = false; return; }
        e.preventDefault();
        e.stopImmediatePropagation();
        var submitter = e.submitter || null;
        SF.confirm({
            title: typeof rule.title === 'function' ? rule.title(form) : rule.title,
            body: typeof rule.body === 'function' ? rule.body(form) : rule.body,
            ok: rule.ok, danger: rule.danger
        }).then(function (yes) {
            if (!yes) return;
            form.__sfConfirmed = true;
            if (form.requestSubmit) form.requestSubmit(submitter); else form.submit();
        });
    }, true);

    /* Loading state on real (non-AJAX) POST submits: prevents double posts. */
    window.addEventListener('submit', function (e) {
        var form = e.target;
        if ((form.getAttribute('method') || '').toLowerCase() !== 'post') return;
        var btn = e.submitter || form.querySelector('[type="submit"]');
        setTimeout(function () {
            if (e.defaultPrevented || !btn) return;
            btn.classList.add('is-loading');
            btn.setAttribute('aria-busy', 'true');
            btn.disabled = true;
        }, 0);
    }, false);

    /* Inline validation: show the browser's message under the field. */
    document.addEventListener('invalid', function (e) {
        var f = e.target;
        if (!f.closest || !f.closest('form')) return;
        f.setAttribute('aria-invalid', 'true');
        var holder = f.closest('.form-group, .field') || f.parentNode;
        var msg = holder.querySelector('.field-error');
        if (!msg) {
            msg = document.createElement('p');
            msg.className = 'field-error';
            msg.id = (f.id || f.name || 'f') + '-error';
            holder.appendChild(msg);
            f.setAttribute('aria-describedby', msg.id);
        }
        msg.textContent = f.validationMessage;
        var form = f.closest('form');
        if (!form.__sfFocused) {
            form.__sfFocused = true;
            f.focus();
            setTimeout(function () { form.__sfFocused = false; }, 0);
        }
    }, true);

    document.addEventListener('input', function (e) {
        var f = e.target;
        if (f.getAttribute && f.getAttribute('aria-invalid') === 'true' && f.checkValidity && f.checkValidity()) {
            f.removeAttribute('aria-invalid');
            var holder = f.closest('.form-group, .field') || f.parentNode;
            var msg = holder && holder.querySelector('.field-error');
            if (msg) msg.remove();
        }
    }, true);

    /* Password show / hide: <button class="pw-toggle" aria-controls="inputId"> */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest && e.target.closest('.pw-toggle');
        if (!btn) return;
        var input = document.getElementById(btn.getAttribute('aria-controls'));
        if (!input) return;
        var show = input.type === 'password';
        var start = input.selectionStart, end = input.selectionEnd;
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.title = show ? 'Hide password' : 'Show password';
        var icon = btn.querySelector('i');
        if (icon) { icon.classList.toggle('fa-eye', !show); icon.classList.toggle('fa-eye-slash', show); }
        if (e.detail > 0) { // mouse/touch: keep typing in the field
            input.focus();
            try { input.setSelectionRange(start, end); } catch (err) {}
        }
    });
    // Never submit (or let the browser store) a revealed password as plain text.
    window.addEventListener('submit', function (e) {
        e.target.querySelectorAll && e.target.querySelectorAll('.pw-toggle[aria-pressed="true"]').forEach(function (b) {
            var input = document.getElementById(b.getAttribute('aria-controls'));
            if (input) input.type = 'password';
            b.setAttribute('aria-pressed', 'false');
            b.setAttribute('aria-label', 'Show password');
            var i = b.querySelector('i'); if (i) { i.classList.add('fa-eye'); i.classList.remove('fa-eye-slash'); }
        });
    }, true);

    /* Brief highlight when a live value changes in place. */
    SF.flash = function (el) {
        if (!el) return;
        el.classList.remove('flash');
        void el.offsetWidth;
        el.classList.add('flash');
    };

    var LIVE = '.stat-info h3, .level-text, [data-live]';

    /* Decorative Font Awesome icons are hidden from screen readers. */
    function hideIcons(root) {
        (root.querySelectorAll ? root : document).querySelectorAll('i.fas, i.fa, i.fa-solid, i.far').forEach(function (i) {
            if (!i.hasAttribute('aria-hidden') && !i.hasAttribute('aria-label')) i.setAttribute('aria-hidden', 'true');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        hideIcons(document);
        // Replay toasts carried over from the previous page.
        try {
            var carried = JSON.parse(sessionStorage.getItem('sf.toasts') || '[]');
            sessionStorage.removeItem('sf.toasts');
            carried.forEach(function (r) { SF.toast(r.m, { type: r.t, html: r.h }); });
        } catch (e) {}

        // Server-rendered success messages become toasts (links kept).
        document.querySelectorAll('.success-message').forEach(function (m) {
            var html = m.innerHTML.replace(/<i[^>]*><\/i>/g, '').trim();
            SF.toast(html, { type: 'success', html: true, duration: m.querySelector('a') ? 9000 : 4500 });
            m.remove();
        });

        // Legacy .success-toast nodes (failsafe.js, view_tank_data.js) re-homed into the stack.
        var seen = new WeakSet();
        var adopt = function (n) {
            if (seen.has(n)) return;
            seen.add(n);
            var text = n.textContent.trim();
            if (text) SF.toast(text);
        };
        document.querySelectorAll('.success-toast').forEach(adopt);

        var lastText = new WeakMap();
        new MutationObserver(function (muts) {
            muts.forEach(function (m) {
                m.addedNodes.forEach(function (n) {
                    if (n.nodeType !== 1) return;
                    if (n.matches('.success-toast')) adopt(n);
                    else if (n.querySelector) {
                        var t = n.querySelector('.success-toast');
                        if (t) adopt(t);
                    }
                });
                var target = m.target.nodeType === 1 ? m.target : m.target.parentElement;
                var live = target && target.closest && target.closest(LIVE);
                if (live) {
                    var txt = live.textContent;
                    var prev = lastText.get(live);
                    if (prev !== undefined && prev !== txt && txt.indexOf('--') === -1) SF.flash(live);
                    lastText.set(live, txt);
                }
            });
        }).observe(document.body, { childList: true, subtree: true, characterData: true });
    });
})();
