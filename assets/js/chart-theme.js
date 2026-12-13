/* Shared Chart.js theme. Load after chart.umd.js and before any page chart code.
 * Styles every chart (including the ones sensors.js creates) through Chart.defaults
 * and two global plugins — no page script needs to change.
 *
 *   options.plugins.sfBands = [{ from, to, label }]   shaded target ranges on the y axis
 *   options.plugins.sfTheme = { keepColors: true }     opt out of series recolouring
 *   window.sfChart(ctx, config)                         helper for new charts
 */
(function () {
    'use strict';
    if (!window.Chart) return;

    var css = getComputedStyle(document.documentElement);
    var tok = function (name, fallback) { return (css.getPropertyValue(name) || '').trim() || fallback; };

    var T = {
        font: tok('--font-sans', 'Poppins, sans-serif'),
        ink: tok('--ink', '#0F2A22'),
        muted: tok('--mist-600', '#56655F'),
        grid: tok('--mist-200', '#DFE5E3'),
        line: tok('--mist-200', '#DFE5E3'),
        white: tok('--white', '#FFFFFF'),
        forest: tok('--forest-900', '#005840'),
        series: [
            tok('--forest-900', '#005840'),
            tok('--forest-400', '#45957A'),
            tok('--series-3', '#5B7290'),
            tok('--series-4', '#C98A1C')
        ],
        bandFill: tok('--band-fill', 'rgba(209,248,67,0.22)'),
        bandLine: tok('--lime-500', '#B8DF22')
    };

    function alpha(hex, a) {
        var h = hex.replace('#', '');
        if (h.length === 3) h = h.split('').map(function (c) { return c + c; }).join('');
        var n = parseInt(h, 16);
        return 'rgba(' + (n >> 16 & 255) + ',' + (n >> 8 & 255) + ',' + (n & 255) + ',' + a + ')';
    }

    var nf = new Intl.NumberFormat(undefined, { maximumFractionDigits: 1 });

    var D = Chart.defaults;
    D.font.family = T.font;
    D.font.size = 12;
    D.color = T.muted;
    D.borderColor = T.grid;
    D.maintainAspectRatio = false;
    D.animation.duration = 200;
    D.interaction.mode = 'index';
    D.interaction.intersect = false;

    D.elements.line.borderWidth = 2;
    D.elements.line.tension = 0.3;
    D.elements.point.radius = 0;
    D.elements.point.hoverRadius = 4;
    D.elements.point.hitRadius = 8;

    D.scale.grid.color = T.grid;
    D.scale.grid.drawTicks = false;
    D.scale.border = { display: false, dash: [3, 4] };
    D.scale.ticks.padding = 8;
    D.scale.ticks.color = T.muted;
    D.scale.title.color = T.muted;
    D.scale.title.font = { size: 12, weight: '500' };

    // Tick formatting lives in defaults: mutating resolved scale options recurses in Chart.js 4.
    D.scales.linear.ticks.callback = function (v) { return nf.format(v); };
    D.scales.category.ticks.maxTicksLimit = 8;
    D.scales.category.ticks.maxRotation = 0;
    D.scales.category.ticks.autoSkipPadding = 12;

    D.plugins.legend.position = 'top';
    D.plugins.legend.align = 'end';
    D.plugins.legend.labels.usePointStyle = true;
    D.plugins.legend.labels.pointStyle = 'circle';
    D.plugins.legend.labels.boxWidth = 8;
    D.plugins.legend.labels.boxHeight = 8;
    D.plugins.legend.labels.color = T.ink;

    D.plugins.title.align = 'start';
    D.plugins.title.color = T.ink;
    D.plugins.title.font = { size: 14, weight: '600' };
    D.plugins.title.padding = { top: 0, bottom: 2 };

    var tt = D.plugins.tooltip;
    tt.backgroundColor = T.white;
    tt.titleColor = T.forest;
    tt.bodyColor = T.ink;
    tt.borderColor = T.line;
    tt.borderWidth = 1;
    tt.padding = 10;
    tt.cornerRadius = 8;
    tt.boxPadding = 4;
    tt.usePointStyle = true;
    tt.titleFont = { weight: '600' };
    tt.callbacks = tt.callbacks || {};

    var UNIT_FIX = { 'Sensor Reading': 'Reading (mg/kg)', 'Time': 'Time' };

    /* Series colours, single area fill, axis copy, "last updated" subtitle */
    Chart.register({
        id: 'sfTheme',
        // Never write to chart.options (a resolver proxy; writes recurse). Use the raw config.
        beforeInit: function (chart) {
            var raw = chart.config.options || {};
            raw.layout = raw.layout || {};
            if (raw.layout.padding == null) raw.layout.padding = { top: 4 };
            var sc = raw.scales || {};
            Object.keys(sc).forEach(function (k) {
                var t = sc[k].title;
                if (t && UNIT_FIX[t.text]) t.text = UNIT_FIX[t.text];
            });
            raw.plugins = raw.plugins || {};
            if (raw.plugins.title && raw.plugins.title.display) raw.plugins.title.padding = { top: 0, bottom: 18 };
            else raw.layout.padding = { top: 22 };
        },
        beforeUpdate: function (chart) {
            var cfg = (chart.config.options.plugins && chart.config.options.plugins.sfTheme) || {};
            if (!cfg.keepColors) {
                chart.data.datasets.slice(0, 4).forEach(function (ds, i) {
                    var c = T.series[i];
                    ds.borderColor = c;
                    ds.pointBackgroundColor = c;
                    ds.pointBorderColor = T.white;
                    ds.pointHoverBorderWidth = 2;
                    ds.borderWidth = 2;
                    ds.pointRadius = 0;
                    if (i === 0) { ds.fill = 'origin'; ds.backgroundColor = alpha(c, 0.07); }
                    else { ds.fill = false; ds.backgroundColor = c; }
                });
            }
        },
        afterDraw: function (chart) {
            var ctx = chart.ctx;
            var raw = chart.config.options.plugins || {};
            var cfg = raw.sfTheme || {};
            var labels = chart.data.labels || [];
            var stamp = cfg.updatedText || (labels.length ? 'Last updated ' + labels[0] : '');
            if (stamp && cfg.updated !== false) {
                ctx.save();
                ctx.fillStyle = T.muted;
                ctx.font = '500 11px ' + T.font;
                ctx.textAlign = 'right';
                ctx.textBaseline = 'top';
                ctx.fillText(stamp, chart.width - 4, 2);
                ctx.restore();
            }
            var has = chart.data.datasets.some(function (ds) { return ds.data && ds.data.length; });
            if (has) return;
            var a = chart.chartArea; if (!a) return;
            ctx.save();
            ctx.fillStyle = T.muted;
            ctx.font = '500 13px ' + T.font;
            ctx.textAlign = 'center';
            ctx.fillText('No readings yet for this sensor', (a.left + a.right) / 2, (a.top + a.bottom) / 2);
            ctx.restore();
        }
    });

    /* Shaded target bands */
    Chart.register({
        id: 'sfBands',
        beforeDatasetsDraw: function (chart) {
            var rawP = chart.config.options.plugins; var bands = rawP && rawP.sfBands;
            if (!Array.isArray(bands) || !bands.length) return;
            var y = chart.scales.y, a = chart.chartArea;
            if (!y || !a) return;
            var ctx = chart.ctx;
            ctx.save();
            bands.forEach(function (b) {
                var top = y.getPixelForValue(b.to), bottom = y.getPixelForValue(b.from);
                top = Math.max(a.top, Math.min(a.bottom, top));
                bottom = Math.max(a.top, Math.min(a.bottom, bottom));
                if (bottom - top < 1) {
                    // A single target value: draw a dashed line instead of a band.
                    ctx.strokeStyle = T.bandLine;
                    ctx.setLineDash([5, 4]);
                    ctx.beginPath(); ctx.moveTo(a.left, top); ctx.lineTo(a.right, top); ctx.stroke();
                    ctx.setLineDash([]);
                } else {
                    ctx.fillStyle = b.color || T.bandFill;
                    ctx.fillRect(a.left, top, a.right - a.left, bottom - top);
                }
                if (b.label) {
                    ctx.fillStyle = T.forest;
                    ctx.font = '600 11px ' + T.font;
                    ctx.textAlign = 'right';
                    ctx.fillText(b.label, a.right - 6, top + 13);
                }
            });
            ctx.restore();
        }
    });

    window.sfChart = function (ctx, config) { return new Chart(ctx, config); };
    window.sfChartTokens = T;
})();
