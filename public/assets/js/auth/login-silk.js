/**
 * Login background: two ribbons of silk drawn as fine parallel threads in the logo blue.
 * The fabric lifts gently towards the pointer. Still frame under prefers-reduced-motion.
 */
(function () {
    'use strict';

    var canvas = document.getElementById('auth-silk');
    var ctx = canvas && canvas.getContext && canvas.getContext('2d');
    if (!ctx) {
        return;
    }

    var still = window.matchMedia('(prefers-reduced-motion: reduce)');
    var RIBBONS = [
        { y: 0.70, tilt: -0.34, spread: 0.30, threads: 64, speed: 0.16, phase: 0.0, rgb: '47, 111, 138', alpha: 0.30 },
        { y: 0.34, tilt: 0.26, spread: 0.22, threads: 46, speed: -0.12, phase: 2.4, rgb: '96, 160, 186', alpha: 0.34 }
    ];
    var STEP = 14;
    var width = 0;
    var height = 0;
    var frame = 0;
    var pointer = { x: 0.5, y: 0.5, tx: 0.5, ty: 0.5, power: 0, target: 0 };

    function resize() {
        var ratio = Math.min(window.devicePixelRatio || 1, 1.5);
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    }

    function drawRibbon(r, time) {
        var t = time * r.speed + r.phase;
        var px = pointer.x * width;
        var py = pointer.y * height;
        var reach = Math.max(width, height) * 0.2;

        for (var i = 0; i < r.threads; i++) {
            var v = i / (r.threads - 1) - 0.5;
            var fold = 0.5 + 0.5 * Math.sin(v * 9 + t * 2.2);
            ctx.strokeStyle = 'rgba(' + r.rgb + ',' + (r.alpha * (0.22 + 0.78 * fold)).toFixed(3) + ')';
            ctx.beginPath();
            for (var x = -STEP; x <= width + STEP; x += STEP) {
                var u = x / width;
                // The sheet turns over itself where the twist crosses zero.
                var twist = Math.sin(u * 3.6 + t * 1.7) * 0.75 + Math.sin(u * 1.7 - t) * 0.45;
                var y = r.y + r.tilt * (u - 0.5)
                    + Math.sin(u * 4.2 + t * 2) * 0.07
                    + v * r.spread * twist
                    + Math.sin(u * 7 + v * 3.2 + t * 2.6) * 0.016;
                y *= height;
                if (pointer.power > 0.01) {
                    var dx = (x - px) / reach;
                    var dy = (y - py) / reach;
                    y -= dy * Math.exp(-(dx * dx + dy * dy)) * reach * 0.3 * pointer.power;
                }
                ctx.lineTo(x, y);
            }
            ctx.stroke();
        }
    }

    function draw(time) {
        ctx.clearRect(0, 0, width, height);
        ctx.lineWidth = 1;
        RIBBONS.forEach(function (ribbon) { drawRibbon(ribbon, time); });
    }

    function loop(now) {
        pointer.x += (pointer.tx - pointer.x) * 0.05;
        pointer.y += (pointer.ty - pointer.y) * 0.05;
        pointer.power += (pointer.target - pointer.power) * 0.04;
        draw(now / 1000);
        frame = window.requestAnimationFrame(loop);
    }

    function start() {
        window.cancelAnimationFrame(frame);
        if (still.matches) {
            draw(4);
        } else if (!document.hidden) {
            frame = window.requestAnimationFrame(loop);
        }
    }

    window.addEventListener('resize', function () {
        resize();
        if (still.matches) {
            draw(4);
        }
    });
    window.addEventListener('pointermove', function (event) {
        pointer.tx = event.clientX / width;
        pointer.ty = event.clientY / height;
        pointer.target = 1;
    }, { passive: true });
    document.documentElement.addEventListener('pointerleave', function () { pointer.target = 0; });
    document.addEventListener('visibilitychange', start);
    if (still.addEventListener) {
        still.addEventListener('change', start);
    }
    // Back button can restore the page with the button still in its loading state.
    window.addEventListener('pageshow', function () {
        var button = document.getElementById('kt_sign_in_submit');
        if (button) {
            button.classList.remove('is-loading');
        }
    });

    resize();
    start();
}());
