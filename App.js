/**
 * NETFLUX CLONE — app.js
 * Architecture:
 *  - Data Layer  : Movie/Show data store
 *  - Render Layer: DOM generation functions
 *  - UI Layer    : Event handlers & interactions
 */

'use strict';

/* ═══════════════════════════════════════════════
   DATA LAYER
═══════════════════════════════════════════════ */

const DATA = {
  trending: [
    { id: 1,  title: 'Stranger Things',      year: 2016, genre: 'Sci-Fi · Thriller',    rating: '8.7', seasons: '4 Seasons',   img: 'https://image.tmdb.org/t/p/w300/x2LSRK2Cm7MZhjluni1msVJ3wDh.jpg',  desc: 'When a boy vanishes, a small town uncovers a mystery involving secret experiments and terrifying supernatural forces.' },
    { id: 2,  title: 'Breaking Bad',          year: 2008, genre: 'Crime · Drama',        rating: '9.5', seasons: '5 Seasons',   img: 'https://image.tmdb.org/t/p/w300/ggFHVNu6YYI5L9pCfOacjizRGt.jpg',  desc: 'A chemistry teacher diagnosed with cancer turns to a life of crime, producing and selling methamphetamine.' },
    { id: 3,  title: 'The Crown',             year: 2016, genre: 'Historical · Drama',   rating: '8.6', seasons: '6 Seasons',   img: 'https://image.tmdb.org/t/p/w300/1M876KPjulVwppEpldhdc8V4o68.jpg',  desc: 'Follows the political rivalries and romance of Queen Elizabeth II\'s reign.' },
    { id: 4,  title: 'Money Heist',           year: 2017, genre: 'Thriller · Crime',     rating: '8.2', seasons: '5 Parts',     img: 'https://image.tmdb.org/t/p/w300/reEMJA1uzscCbkpeRJeTT2bjqUp.jpg',  desc: 'A mysterious criminal known as The Professor recruits a band of thieves to carry out an elaborate heist.' },
    { id: 5,  title: 'Dark',                  year: 2017, genre: 'Mystery · Sci-Fi',     rating: '8.8', seasons: '3 Seasons',   img: 'https://image.tmdb.org/t/p/w300/apbrbWs8M9lyOpJYU5WXrpFbk1Z.jpg',  desc: 'A family saga with a supernatural twist, set in a German town where four families struggle with a child disappearance.' },
    { id: 6,  title: 'Ozark',                 year: 2017, genre: 'Crime · Thriller',     rating: '8.4', seasons: '4 Seasons',   img: 'https://image.tmdb.org/t/p/w300/pCGyPVrI9Fzc6rniTsZa5nRVoaI.jpg',  desc: 'A financial advisor drags his family from Chicago to Missouri to launder money for a Mexican drug lord.' },
    { id: 7,  title: 'Squid Game',            year: 2021, genre: 'Thriller · Drama',     rating: '8.0', seasons: '2 Seasons',   img: 'https://image.tmdb.org/t/p/w300/dDlEmu3EZ0Pgg93K2SVNLCjCSvE.jpg',  desc: 'Hundreds of cash-strapped players accept a strange invitation to compete in children\'s games for a massive prize.' },
    { id: 8,  title: 'Witcher',               year: 2019, genre: 'Fantasy · Adventure',  rating: '8.2', seasons: '3 Seasons',   img: 'https://image.tmdb.org/t/p/w300/cZ0d3rtvXPVvuiX22sP79K3Hmjz.jpg',  desc: 'Geralt of Rivia, a mutated monster-hunter for hire, journeys toward his destiny in a turbulent world.' },
    { id: 9,  title: 'Wednesday',             year: 2022, genre: 'Comedy · Horror',      rating: '8.1', seasons: '2 Seasons',   img: 'https://image.tmdb.org/t/p/w300/9PFonBhy4cQy7Jz20NpMygczOkv.jpg',  desc: 'Wednesday Addams is sent to Nevermore Academy, where she attempts to solve a supernatural mystery.' },
    { id: 10, title: 'Narcos',               year: 2015, genre: 'Crime · Biography',    rating: '8.8', seasons: '3 Seasons',   img: 'https://image.tmdb.org/t/p/w300/rTmal9fDbwh5F0waol2hq35U4ah.jpg',  desc: 'A chronicled look at the criminal exploits of Colombian drug lord Pablo Escobar.' },
  ],

  continueWatching: [
    { id: 11, title: 'Peaky Blinders',        year: 2013, genre: 'Crime · Drama',        rating: '8.8', progress: 72, seasons: '6 Seasons',   img: 'https://image.tmdb.org/t/p/w300/vUUqzWa2LnHIVqkaKVn3nyfVnBL.jpg', desc: 'A gangster family epic set in 1919 Birmingham, England.' },
    { id: 12, title: 'Black Mirror',          year: 2011, genre: 'Sci-Fi · Anthology',   rating: '8.8', progress: 35, seasons: '6 Seasons',   img: 'https://image.tmdb.org/t/p/w300/7PRddO7z7mcPi21nZTCMGShAyy1.jpg', desc: 'An anthology series exploring near-future technology\'s dark side.' },
    { id: 13, title: 'The Witcher',           year: 2019, genre: 'Fantasy',              rating: '8.2', progress: 55, seasons: 'Season 3',     img: 'https://image.tmdb.org/t/p/w300/cZ0d3rtvXPVvuiX22sP79K3Hmjz.jpg', desc: 'Geralt hunts monsters across a war-torn continent.' },
    { id: 14, title: 'Mindhunter',            year: 2017, genre: 'Crime · Thriller',     rating: '8.6', progress: 88, seasons: '2 Seasons',   img: 'https://image.tmdb.org/t/p/w300/fxinRSkMbOuToFvb1MeGmKjQMzY.jpg', desc: 'FBI agents develop modern serial killer profiling techniques.' },
    { id: 15, title: 'Altered Carbon',        year: 2018, genre: 'Sci-Fi · Noir',        rating: '8.0', progress: 20, seasons: '2 Seasons',   img: 'https://image.tmdb.org/t/p/w300/trs3courtesy.jpg',                  desc: 'In a future where consciousness can be transferred, a rebel soldier investigates a murder.' },
    { id: 16, title: 'Lupin',                 year: 2021, genre: 'Mystery · Thriller',   rating: '7.5', progress: 60, seasons: '3 Parts',     img: 'https://image.tmdb.org/t/p/w300/FeazfDhM7CQcm4dJqHEh3C0L8T9.jpg', desc: 'Inspired by the adventures of Arsène Lupin, a thief uses disguises to avenge his father\'s honor.' },
  ],

  topPicks: [
    { id: 21, title: 'The Queen\'s Gambit',   year: 2020, genre: 'Drama',                rating: '8.6', seasons: 'Limited',     img: 'https://image.tmdb.org/t/p/w300/zU0htwkhNvBQdVSIKB9s6hgVeFK.jpg', desc: 'An orphaned chess prodigy struggles with addiction while becoming a grandmaster.' },
    { id: 22, title: 'House of Cards',        year: 2013, genre: 'Political · Drama',    rating: '8.7', seasons: '6 Seasons',   img: 'https://image.tmdb.org/t/p/w300/hKWxWjFwnMvkWQawbhvC0Y7ygQ8.jpg', desc: 'Ruthless politician Frank Underwood climbs his way to power in Washington D.C.' },
    { id: 23, title: 'Bridgerton',            year: 2020, genre: 'Romance · Period',     rating: '7.3', seasons: '3 Seasons',   img: 'https://image.tmdb.org/t/p/w300/luoKpgVwi1E5nQsi7W0UuKHu2Rq.jpg', desc: 'Navigating the high society of Regency-era London, eight siblings each search for love.' },
    { id: 24, title: 'Inventing Anna',        year: 2022, genre: 'Crime · Drama',        rating: '6.8', seasons: 'Limited',     img: 'https://image.tmdb.org/t/p/w300/71d9LwT6vhMIcwEcHuvIaEoUFzl.jpg', desc: 'A journalist investigates the case of Anna Delvey, who conned New York\'s elite.' },
    { id: 25, title: 'Emily in Paris',        year: 2020, genre: 'Comedy · Romance',     rating: '7.2', seasons: '4 Seasons',   img: 'https://image.tmdb.org/t/p/w300/qWEzANzrRRb0nkOcIKkwzfZfKUQ.jpg', desc: 'A driven American woman is unexpectedly recruited to work in Paris.' },
    { id: 26, title: 'Cobra Kai',             year: 2018, genre: 'Drama · Action',       rating: '8.5', seasons: '6 Seasons',   img: 'https://image.tmdb.org/t/p/w300/6POBOEgGBMVsJFdMFSd1wIkAiY1.jpg', desc: '34 years after the 1984 All Valley Karate Tournament, Johnny Lawrence reopens the Cobra Kai dojo.' },
    { id: 27, title: 'The Umbrella Academy',  year: 2019, genre: 'Sci-Fi · Action',      rating: '7.9', seasons: '3 Seasons',   img: 'https://image.tmdb.org/t/p/w300/scZlQQqnsc1M379qB2OMj1p3m4L.jpg', desc: 'Dysfunctional adopted siblings reunite to solve their father\'s mysterious death.' },
    { id: 28, title: 'Locke & Key',           year: 2020, genre: 'Fantasy · Horror',     rating: '7.5', seasons: '3 Seasons',   img: 'https://image.tmdb.org/t/p/w300/9GQFQLrMJMuBOHJJJxKFZpTVbI8.jpg', desc: 'After their father\'s murder, a family moves to their ancestral home where they discover magical keys.' },
  ],

  awards: [
    { id: 31, title: 'Succession',            year: 2018, genre: 'Drama',                rating: '9.0', seasons: '4 Seasons',   img: 'https://image.tmdb.org/t/p/w300/e2X8dX5a9Z8d4fOSEeNzKZPNBoO.jpg', desc: 'A dysfunctional family controls one of the biggest media conglomerates. Based on the Roy family.' },
    { id: 32, title: 'The Crown',             year: 2016, genre: 'Historical',           rating: '8.6', seasons: '6 Seasons',   img: 'https://image.tmdb.org/t/p/w300/1M876KPjulVwppEpldhdc8V4o68.jpg', desc: 'Follows political rivalries and romance of Queen Elizabeth II\'s reign.' },
    { id: 33, title: 'Ozark',                 year: 2017, genre: 'Crime · Drama',        rating: '8.4', seasons: '4 Seasons',   img: 'https://image.tmdb.org/t/p/w300/pCGyPVrI9Fzc6rniTsZa5nRVoaI.jpg', desc: 'A financial advisor launders money for a Mexican drug lord in Missouri.' },
    { id: 34, title: 'Unorthodox',            year: 2020, genre: 'Drama',                rating: '8.0', seasons: 'Limited',     img: 'https://image.tmdb.org/t/p/w300/vPnZiMpLv2zFzXTVdDz6RnFxVE7.jpg', desc: 'A young Jewish woman flees her ultra-Orthodox community in Brooklyn.' },
    { id: 35, title: 'Halston',               year: 2021, genre: 'Biography · Drama',    rating: '6.7', seasons: 'Limited',     img: 'https://image.tmdb.org/t/p/w300/lV33K9SXLTVm2L6g1W4p7V0sYxL.jpg', desc: 'Fashion designer Roy Halston Frowick rises to fame in 1970s New York.' },
    { id: 36, title: 'The Haunting of Hill House', year: 2018, genre: 'Horror',          rating: '8.6', seasons: '1 Season',    img: 'https://image.tmdb.org/t/p/w300/dwumCGaAThUMbFjHYMC7NciJEBt.jpg', desc: 'Siblings who grew up in a haunted house are haunted by the events years later.' },
  ],
};


