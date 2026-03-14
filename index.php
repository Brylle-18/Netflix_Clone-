<?php
/**
 * NETFLUX — Protected Home Page
 * Requires a valid session; otherwise redirects to login.
 */
require_once __DIR__ . '/includes/session.php';

requireAuth();   // Redirects to /auth/login.php if not logged in

$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Netflux — Watch Anywhere</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="/Netflix_Clone--main/favicon.svg" />
  <link rel="stylesheet" href="Styles.css" />

  <!-- Pass PHP session data to JavaScript -->
  <script>
    window.NETFLUX_USER = <?= json_encode([
      'id'         => $user['user_id'],
      'profile_id' => $user['profile_id'],
      'full_name'  => $user['full_name'],
      'email'      => $user['email'],
      'plan'       => $user['plan'],
    ]) ?>;
  </script>
</head>
<body>

  <!-- ═══════════════════════════ NAVBAR ═══════════════════════════ -->
  <nav class="navbar" id="navbar">
    <div class="nav-left">
      <a href="#" class="logo">NETFLUX</a>
      <ul class="nav-links" id="navLinks">
        <li><a href="#" class="active">Home</a></li>
        <li><a href="#">TV Shows</a></li>
        <li><a href="#">Movies</a></li>
        <li><a href="#">New &amp; Popular</a></li>
        <li><a href="#" id="myListNav">My List</a></li>
      </ul>
    </div>
    <div class="nav-right">
      <button class="icon-btn" id="searchToggle" aria-label="Search">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </button>
      <div class="search-bar" id="searchBar">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Titles, people, genres" id="searchInput" />
      </div>
      <button class="icon-btn" aria-label="Notifications">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="notif-dot"></span>
      </button>
      <div class="avatar" id="avatarBtn">
        <img src="https://api.dicebear.com/7.x/bottts/svg?seed=<?= urlencode($user['email']) ?>" alt="Profile" />
        <div class="dropdown" id="dropdown">
          <a href="#">👤 Manage Profiles</a>
          <a href="#">⚙️ Account</a>
          <span style="font-size:.8rem;color:#888;padding:4px 16px;display:block;">
            <?= htmlspecialchars($user['full_name']) ?> · <?= ucfirst($user['plan']) ?>
          </span>
          <a href="#">❓ Help Center</a>
          <hr/>
          <a href="/Netflix_Clone--main/auth/logout.php">Sign out of Netflux</a>
        </div>
      </div>
      <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- ═══════════════════════════ HERO ═══════════════════════════ -->
  <section class="hero" id="hero">
    <div class="hero-bg">
      <div class="hero-gradient"></div>
      <div class="hero-grid"></div>
      <div class="floating-cards">
        <div class="fc fc1"><img src="https://media.themoviedb.org/t/p/w300/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg" alt=""/></div>
        <div class="fc fc2"><img src="https://media.themoviedb.org/t/p/w300/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg" alt=""/></div>
        <div class="fc fc3"><img src="https://media.themoviedb.org/t/p/w300/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg" alt=""/></div>
        <div class="fc fc4"><img src="https://media.themoviedb.org/t/p/w300/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg" alt=""/></div>
        <div class="fc fc5"><img src="https://media.themoviedb.org/t/p/w300/velWPhVR7vmA7GaHF2hgPEFGMnr.jpg" alt=""/></div>
      </div>
    </div>
    <div class="hero-content">
      <div class="hero-badge">🔥 #1 in the World Today</div>
      <h1 class="hero-title">Unlimited<br/><span>Stories.</span></h1>
      <p class="hero-subtitle">Watch anywhere. Cancel anytime. Stream the world's best TV shows, movies, anime, and documentaries.</p>
      <div class="hero-actions">
        <button class="btn-primary" onclick="showModal('Stranger Things', 'Sci-Fi · Thriller · 2016', '4 Seasons', 'When a boy vanishes, a small town uncovers a mystery involving secret experiments, terrifying supernatural forces and one strange little girl.')">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          Play Now
        </button>
        <button class="btn-secondary" onclick="showModal('Stranger Things', 'Sci-Fi · Thriller · 2016', '4 Seasons', 'When a boy vanishes, a small town uncovers a mystery involving secret experiments, terrifying supernatural forces and one strange little girl.')">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
          More Info
        </button>
      </div>
      <div class="hero-meta">
        <span class="meta-tag">4K Ultra HD</span>
        <span class="meta-tag">Dolby Atmos</span>
        <span class="meta-tag">16+</span>
      </div>
    </div>
    <div class="hero-scroll-hint">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
  </section>

  <!-- ═══════════════════════════ MAIN CONTENT ═══════════════════════════ -->
  <main class="main-content">

    <!-- Row: Trending -->
    <section class="row-section">
      <h2 class="row-title"><span class="row-rank">N</span> Trending Now</h2>
      <div class="row-wrapper">
        <button class="scroll-btn scroll-left" aria-label="Scroll left">&#8249;</button>
        <div class="row" id="row-trending"></div>
        <button class="scroll-btn scroll-right" aria-label="Scroll right">&#8250;</button>
      </div>
    </section>

    <!-- Row: Continue Watching -->
    <section class="row-section">
      <h2 class="row-title">Continue Watching for <span class="profile-name"><?= htmlspecialchars($user['full_name']) ?></span></h2>
      <div class="row-wrapper">
        <button class="scroll-btn scroll-left" aria-label="Scroll left">&#8249;</button>
        <div class="row" id="row-continue"></div>
        <button class="scroll-btn scroll-right" aria-label="Scroll right">&#8250;</button>
      </div>
    </section>

    <!-- Featured Banner -->
    <div class="featured-banner">
      <div class="featured-content">
        <div class="featured-label">NEW SERIES</div>
        <h2>The Last Kingdom</h2>
        <p>An epic tale of warriors, kings, and betrayal set in medieval England. 5 Seasons of edge-of-your-seat drama.</p>
        <div class="featured-actions">
          <button class="btn-primary sm" onclick="showModal('The Last Kingdom','Historical · Drama · 2015','5 Seasons','An epic tale of warriors, kings, and betrayal set in medieval England.')">▶ Watch Now</button>
          <button class="btn-ghost sm" onclick="toggleWatchlistCard(this, null)">+ My List</button>
        </div>
      </div>
      <div class="featured-img">
        <img src="https://media.themoviedb.org/t/p/w500/jsCsKKr7jwFxdkuUiAcEMlPmU5.jpg" alt="The Last Kingdom" onerror="this.style.display='none'"/>
      </div>
    </div>

    <!-- Row: Top Picks -->
    <section class="row-section">
      <h2 class="row-title">Top Picks for You</h2>
      <div class="row-wrapper">
        <button class="scroll-btn scroll-left" aria-label="Scroll left">&#8249;</button>
        <div class="row" id="row-picks"></div>
        <button class="scroll-btn scroll-right" aria-label="Scroll right">&#8250;</button>
      </div>
    </section>

    <!-- Row: Award Winners -->
    <section class="row-section">
      <h2 class="row-title">🏆 Award-Winning Series</h2>
      <div class="row-wrapper">
        <button class="scroll-btn scroll-left" aria-label="Scroll left">&#8249;</button>
        <div class="row" id="row-awards"></div>
        <button class="scroll-btn scroll-right" aria-label="Scroll right">&#8250;</button>
      </div>
    </section>

    <!-- Row: My List -->
    <section class="row-section" id="section-mylist" style="display:none;">
      <h2 class="row-title">📌 My List</h2>
      <div class="row-wrapper">
        <button class="scroll-btn scroll-left" aria-label="Scroll left">&#8249;</button>
        <div class="row" id="row-mylist"></div>
        <button class="scroll-btn scroll-right" aria-label="Scroll right">&#8250;</button>
      </div>
    </section>

    <!-- Search Results -->
    <section class="row-section" id="section-search" style="display:none;">
      <h2 class="row-title" id="search-heading">Search Results</h2>
      <div class="row-wrapper">
        <button class="scroll-btn scroll-left" aria-label="Scroll left">&#8249;</button>
        <div class="row" id="row-search"></div>
        <button class="scroll-btn scroll-right" aria-label="Scroll right">&#8250;</button>
      </div>
    </section>

  </main>

  <!-- ═══════════════════════════ MODAL ═══════════════════════════ -->
  <div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
    <div class="modal" id="modal">
      <button class="modal-close" onclick="closeModalDirect()">✕</button>
      <div class="modal-hero">
        <div class="modal-hero-gradient"></div>
        <div class="modal-poster" id="modalPoster"></div>
      </div>
      <div class="modal-body">
        <div class="modal-actions">
          <button class="btn-primary sm" id="modalPlayBtn">▶ Play</button>
          <button class="btn-secondary sm" id="modalTrailerBtn" onclick="playTrailer(this.dataset.trailerId)" style="display:none">▶ Trailer</button>
          <button class="btn-ghost sm" id="modalWatchlistBtn" onclick="toggleWatchlistModal()">+ My List</button>
          <button class="btn-ghost sm">👍 Rate</button>
        </div>
        <div class="modal-info">
          <div class="modal-tags" id="modalTags"></div>
          <h2 id="modalTitle"></h2>
          <p id="modalDesc"></p>
        </div>
        <div class="modal-episodes">
          <h3>Episodes</h3>
          <div class="episode-list">
            <div class="episode-item"><span class="ep-num">E1</span><div class="ep-info"><strong>Chapter One: The Vanishing</strong><p>47 min · A boy goes missing; his friends discover supernatural forces at work.</p></div><button class="ep-play">▶</button></div>
            <div class="episode-item"><span class="ep-num">E2</span><div class="ep-info"><strong>Chapter Two: The Weirdo</strong><p>55 min · A mysterious girl with strange powers arrives in Hawkins.</p></div><button class="ep-play">▶</button></div>
            <div class="episode-item"><span class="ep-num">E3</span><div class="ep-info"><strong>Chapter Three: Holly, Jolly</strong><p>51 min · Joyce receives a message from Will through unusual means.</p></div><button class="ep-play">▶</button></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══════════════════════════ FOOTER ═══════════════════════════ -->
  <footer class="footer">
    <div class="footer-inner">
      <p class="footer-tagline">Questions? Call 1-800-NETFLUX</p>
      <div class="footer-links">
        <a href="#">FAQ</a><a href="#">Help Centre</a><a href="#">Account</a>
        <a href="#">Media Centre</a><a href="#">Investor Relations</a><a href="#">Jobs</a>
        <a href="#">Cookie Preferences</a><a href="#">Privacy</a><a href="#">Terms</a>
        <a href="#">Contact Us</a><a href="#">Speed Test</a><a href="#">Legal Notices</a>
      </div>
      <select class="lang-select"><option>🌐 English</option><option>Español</option><option>Français</option></select>
      <p class="footer-copy">© 2026 Netflux. All rights reserved. A clone project.</p>
    </div>
  </footer>

  <script src="App.js"></script>
</body>
</html>
