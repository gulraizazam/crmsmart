/**
 * Sneat overview charts for the home dashboard.
 * Renders server-provided window.dashboardOverviewCharts through DashChartKit, which also adds the
 * three-dots "Chart type" menu to every chart card.
 */
(function () {
    'use strict';

    var charts = window.dashboardOverviewCharts || {};
    var reduced = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    /** Staggers the entrance of every .dash-rise block (60ms apart, capped at 480ms). */
    function staggerRise() {
        var items = document.querySelectorAll('.dash-skin .dash-rise');
        Array.prototype.forEach.call(items, function (el, i) {
            el.style.setProperty('--rise-delay', Math.min(i * 60, 480) + 'ms');
            if (el.classList.contains('dash-kpi')) {
                // Drop the finished animation so the hover lift (transform) works.
                el.addEventListener('animationend', function done(e) {
                    if (e.target !== el) { return; }
                    el.classList.add('is-risen');
                    el.removeEventListener('animationend', done);
                });
            }
        });
    }

    /** Counts KPI values up from zero (900ms, ease-out cubic). */
    function countUp() {
        var nodes = document.querySelectorAll('.dash-kpi__value[data-count]');
        Array.prototype.forEach.call(nodes, function (el) {
            var target = parseFloat(el.getAttribute('data-count')) || 0;
            var prefix = el.getAttribute('data-prefix') || '';
            var fmt = function (v) { return prefix + Math.round(v).toLocaleString('en-US'); };
            if (reduced || target === 0) {
                el.textContent = fmt(target);
                return;
            }
            var start = null;
            var duration = 900;
            el.textContent = fmt(0);
            var step = function (ts) {
                if (start === null) { start = ts; }
                var t = Math.min(1, (ts - start) / duration);
                var eased = 1 - Math.pow(1 - t, 3);
                el.textContent = fmt(target * eased);
                if (t < 1) { window.requestAnimationFrame(step); }
            };
            window.requestAnimationFrame(step);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        staggerRise();
        countUp();
        var kit = window.DashChartKit;
        if (typeof ApexCharts === 'undefined' || !kit) {
            return;
        }
        // type = default view; pieBy = how a multi-series chart is split when shown as pie / donut.
        kit.mount('chartCollectionRevenue', charts.collection_revenue_trend, { type: 'line', money: true, pieBy: 'series' });
        kit.mount('chartCollectionMode', charts.collection_by_mode, { type: 'donut', money: true, seriesName: 'Collection' });
        kit.mount('chartCollectionCentre', charts.collection_by_centre, { type: 'bar', money: true, seriesName: 'Collection' });
        kit.mount('chartRevenueCentre', charts.revenue_by_centre, { type: 'bar', money: true, seriesName: 'Revenue' });
        kit.mount('chartAppointmentTrend', charts.appointment_trend, { type: 'line', pieBy: 'series' });
        kit.mount('chartAppointmentType', charts.appointments_by_type, { type: 'donut', seriesName: 'Appointments' });
        kit.mount('chartAppointmentStatus', charts.appointments_by_status, { type: 'horizontal', seriesName: 'Consultancies' });
        kit.mount('chartRevenueCategory', charts.revenue_by_category, { type: 'pie', money: true, seriesName: 'Revenue' });
        kit.mount('chartRevenueService', charts.revenue_by_service, { type: 'pie', money: true, seriesName: 'Revenue' });
        kit.mount('chartPatientGender', charts.patients_by_gender, { type: 'donut', seriesName: 'Patients' });
    });
})();