/* ═══════════════════════════════════════════════
   RENDER LAYER
═══════════════════════════════════════════════ */

/**
 * Creates a single card DOM element
 */
function createCard(item, showProgress = false) {
  const card = document.createElement('div');
  card.className = 'card';
  card.setAttribute('data-id', item.id);

  const progressHTML = showProgress && item.progress !== undefined
    ? `<div class="card-progress"><div class="card-progress-fill" style="width:${item.progress}%"></div></div>`
    : '';

  card.innerHTML = `
    <div class="card-inner">
      <img class="card-img" src="${item.img}" alt="${item.title}" loading="lazy" onerror="this.src='https://via.placeholder.com/180x270/1f1f1f/e50914?text=${encodeURIComponent(item.title)}'"/>
      <div class="card-rating">★ ${item.rating}</div>
      ${progressHTML}
      <div class="card-overlay">
        <div class="card-actions">
          <button class="card-btn play" title="Play" onclick="event.stopPropagation()">▶</button>
          <button class="card-btn add"  title="Add to My List" onclick="event.stopPropagation()">+</button>
        </div>
        <div class="card-title">${item.title}</div>
        <div class="card-meta">${item.genre} · ${item.seasons}</div>
      </div>
    </div>
  `;

  card.addEventListener('click', () => {
    showModal(item.title, `${item.genre} · ${item.year}`, item.seasons, item.desc, item.img);
  });

  return card;
}

