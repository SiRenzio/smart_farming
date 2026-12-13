/* Sensors page extras (presentation only):
 * - Draws the active nutrition set's N / P / K targets on every nutrient chart
 *   that sensors.js creates (via the sfBands plugin in chart-theme.js).
 * Reads read-only endpoints: get_active_nutritionsets.php, fetch_nutrition_set.php.
 */
(function () {
    'use strict';
    if (!window.Chart) return;
    var bands = null;

    function apply() {
        if (!bands) return;
        document.querySelectorAll('canvas[id^="chart-"]').forEach(function (cv) {
            var ch = Chart.getChart(cv);
            if (!ch || ch.__sfBandsSet) return;
            ch.config.options.plugins = ch.config.options.plugins || {}; ch.config.options.plugins.sfBands = bands;
            ch.__sfBandsSet = true;
            ch.update('none');
        });
    }

    fetch('../api/get_active_nutritionsets.php', { credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (r) {
            var id = r && r.active && r.active[0];
            if (!id) return null;
            return fetch('../api/fetch_nutrition_set.php?setID=' + encodeURIComponent(id), { credentials: 'same-origin' }).then(function (x) { return x.json(); });
        })
        .then(function (s) {
            var n = s && s.nutrition;
            if (!n) return;
            bands = [];
            [['soilN', 'N target'], ['soilP', 'P target'], ['soilK', 'K target']].forEach(function (k) {
                var v = parseFloat(n[k[0]]);
                if (!isNaN(v) && v > 0) bands.push({ from: v, to: v, label: k[1] + ' ' + v });
            });
            apply();
            var root = document.getElementById('carousel-inner') || document.body;
            new MutationObserver(function () { setTimeout(apply, 50); }).observe(root, { childList: true, subtree: true });
        })
        .catch(function () { /* targets are optional */ });
})();
