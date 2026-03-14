/**
 * NETFLUX CLONE — App.js
 * Architecture:
 *  - API Layer   : Fetch wrappers for PHP backend
 *  - Render Layer: DOM generation functions
 *  - UI Layer    : Event handlers & interactions
 *
 * All data is loaded from:
 *   /Netflix_Clone--main/api/movies.php
 *   /Netflix_Clone--main/api/watch_history.php
 *   /Netflix_Clone--main/api/watchlist.php
 *   /Netflix_Clone--main/api/search.php
 */

'use strict';

/* ═══════════════════════════════════════════════
   API LAYER
   Base path keeps us independent of server root.
═══════════════════════════════════════════════ */

const BASE = '/Netflix_Clone--main/api';

/**
 * Generic fetch wrapper — always returns parsed JSON.
 * Throws on non-OK HTTP responses.
 */
async function apiFetch(url, options = {}) {
  const res = await fetch(url, {
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
    ...options,
  });
  const data = await res.json();
  if (!data.success) throw new Error(data.message || 'API error');
  return data;
}

/** Fetch movies by category (trending | picks | awards | all) */
async function fetchMovies(category) {
  const d = await apiFetch(`${BASE}/movies.php?category=${category}`);
  return d.movies || [];
}

/** Fetch Continue Watching list for current profile */
async function fetchHistory() {
  const d = await apiFetch(`${BASE}/watch_history.php`);
  return d.history || [];
}

/** Fetch My List for current profile */
async function fetchWatchlist() {
  const d = await apiFetch(`${BASE}/watchlist.php`);
  return d.watchlist || [];
}

/** Add a movie to My List */
async function apiAddToList(movieId) {
  return apiFetch(`${BASE}/watchlist.php`, {
    method: 'POST',
    body: JSON.stringify({ movie_id: movieId }),
  });
}

/** Remove a movie from My List */
async function apiRemoveFromList(movieId) {
  return apiFetch(`${BASE}/watchlist.php`, {
    method: 'DELETE',
    body: JSON.stringify({ movie_id: movieId }),
  });
}

/** Save watch progress (0-100) for a movie */
async function apiSaveProgress(movieId, progress) {
  return apiFetch(`${BASE}/watch_history.php`, {
    method: 'POST',
    body: JSON.stringify({ movie_id: movieId, progress }),
  });
}

/** Search movies */
async function apiSearch(query) {
  const d = await apiFetch(`${BASE}/search.php?q=${encodeURIComponent(query)}`);
  return d.results || [];
}

// Normalise API movie shape → same fields the render layer expects
function normalise(m) {
  return {
    id:        m.id,
    title:     m.title,
    year:      m.year,
    genre:     m.genre,
    rating:    m.rating,
    seasons:   m.seasons,
    img:       m.poster_url,
    desc:      m.description,
    progress:  m.progress_pct,
    inList:    m.in_watchlist,
    trailerId: m.trailer_youtube_id || null,
  };
}

// Track the movie currently shown in the modal
let _modalMovieId = null;

/* ─── placeholder so old DATA references don't blow up ─── */
const DATA = { trending: [], continueWatching: [], topPicks: [], awards: [] };