/**
 * Renders skeletons as placeholders while content loads
 */
function renderSkeletons(container, count = 8) {
  for (let i = 0; i < count; i++) {
    const sk = document.createElement('div');
    sk.className = 'skeleton';
    container.appendChild(sk);
  }
}

/**
 * Populates a row with card data
 */
function populateRow(rowId, items, showProgress = false, delay = 0) {
  const row = document.getElementById(rowId);
  if (!row) return;

  renderSkeletons(row, items.length);

  setTimeout(() => {
    row.innerHTML = '';
    items.forEach(item => {
      row.appendChild(createCard(item, showProgress));
    });
    initRowScrollBtns(row);
  }, delay);
}

/**
 * Initialize scroll buttons for a row
 */
function initRowScrollBtns(row) {
  const wrapper = row.closest('.row-wrapper');
  if (!wrapper) return;
  const leftBtn  = wrapper.querySelector('.scroll-left');
  const rightBtn = wrapper.querySelector('.scroll-right');

  if (leftBtn)  leftBtn.addEventListener('click',  () => { row.scrollBy({ left: -580, behavior: 'smooth' }); });
  if (rightBtn) rightBtn.addEventListener('click', () => { row.scrollBy({ left:  580, behavior: 'smooth' }); });
}


/* ═══════════════════════════════════════════════
   UI LAYER — Modal
═══════════════════════════════════════════════ */

