/* Dashboard overview: KPI tiles, moisture trend, recent alerts, tank gauge states.
 * Presentation only. Reads existing read-only endpoints:
 *   fetch_sensor_data.php?type=visual, get_active_nutritionsets.php,
 *   fetch_nutrition_set.php, fetch_notifications.php
 * Sensor counts come from the shell's fetch_sensor.php poll (sf:sensors event).
 */
(function () {
    'use strict';

    var $ = function (id) { return document.getElementById(id); };
    var nf = new Intl.NumberFormat(undefined, { maximumFractionDigits: 1 });
    var timeFmt = new Intl.DateTimeFormat(undefined, { hour: 'numeric', minute: '2-digit' });
    var dayFmt = new Intl.DateTimeFormat(undefined, { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });

    function setText(el, html) { if (el) el.innerHTML = html; }
    function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }
    function parseDate(s) { return s ? new Date(String(s).replace(' ', 'T')) : null; }
    function getJSON(url) { return fetch(url, { credentials: 'same-origin' }).then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); }); }

    /* ---------- Active sensors (from the shell poll) ---------- */
    document.addEventListener('sf:sensors', function (e) {
        var d = e.detail;
        setText($('kpiSensors'), d.total ? d.online + '<small>/ ' + d.total + '</small>' : '0');
    });

    /* ---------- Active nutrition set → moisture target band ---------- */
    var target = getJSON('../api/get_active_nutritionsets.php')
        .then(function (r) {
            var id = r && r.active && r.active[0];
            if (!id) { setText($('kpiNutrition'), 'None'); setText($('kpiNutritionSub'), 'Pick a set on My plants'); return null; }
            return getJSON('../api/fetch_nutrition_set.php?setID=' + encodeURIComponent(id)).then(function (s) {
                var n = s && s.nutrition;
                if (!n) { setText($('kpiNutrition'), 'None'); return null; }
                setText($('kpiNutrition'), esc(n.nutritionSetName));
                $('kpiNutrition').title = n.nutritionSetName;
                if (r.active.length > 1) setText($('kpiNutritionSub'), '+' + (r.active.length - 1) + ' more in use');
                return n;
            });
        })
        .catch(function () { setText($('kpiNutrition'), '—'); setText($('kpiNutritionSub'), 'Could not load'); return null; });

    /* ---------- Moisture KPI + trend chart ---------- */
    var chart = null;

    function trendState(msg) {
        var wrap = $('trendWrap');
        var sk = wrap.querySelector('.skeleton');
        if (sk) sk.remove();
        var old = wrap.querySelector('.empty-state');
        if (old) old.remove();
        if (msg) {
            $('moistureTrend').hidden = true;
            var div = document.createElement('div');
            div.className = 'empty-state';
            div.innerHTML = msg;
            wrap.appendChild(div);
        } else {
            $('moistureTrend').hidden = false;
        }
    }

    function loadMoisture() {
        Promise.all([getJSON('../api/fetch_sensor_data.php?type=visual'), target]).then(function (res) {
            var rows = Array.isArray(res[0]) ? res[0] : [];
            var set = res[1];
            var vals = rows.map(function (r) { return parseFloat(r.SoilMois); }).filter(function (v) { return !isNaN(v); });

            if (!vals.length) {
                setText($('kpiMoisture'), '—');
                setText($('kpiMoistureSub'), 'No readings yet');
                trendState('<div class="empty-icon"><i class="fas fa-droplet" aria-hidden="true"></i></div><h3>No moisture readings yet</h3><p>Deploy a sensor and readings will chart here.</p><a href="manage_sensors.php" class="btn btn-primary">Deploy a sensor</a>');
                return;
            }

            var avg = vals.reduce(function (a, b) { return a + b; }, 0) / vals.length;
            setText($('kpiMoisture'), nf.format(avg) + '<small>%</small>');
            if (set && set.meanMoistureThreshold) {
                var m = parseFloat(set.meanMoistureThreshold);
                var state = avg < m - 5 ? 'below target' : (avg > m + 5 ? 'above target' : 'within target');
                setText($('kpiMoistureSub'), 'Target ' + (m - 5) + '–' + (m + 5) + '%, ' + state);
            }

            // Trend: primary sensor (or the most frequent one), oldest → newest.
            var counts = {};
            rows.forEach(function (r) { counts[r.soilSensorID] = (counts[r.soilSensorID] || 0) + (r.isPrimary == 1 ? 1000 : 1); });
            var sid = Object.keys(counts).sort(function (a, b) { return counts[b] - counts[a]; })[0];
            var series = rows.filter(function (r) { return String(r.soilSensorID) === sid; }).slice(0, 48).reverse();
            var name = series.length ? series[0].sensorName : '';
            var last = parseDate(series.length ? series[series.length - 1].DateTime : null);

            var bands = [];
            if (set && set.meanMoistureThreshold) {
                var mt = parseFloat(set.meanMoistureThreshold);
                bands.push({ from: mt - 5, to: mt + 5, label: 'Target ' + (mt - 5) + '–' + (mt + 5) + '%' });
            }

            trendState(null);
            var cfg = {
                type: 'line',
                data: {
                    labels: series.map(function (r) { var d = parseDate(r.DateTime); return d ? timeFmt.format(d) : r.DateTime; }),
                    datasets: [{ label: 'Moisture (%) · ' + name, data: series.map(function (r) { return parseFloat(r.SoilMois) || 0; }) }]
                },
                options: {
                    plugins: {
                        legend: { display: false },
                        title: { display: false },
                        sfBands: bands,
                        sfTheme: { updatedText: last ? name + ' · last updated ' + dayFmt.format(last) : '' },
                        tooltip: { callbacks: { label: function (c) { return ' ' + nf.format(c.parsed.y) + '% moisture'; } } }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { suggestedMin: 0, suggestedMax: 60, title: { display: true, text: 'Moisture (%)' } }
                    }
                }
            };
            if (chart) { chart.data = cfg.data; chart.config.options.plugins.sfBands = bands; chart.config.options.plugins.sfTheme = cfg.options.plugins.sfTheme; chart.update(); }
            else chart = window.sfChart($('moistureTrend'), cfg);
        }).catch(function () {
            setText($('kpiMoisture'), '—');
            setText($('kpiMoistureSub'), 'Could not load readings');
            trendState('<div class="empty-icon"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i></div><h3>Readings could not load</h3><p>Check the connection to the farm server, then refresh.</p>');
        });
    }

    /* ---------- Recent alerts + unread KPI ---------- */
    function loadAlerts() {
        getJSON('../api/fetch_notifications.php?last_id=0').then(function (list) {
            list = Array.isArray(list) ? list : [];
            var unread = list.filter(function (n) { return n.isRead == 0; }).length;
            setText($('kpiAlerts'), String(unread));
            var ul = $('alertList');
            if (!list.length) {
                ul.innerHTML = '<li class="empty-state"><div class="empty-icon"><i class="fas fa-bell" aria-hidden="true"></i></div><p>No alerts. Sensor and tank events will show here.</p></li>';
                return;
            }
            ul.innerHTML = list.slice(0, 6).map(function (n) {
                var d = parseDate(n.createdAt);
                var warn = /disconnect|offline|fail|error|low|stuck/i.test(n.message);
                return '<li class="alert-row' + (n.isRead == 0 ? ' is-unread' : '') + '">' +
                    '<span class="alert-icon ' + (warn ? 'is-warn' : 'is-info') + '"><i class="fas ' + (warn ? 'fa-triangle-exclamation' : 'fa-circle-info') + '" aria-hidden="true"></i></span>' +
                    '<span class="alert-text"><span>' + esc(n.message) + '</span>' +
                    '<time datetime="' + esc(n.createdAt) + '">' + (d ? dayFmt.format(d) : esc(n.createdAt)) + (n.isRead == 0 ? ' · <strong>New</strong>' : '') + '</time></span></li>';
            }).join('');
        }).catch(function () {
            setText($('kpiAlerts'), '—');
            $('alertList').innerHTML = '<li class="empty-state"><p>Alerts could not load. Refresh to try again.</p></li>';
        });
    }

    /* ---------- Tank gauges: % + state from dashboard.js's .water height ---------- */
    function syncTank(tank) {
        var water = tank.querySelector('.water');
        var card = tank.closest('.tank-card');
        var pct = parseFloat(water.style.height);
        if (isNaN(pct)) return null;
        var liters = (tank.querySelector('.level-text').textContent || '').trim();
        card.classList.remove('is-loading-level', 'is-low', 'is-critical', 'is-ok');
        var state = pct < 15 ? ['is-critical', 'pill-danger', 'Critical'] : pct < 30 ? ['is-low', 'pill-warn', 'Low'] : ['is-ok', 'pill-ok', 'OK'];
        card.classList.add(state[0]);
        card.querySelector('.tank-pct').textContent = Math.round(pct) + '%';
        card.querySelector('.tank-liters').textContent = liters;
        var badge = card.querySelector('.tank-state');
        badge.className = 'pill tank-state ' + state[1];
        badge.textContent = state[2];
        card.closest('a').setAttribute('aria-label', card.querySelector('.tank-name').textContent.trim() + ': ' + Math.round(pct) + '% full, ' + liters + ', ' + state[2]);
        return { pct: pct, liters: liters, name: card.querySelector('.tank-name').textContent.trim() };
    }

    function syncAllTanks() {
        var lowest = null;
        document.querySelectorAll('.tank[data-liquidsensor-id]').forEach(function (t) {
            var r = syncTank(t);
            if (r && (!lowest || r.pct < lowest.pct)) lowest = r;
        });
        if (lowest) {
            setText($('kpiTank'), Math.round(lowest.pct) + '<small>%</small>');
            setText($('kpiTankSub'), esc(lowest.name) + ' · ' + esc(lowest.liters));
        }
    }

    var tanks = document.querySelectorAll('.tank[data-liquidsensor-id] .water');
    if (!tanks.length) setText($('kpiTank'), '—');
    tanks.forEach(function (w) {
        new MutationObserver(syncAllTanks).observe(w, { attributes: true, attributeFilter: ['style'] });
    });
    setTimeout(function () { if ($('kpiTank').querySelector('.skeleton')) { setText($('kpiTank'), '—'); setText($('kpiTankSub'), 'No level data yet'); } }, 8000);

    loadMoisture();
    loadAlerts();
    setInterval(loadMoisture, 60000);
    setInterval(loadAlerts, 30000);
})();
