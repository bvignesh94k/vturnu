/* Careers pages: the window that follows the visitor's clock, the resume
   picker's file name, the copy-link button and the phone-size apply bar.
   Checking and sending the form is lead-form.js. */
(function () {
    'use strict';

    var desk = document.querySelector('.cr-desk');
    if (desk) {
        var tick = function () {
            var now = new Date(), h = now.getHours();
            desk.setAttribute('data-sky', h < 5 || h >= 20 ? 'night' : h < 8 ? 'dawn' : h >= 17 ? 'dusk' : 'day');
            desk.querySelector('[data-clock]').textContent = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) + ' at your desk.';
            desk.querySelector('[data-clock-note]').textContent = 'That is the office.';
        };
        tick();
        setInterval(tick, 30000);
    }

    var file = document.getElementById('ap-resume');
    if (file) {
        var box = file.closest('.cr-file'), name = box.querySelector('[data-file-name]'), note = box.querySelector('[data-file-note]');
        var empty = [name.textContent, note.textContent];
        var show = function () {
            var f = file.files[0];
            box.classList.toggle('has-file', !!f);
            name.textContent = f ? f.name : empty[0];
            note.textContent = f ? (f.size < 1048576 ? Math.max(1, Math.round(f.size / 1024)) + ' KB' : (f.size / 1048576).toFixed(1) + ' MB') + ', tap to change' : empty[1];
        };
        file.addEventListener('change', show);
        show();
        ['dragenter', 'dragover'].forEach(function (n) { file.addEventListener(n, function () { box.classList.add('is-over'); }); });
        ['dragleave', 'drop'].forEach(function (n) { file.addEventListener(n, function () { box.classList.remove('is-over'); }); });
    }

    var copy = document.querySelector('[data-copy]');
    if (copy && navigator.clipboard) {
        copy.hidden = false;
        copy.addEventListener('click', function () {
            navigator.clipboard.writeText(copy.getAttribute('data-copy')).then(function () {
                copy.textContent = 'Link copied';
                setTimeout(function () { copy.textContent = 'Copy job link'; }, 2200);
            }, function () { /* clipboard refused: the address bar still has it */ });
        });
    }

    var bar = document.querySelector('.cr-bar'), apply = document.getElementById('apply');
    if (bar && apply && 'IntersectionObserver' in window) {
        new IntersectionObserver(function (es) {
            es.forEach(function (e) { bar.classList.toggle('is-off', e.isIntersecting || e.boundingClientRect.top < 0); });
        }).observe(apply);
    }
})();
