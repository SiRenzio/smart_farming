/**
 * "Add a plant" modal on My plants.
 * The form still saves through pages/add_plant.php: we POST it with fetch, read that page's
 * .success-message / .error-message, and reload My plants on success.
 */
(function () {
    'use strict';
    var dialog = document.getElementById('addPlantDialog');
    var form = document.getElementById('addPlantForm');
    if (!dialog || !form || typeof dialog.showModal !== 'function') return;

    var errorBox = form.querySelector('.sf-dialog-error');
    var saveBtn = form.querySelector('.submit-btn');
    var nameInput = document.getElementById('plantName');

    function showError(text) {
        errorBox.textContent = text;
        errorBox.hidden = false;
    }
    function setBusy(busy) {
        saveBtn.classList.toggle('is-loading', busy);
        saveBtn.setAttribute('aria-busy', busy ? 'true' : 'false');
        saveBtn.disabled = busy || nameInput.value.trim() === '';
    }
    function open() {
        errorBox.hidden = true;
        dialog.showModal();
        nameInput.focus();
    }

    document.addEventListener('click', function (e) {
        var opener = e.target.closest('[data-open="addPlantDialog"]');
        if (opener) { e.preventDefault(); open(); return; }
        if (e.target.closest('#addPlantDialog [data-close]')) dialog.close();
    });

    // Click on the backdrop (outside the box) closes the dialog.
    dialog.addEventListener('click', function (e) {
        if (e.target === dialog) dialog.close();
    });

    dialog.addEventListener('close', function () {
        form.reset();
        errorBox.hidden = true;
        setBusy(false);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        errorBox.hidden = true;
        setBusy(true);
        fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
            .then(function (r) { return r.text(); })
            .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var ok = doc.querySelector('.success-message');
                if (ok) {
                    var link = ok.querySelector('a[href*="add_nutrition.php"]');
                    var name = nameInput.value.trim();
                    var msg = 'Plant added: ' + name.replace(/[&<>"]/g, function (c) {
                        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
                    }) + '.';
                    if (link) msg += ' <a href="' + link.getAttribute('href') + '">Add a nutrition set</a>';
                    if (window.SF && SF.toast) SF.toast(msg, { type: 'success', html: true, duration: 9000 });
                    location.replace('plants.php');
                    return;
                }
                var err = doc.querySelector('.error-message');
                showError(err ? err.textContent.replace(/\s+/g, ' ').trim() : 'Couldn\'t save the plant. Please try again.');
                setBusy(false);
                nameInput.focus();
            })
            .catch(function () {
                showError('Couldn\'t save the plant. Check your connection and try again.');
                setBusy(false);
            });
    });

    if (location.hash === '#add-plant') {
        history.replaceState(null, '', location.pathname + location.search);
        open();
    }
})();
