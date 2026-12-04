/* EU Internship landing page - Europe Study Centre */
(function () {
  'use strict';

  /* ---------- Internship tracks (same as euinternship.com): edit here ----------
     start  : 'Starts on' badge text; '' = no badge
     more   : 'For More Details' page; '' = no link
     enroll : 'Enroll Now' Google Form */
  var GENERAL_FORM = 'https://docs.google.com/forms/d/e/1FAIpQLSeqtSoi7x9pDrrXn-KbA9gSMnvTNiOMrOCMJDarlDKqJvg1Lw/viewform';
  var PROGRAMS = [
    { title: 'Internship in Urban Design Workshop', loc: 'Technical University of Ostrava, Czech Republic', img: 'civil-architecture', start: 'Feb 1st - 10th',
      more: 'https://euinternship.com/internship-detail.html?program=urban-design-workshop', enroll: 'https://docs.google.com/forms/d/e/1FAIpQLSeO4hvi5RScSVKm7-OvxnQ_CAmBTtEbLNo17QJPXmulbhPBTA/viewform' },
    { title: 'Internship in Management', sub: '(Finance, HR, Marketing, Commerce)', loc: 'International Business School, Hungary', img: 'management', start: 'Feb 1st - 9th',
      more: 'https://euinternship.com/internship-detail-management.html?program=management', enroll: GENERAL_FORM },
    { title: 'EuroTech 2027 - Internship in Mechatronics, Robotics & Automation', loc: 'Technical University of Liberec, Czech Republic', img: 'robotics', start: 'Mar 8th - 16th',
      more: 'https://euinternship.com/internship-detail-eurotech.html?program=eurotech-2027', enroll: 'https://docs.google.com/forms/d/e/1FAIpQLScF_LPGCogaxFVJ2G6Z4IyR-PbSHHcv_zZ35Dbe0Oe6WebTEA/viewform' },
    { title: 'Internship in AI, Cybersecurity and Data Analytics', loc: 'International Business School, Hungary & The University of Buckingham', img: 'ai-cybersecurity', start: 'Mar 1st - 9th',
      more: 'https://euinternship.com/internship-detail-ai-cybersecurity.html?program=ai-cybersecurity-data-analytics', enroll: 'https://docs.google.com/forms/d/e/1FAIpQLSc3tFhNH5P2g1Tal-ncVd8_ReW__PfWv0B6YLcJkwtGKo_Qmg/viewform' },
    { title: 'Internship in Next Gen Mechanics', loc: 'Technical University of Liberec, Czech Republic', img: 'mechanical-liberec', start: 'Mar 8th - 16th',
      more: 'https://euinternship.com/internship-detail-mechanical-automobile.html?program=mechanical-automobile', enroll: 'https://docs.google.com/forms/d/e/1FAIpQLSdLYdtgYLii-NEGtn8yREZ-mdaXjaL5XgyfcPCa4MuX8-Veuw/viewform' },
    { title: 'Internship in Supercomputing', loc: 'Novo Mesto, Slovenia', img: 'supercomputing', start: '', more: '', enroll: GENERAL_FORM },
    { title: 'Internship in Hydrogen Technology, Mechanical & 3D Printing', loc: 'Technical University of Kosice, Slovakia', img: 'hydrogen-tech', start: '', more: '', enroll: GENERAL_FORM },
    { title: 'Internship in Mechanical and Automobile', loc: 'Technical University of Ostrava, Czech Republic', img: 'mechanical-ostrava', start: '', more: '', enroll: GENERAL_FORM },
    { title: 'Internship in Biomedical', loc: 'Technical University of Kosice, Slovakia', img: 'biomedical', start: '', more: '', enroll: GENERAL_FORM },
    { title: 'Internship in Finance, Banking and Investment', loc: 'Technical University of Kosice, Slovakia', img: 'finance-investment', start: '', more: '', enroll: GENERAL_FORM },
    { title: 'Internship in Marketing and Finance', loc: 'Technical University of Ostrava, Czech Republic', img: 'marketing-finance', start: '', more: '', enroll: GENERAL_FORM },
    { title: 'Internship in Automobile', loc: 'Technical University of Kosice, Slovakia', img: 'mechanical-liberec', start: '', more: '', enroll: GENERAL_FORM }
  ];

  var SCHENGEN = [
    ['at', 'Austria'], ['be', 'Belgium'], ['bg', 'Bulgaria'], ['hr', 'Croatia'], ['cz', 'Czech Republic'],
    ['dk', 'Denmark'], ['ee', 'Estonia'], ['fi', 'Finland'], ['fr', 'France'], ['de', 'Germany'],
    ['gr', 'Greece'], ['hu', 'Hungary'], ['is', 'Iceland'], ['it', 'Italy'], ['lv', 'Latvia'],
    ['li', 'Liechtenstein'], ['lt', 'Lithuania'], ['lu', 'Luxembourg'], ['mt', 'Malta'], ['nl', 'Netherlands'],
    ['no', 'Norway'], ['pl', 'Poland'], ['pt', 'Portugal'], ['ro', 'Romania'], ['sk', 'Slovakia'],
    ['si', 'Slovenia'], ['es', 'Spain'], ['se', 'Sweden'], ['ch', 'Switzerland']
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

  /* ---------- Internship cards ---------- */
  var grid = document.getElementById('programGrid');
  grid.innerHTML = PROGRAMS.map(function (p, i) {
    var badge = p.start
      ? '<span class="badge"><span class="badge-lead">Starts on</span><span class="badge-date">' + esc(p.start) + '</span></span>'
      : '';
    var more = p.more
      ? '<a class="card-more" href="' + esc(p.more) + '" target="_blank" rel="noopener">For More Details <svg><use href="#i-arrow"/></svg></a>'
      : '';
    return '<article class="card' + (p.more ? ' has-details' : '') + '">' +
      '<div class="card-media"><img src="assets/images/internships/' + p.img + '.webp" alt="' + esc(p.title) + '" width="720" height="538" loading="' + (i < 4 ? 'eager' : 'lazy') + '">' + badge + '</div>' +
      '<div class="card-body">' +
        '<h3>' + esc(p.title) + (p.sub ? ' <small>' + esc(p.sub) + '</small>' : '') + '</h3>' +
        '<p class="card-host"><svg><use href="#i-pin"/></svg>' + esc(p.loc) + '</p>' +
        more +
        '<a class="card-enroll" href="' + esc(p.enroll) + '" target="_blank" rel="noopener" data-program="' + esc(p.title) + '">Enroll Now <svg><use href="#i-arrow"/></svg></a>' +
      '</div></article>';
  }).join('');

  /* ---------- Schengen flags (list doubled for a seamless loop) ---------- */
  var flagsHtml = SCHENGEN.map(function (c) {
    return '<li><img src="https://flagcdn.com/w40/' + c[0] + '.png" alt="" width="26" height="18" loading="lazy">' + c[1] + '</li>';
  }).join('');
  var flagsTrack = document.getElementById('flagsTrack');
  flagsTrack.innerHTML = flagsHtml + flagsHtml.replace(/<li>/g, '<li aria-hidden="true">');

  /* ---------- Student story videos: open in a player that fits the screen ---------- */
  var videoModal = document.getElementById('videoModal');
  var player = document.getElementById('videoPlayer');
  function closeVideo() {
    player.pause();
    player.removeAttribute('src');
    player.load();
    if (videoModal.open) { videoModal.close(); }
  }
  document.querySelectorAll('.story').forEach(function (story) {
    var card = story.querySelector('video');
    story.querySelector('.story-play').addEventListener('click', function () {
      player.src = card.getAttribute('src');
      player.poster = card.getAttribute('poster');
      player.setAttribute('aria-label', card.getAttribute('aria-label'));
      if (typeof videoModal.showModal === 'function') { videoModal.showModal(); } else { videoModal.setAttribute('open', ''); }
      var p = player.play();
      if (p && p.catch) { p.catch(function () {}); }
      track('video_play', { video: card.getAttribute('src').split('/').pop() });
    });
  });
  videoModal.addEventListener('click', function (e) {
    if (e.target === videoModal || e.target.closest('[data-close-video]')) { closeVideo(); }
  });
  videoModal.addEventListener('close', function () { player.pause(); });
  videoModal.addEventListener('cancel', function (e) { e.preventDefault(); closeVideo(); });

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
    var card = e.target.closest('.card-enroll, .card-more');
    if (card) {
      track(card.classList.contains('card-enroll') ? 'enroll_click' : 'details_click',
        { program: card.closest('.card').querySelector('h3').textContent });
      return;
    }
    var a = e.target.closest('a[href^="tel:"], a[href*="wa.me"], a[href*="chat.whatsapp.com"]');
    if (!a) { return; }
    var evt = a.href.indexOf('tel:') === 0 ? 'call_click'
      : a.href.indexOf('chat.whatsapp.com') > -1 ? 'whatsapp_community_click' : 'whatsapp_click';
    track(evt, { link_location: a.className || 'link' });
  }, true);
})();