function showModal(title, tags, seasons, desc, imgSrc) {
  const overlay = document.getElementById('modalOverlay');
  const titleEl = document.getElementById('modalTitle');
  const tagsEl  = document.getElementById('modalTags');
  const descEl  = document.getElementById('modalDesc');
  const poster  = document.getElementById('modalPoster');

  titleEl.textContent = title;
  descEl.textContent  = desc || 'An incredible journey awaits.';

  tagsEl.innerHTML = '';
  const tagList = tags ? tags.split('·') : [];
  tagList.push(seasons);
  tagList.forEach(tag => {
    const span = document.createElement('span');
    span.textContent = tag.trim();
    tagsEl.appendChild(span);
  });

  if (imgSrc) {
    poster.innerHTML = `<img src="${imgSrc}" alt="${title}" style="width:100%;height:100%;object-fit:cover;" onerror="this.parentElement.innerHTML='<span style=\\'font-family:Bebas Neue;font-size:2.5rem;color:rgba(229,9,20,0.2);letter-spacing:4px;\\'>${title}</span>'"/>`;
  } else {
    poster.textContent = title.toUpperCase();
  }

  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal(e) {
  if (e.target === document.getElementById('modalOverlay')) closeModalDirect();
}
function closeModalDirect() {
  document.getElementById('modalOverlay').classList.remove('open');
  document.body.style.overflow = '';
}

// Close modal with Escape key
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeModalDirect();
});


/* ═══════════════════════════════════════════════
   UI LAYER — Navbar
═══════════════════════════════════════════════ */

// Navbar scroll behavior
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
}, { passive: true });

// Search toggle
const searchToggle = document.getElementById('searchToggle');
const searchBar    = document.getElementById('searchBar');
const searchInput  = document.getElementById('searchInput');

searchToggle.addEventListener('click', () => {
  searchBar.classList.toggle('open');
  if (searchBar.classList.contains('open')) searchInput.focus();
});

// Click outside to close search
document.addEventListener('click', e => {
  if (!searchToggle.contains(e.target) && !searchBar.contains(e.target)) {
    searchBar.classList.remove('open');
  }
});

// Hamburger / Mobile nav
const hamburger = document.getElementById('hamburger');
let mobileNav   = null;

hamburger.addEventListener('click', () => {
  if (!mobileNav) {
    mobileNav = document.createElement('div');
    mobileNav.className = 'mobile-nav';
    mobileNav.innerHTML = `
      <a href="#">Home</a>
      <a href="#">TV Shows</a>
      <a href="#">Movies</a>
      <a href="#">New & Popular</a>
      <a href="#">My List</a>
      <hr style="border-color:rgba(255,255,255,0.1);margin:12px 0"/>
      <a href="#">Account</a>
      <a href="#">Help Centre</a>
      <a href="#" style="color:#e50914">Sign Out</a>
    `;
    document.body.appendChild(mobileNav);

    mobileNav.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => mobileNav.classList.remove('open'));
    });
  }

  const isOpen = mobileNav.classList.toggle('open');
  document.body.style.overflow = isOpen ? 'hidden' : '';

  // Animate hamburger to X
  const spans = hamburger.querySelectorAll('span');
  if (isOpen) {
    spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
    spans[1].style.opacity   = '0';
    spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
  } else {
    spans.forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
  }
});


/* ═══════════════════════════════════════════════
   INIT
═══════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {
  populateRow('row-trending',  DATA.trending,          false, 200);
  populateRow('row-continue',  DATA.continueWatching,  true,  400);
  populateRow('row-picks',     DATA.topPicks,           false, 600);
  populateRow('row-awards',    DATA.awards,             false, 800);
});