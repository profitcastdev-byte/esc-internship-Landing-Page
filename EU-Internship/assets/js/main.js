/* Study in Europe (Masters & Bachelors) webinar landing page - Europe Study Centre */
(function () {
  'use strict';

  /* ---------- "Our students work in" logos (assets/images/companies) ---------- */
  var COMPANIES = [
    ['siemens', 'Siemens'], ['bmw', 'BMW'], ['airbus', 'Airbus'], ['bosch', 'Bosch'], ['volkswagen', 'Volkswagen'],
    ['accenture', 'Accenture'], ['philips', 'Philips'], ['ericsson', 'Ericsson'], ['deutsche_bank', 'Deutsche Bank'],
    ['lufthansa', 'Lufthansa'], ['novartis', 'Novartis'], ['unilever', 'Unilever'], ['volvo', 'Volvo'], ['renault', 'Renault'],
    ['allianz', 'Allianz'], ['abb', 'ABB'], ['capegemini', 'Capgemini'], ['hsbc', 'HSBC'], ['nestle', 'Nestle'], ['skoda', 'Skoda']
  ];

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function track(evt, extra) {
    window.dataLayer = window.dataLayer || [];
    var o = { event: evt };
    for (var k in extra || {}) { o[k] = extra[k]; }
    window.dataLayer.push(o);
  }

  /* ---------- Logo strips (rows copied so the scroll loops seamlessly) ---------- */
  var companyRow = document.getElementById('companyRow');
  companyRow.innerHTML = COMPANIES.map(function (c) {
    return '<li><img src="assets/images/companies/' + c[0] + '.jpg" alt="' + esc(c[1]) + '" loading="lazy"></li>';
  }).join('');
  document.querySelectorAll('.logo-track').forEach(function (track) {
    var row = track.querySelector('.logo-row');
    for (var i = 0; i < 3; i++) {
      var copy = row.cloneNode(true);
      copy.removeAttribute('id');
      copy.setAttribute('aria-hidden', 'true');
      copy.querySelectorAll('img').forEach(function (img) { img.alt = ''; });
      track.appendChild(copy);
    }
  });

  /* ---------- Registration popup (same form as the city pages) ---------- */
  var formModal = document.getElementById('formModal');
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-open-form]');
    if (!t) { return; }
    e.preventDefault();
    if (typeof formModal.showModal === 'function') {
      formModal.showModal();
      var first = formModal.querySelector('input[name="name"]');
      if (first) { first.focus(); }
    } else {
      formModal.setAttribute('open', '');
    }
    track('form_open');
  });
  formModal.addEventListener('click', function (e) {
    if (e.target === formModal || e.target.closest('[data-close-form]')) {
      if (formModal.close) { formModal.close(); } else { formModal.removeAttribute('open'); }
    }
  });
  document.addEventListener('submit', function (e) {
    if (e.target.classList && e.target.classList.contains('webinar-form')) {
      var slot = e.target.querySelector('input[name="webinar"]:checked');
      track('webinar_form_submit', { webinar: slot ? slot.value : '' });
    }
  });

  /* ---------- Student story videos: open in a player that fits the screen ---------- */
  var mediaModal = document.getElementById('videoModal');
  var player = document.getElementById('videoPlayer');
  function closeMedia() {
    player.pause();
    player.removeAttribute('src');
    player.load();
    if (mediaModal.open) { mediaModal.close(); }
  }
  document.querySelectorAll('.story').forEach(function (story) {
    var card = story.querySelector('video');
    story.querySelector('.story-play').addEventListener('click', function () {
      player.src = card.getAttribute('src');
      player.poster = card.getAttribute('poster');
      player.setAttribute('aria-label', card.getAttribute('aria-label'));
      mediaModal.setAttribute('aria-label', card.getAttribute('aria-label'));
      if (typeof mediaModal.showModal === 'function') { mediaModal.showModal(); } else { mediaModal.setAttribute('open', ''); }
      var p = player.play();
      if (p && p.catch) { p.catch(function () {}); }
      track('video_play', { video: card.getAttribute('src').split('/').pop() });
    });
  });
  mediaModal.addEventListener('click', function (e) {
    if (e.target === mediaModal || e.target.closest('[data-close-video]')) { closeMedia(); }
  });
  mediaModal.addEventListener('close', function () { player.pause(); });
  mediaModal.addEventListener('cancel', function (e) { e.preventDefault(); closeMedia(); });

  /* ---------- Sticky bar: visible once the hero button is off screen ---------- */
  var bar = document.getElementById('stickyBar');
  var heroCta = document.getElementById('heroCta');
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      var en = entries[0];
      bar.classList.toggle('is-on', !en.isIntersecting && en.boundingClientRect.top < 0);
    }).observe(heroCta);
  } else {
    bar.classList.add('is-on');
  }

  /* ---------- Mobile menu ---------- */
  var toggle = document.querySelector('.menu-toggle');
  var mobileNav = document.getElementById('mobileNav');
  function setMenu(open) {
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    mobileNav.classList.toggle('is-open', open);
  }
  toggle.addEventListener('click', function () {
    setMenu(toggle.getAttribute('aria-expanded') !== 'true');
  });
  mobileNav.addEventListener('click', function (e) {
    if (e.target.closest('a')) { setMenu(false); }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') { setMenu(false); toggle.focus(); }
  });

  /* ---------- Click tracking for call / WhatsApp ---------- */
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href^="tel:"], a[href*="wa.me"]');
    if (!a) { return; }
    track(a.href.indexOf('tel:') === 0 ? 'call_click' : 'whatsapp_click', { link_location: a.className || 'link' });
  }, true);
})();