/* ═══════════════════════════════════════════════
   RENDER LAYER
═══════════════════════════════════════════════ */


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

  const inList = item.inList || false;
  card.innerHTML = `
    <div class="card-inner">
      <img class="card-img" src="${item.img}" alt="${item.title}" loading="lazy" onerror="this.src='https://placehold.co/180x270/1f1f1f/e50914?text=${encodeURIComponent(item.title)}'"/>
      <div class="card-rating">★ ${item.rating}</div>
      ${progressHTML}
      <div class="card-overlay">
        <div class="card-actions">
          <button class="card-btn play" title="Play" onclick="event.stopPropagation(); handlePlay(${item.id})">▶</button>
          <button class="card-btn add ${inList ? 'in-list' : ''}" title="${inList ? 'Remove from My List' : 'Add to My List'}"
                  data-id="${item.id}" onclick="event.stopPropagation(); toggleWatchlistCard(this, ${item.id})">${inList ? '✓' : '+'}</button>
        </div>
        <div class="card-title">${item.title}</div>
        <div class="card-meta">${item.genre} · ${item.seasons}</div>
      </div>
    </div>
  `;

  card.addEventListener('click', () => {
    showModal(
      item.title,
      `${item.genre} · ${item.year}`,
      item.seasons,
      item.desc,
      item.img,
      item.id,
      item.inList || false,
      item.trailerId || null
    );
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

function showModal(title, tags, seasons, desc, imgSrc, movieId = null, inList = false, trailerId = null) {
  const overlay   = document.getElementById('modalOverlay');
  const titleEl   = document.getElementById('modalTitle');
  const tagsEl    = document.getElementById('modalTags');
  const descEl    = document.getElementById('modalDesc');
  const poster    = document.getElementById('modalPoster');
  const listBtn   = document.getElementById('modalWatchlistBtn');

  // Track for watchlist toggling
  _modalMovieId = movieId;
  if (listBtn) {
    listBtn.dataset.inList = inList ? '1' : '0';
    listBtn.textContent    = inList ? '✓ My List' : '+ My List';
  }

  // Wire the play button to save progress for this movie
  const playBtn = document.getElementById('modalPlayBtn');
  if (playBtn) playBtn.onclick = movieId ? () => handlePlay(movieId) : null;

  // Show / hide the trailer button depending on whether this title has a YouTube ID
  const trailerBtn = document.getElementById('modalTrailerBtn');
  if (trailerBtn) {
    if (trailerId) {
      trailerBtn.style.display = '';
      trailerBtn.dataset.trailerId = trailerId;
    } else {
      trailerBtn.style.display = 'none';
    }
  }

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

  // Restore poster image (clears any previously playing trailer iframe)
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
  // Remove any playing iframe so trailer audio stops immediately
  const poster = document.getElementById('modalPoster');
  if (poster) poster.innerHTML = '';
}

/**
 * Embed a YouTube trailer inside the modal poster area.
 * Uses youtube-nocookie.com for privacy-enhanced mode.
 */
function playTrailer(trailerId) {
  if (!trailerId) return;
  const poster = document.getElementById('modalPoster');
  poster.innerHTML = `
    <iframe
      class="trailer-iframe"
      src="https://www.youtube-nocookie.com/embed/${trailerId}?autoplay=1&rel=0&modestbranding=1"
      allow="autoplay; encrypted-media; fullscreen"
      allowfullscreen
    ></iframe>`;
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
    // Use the real logout route when running under a PHP session; fall back to # otherwise
    const logoutHref = (typeof window.NETFLUX_USER !== 'undefined')
      ? '/Netflix_Clone--main/auth/logout.php'
      : '#';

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
      <a href="${logoutHref}" style="color:#e50914">Sign Out</a>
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
   TOAST NOTIFICATIONS
═══════════════════════════════════════════════ */

/**
 * Show a brief non-blocking toast message.
 * @param {string} message
 * @param {'success'|'error'|'info'} type
 */
function showToast(message, type = 'success') {
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.textContent = message;
  document.body.appendChild(toast);

  // Trigger entrance animation on next frame
  requestAnimationFrame(() => toast.classList.add('toast-visible'));

  setTimeout(() => {
    toast.classList.remove('toast-visible');
    toast.addEventListener('transitionend', () => toast.remove(), { once: true });
  }, 3000);
}


/* ═══════════════════════════════════════════════
   WATCHLIST TOGGLE HELPERS
═══════════════════════════════════════════════ */

/** Called from card + button */
async function toggleWatchlistCard(btn, movieId) {
  const isInList = btn.classList.contains('in-list');
  try {
    if (isInList) {
      await apiRemoveFromList(movieId);
      btn.classList.remove('in-list');
      btn.textContent = '+';
      btn.title = 'Add to My List';
      showToast('Removed from My List');
    } else {
      await apiAddToList(movieId);
      btn.classList.add('in-list');
      btn.textContent = '✓';
      btn.title = 'Remove from My List';
      showToast('Added to My List');
    }
    // Refresh My List row
    loadMyList();
  } catch (e) {
    console.error('Watchlist error:', e.message);
    showToast('Something went wrong', 'error');
  }
}

/** Called from modal My List button */
async function toggleWatchlistModal() {
  if (!_modalMovieId) return;
  const btn = document.getElementById('modalWatchlistBtn');
  const isInList = btn.dataset.inList === '1';
  try {
    if (isInList) {
      await apiRemoveFromList(_modalMovieId);
      btn.textContent = '+ My List';
      btn.dataset.inList = '0';
      showToast('Removed from My List');
    } else {
      await apiAddToList(_modalMovieId);
      btn.textContent = '✓ My List';
      btn.dataset.inList = '1';
      showToast('Added to My List');
    }
    loadMyList();
  } catch (e) {
    console.error('Watchlist modal error:', e.message);
    showToast('Something went wrong', 'error');
  }
}

/** Simulate play — saves progress to backend */
function handlePlay(movieId) {
  const fakeProgress = Math.floor(Math.random() * 80) + 10; // 10–89%
  showToast('Now playing…', 'info');
  apiSaveProgress(movieId, fakeProgress)
    .then(() => loadContinueWatching())
    .catch(console.error);
}


/* ═══════════════════════════════════════════════
   ROW LOADERS  (async, hit the PHP APIs)
═══════════════════════════════════════════════ */

async function loadRow(rowId, category, showProgress = false) {
  const row = document.getElementById(rowId);
  if (!row) return;
  renderSkeletons(row, 8);
  try {
    const rawMovies = await fetchMovies(category);
    const movies    = rawMovies.map(normalise);
    row.innerHTML   = '';
    movies.forEach(m => row.appendChild(createCard(m, showProgress)));
    initRowScrollBtns(row);
  } catch (e) {
    row.innerHTML = `<p style="color:#e50914;padding:16px">Failed to load: ${e.message}</p>`;
  }
}

async function loadContinueWatching() {
  const row = document.getElementById('row-continue');
  if (!row) return;
  renderSkeletons(row, 6);
  try {
    const history = await fetchHistory();
    row.innerHTML  = '';
    if (!history.length) {
      row.innerHTML = '<p style="color:#666;padding:16px">Nothing watched yet. Start exploring!</p>';
      return;
    }
    history.map(normalise).forEach(m => row.appendChild(createCard(m, true)));
    initRowScrollBtns(row);
  } catch (e) {
    row.innerHTML = `<p style="color:#e50914;padding:16px">${e.message}</p>`;
  }
}

async function loadMyList() {
  const section = document.getElementById('section-mylist');
  const row     = document.getElementById('row-mylist');
  if (!row || !section) return;
  try {
    const list = await fetchWatchlist();
    if (!list.length) {
      section.style.display = 'none';
      return;
    }
    section.style.display = '';
    row.innerHTML = '';
    list.map(normalise).forEach(m => row.appendChild(createCard(m, false)));
    initRowScrollBtns(row);
  } catch (e) {
    section.style.display = 'none';
  }
}


/* ═══════════════════════════════════════════════
   LIVE SEARCH
═══════════════════════════════════════════════ */

let _searchTimer = null;

function handleSearch(query) {
  clearTimeout(_searchTimer);
  const section = document.getElementById('section-search');
  const row     = document.getElementById('row-search');
  const heading = document.getElementById('search-heading');

  if (!query.trim()) {
    section.style.display = 'none';
    return;
  }

  _searchTimer = setTimeout(async () => {
    section.style.display = '';
    heading.textContent   = `Results for "${query}"`;
    renderSkeletons(row, 6);
    try {
      const results = await apiSearch(query);
      row.innerHTML = '';
      if (!results.length) {
        row.innerHTML = `<p style="color:#666;padding:16px">No results found for "${query}".</p>`;
        return;
      }
      results.map(normalise).forEach(m => row.appendChild(createCard(m, false)));
      initRowScrollBtns(row);
    } catch (e) {
      row.innerHTML = `<p style="color:#e50914;padding:16px">${e.message}</p>`;
    }
  }, 350); // debounce 350 ms
}


/* ═══════════════════════════════════════════════
   INIT
═══════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {
  // Load all rows in parallel
  loadRow('row-trending', 'trending', false);
  loadContinueWatching();
  loadRow('row-picks',  'picks',  false);
  loadRow('row-awards', 'awards', false);
  loadMyList();

  // Wire live search to the existing input
  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', e => handleSearch(e.target.value));
  }

  // My List nav link scrolls to the section
  const myListNav = document.getElementById('myListNav');
  if (myListNav) {
    myListNav.addEventListener('click', e => {
      e.preventDefault();
      const sec = document.getElementById('section-mylist');
      if (sec) sec.scrollIntoView({ behavior: 'smooth' });
    });
  }
});