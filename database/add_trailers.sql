-- ╔══════════════════════════════════════════════════════════════╗
-- ║  NETFLUX — Migration: Add YouTube trailer IDs               ║
-- ║  Run this once against an EXISTING netflux database.        ║
-- ║  Safe to skip if you are re-creating from schema.sql.       ║
-- ╚══════════════════════════════════════════════════════════════╝

USE netflux;

ALTER TABLE movies
    ADD COLUMN trailer_youtube_id VARCHAR(20) DEFAULT NULL
    AFTER poster_url;

-- ── TRENDING ──
UPDATE movies SET trailer_youtube_id = 'b9EkMc79ZSU' WHERE title = 'Stranger Things';
UPDATE movies SET trailer_youtube_id = 'HhesaQXLuRY' WHERE title = 'Breaking Bad';
UPDATE movies SET trailer_youtube_id = 'JWtnJjn6ng0' WHERE title = 'The Crown';
UPDATE movies SET trailer_youtube_id = '_InqQJRqGW4' WHERE title = 'Money Heist';
UPDATE movies SET trailer_youtube_id = 'esEirHeoGug' WHERE title = 'Dark';
UPDATE movies SET trailer_youtube_id = '5hAXVqrljbs' WHERE title = 'Ozark';
UPDATE movies SET trailer_youtube_id = 'oqxAJKy0ii4' WHERE title = 'Squid Game';
UPDATE movies SET trailer_youtube_id = 'ndl1W4ltcmg' WHERE title = 'The Witcher';
UPDATE movies SET trailer_youtube_id = 'Di310WS93z0' WHERE title = 'Wednesday';
UPDATE movies SET trailer_youtube_id = 'l0qS2oiA7Io' WHERE title = 'Narcos';

-- ── TOP PICKS ──
UPDATE movies SET trailer_youtube_id = 'CDrieqwSdgI' WHERE title = 'The Queen\'s Gambit';
UPDATE movies SET trailer_youtube_id = 'tA5o7e_XKDY' WHERE title = 'House of Cards';
UPDATE movies SET trailer_youtube_id = 'gpv7ayf_tyE' WHERE title = 'Bridgerton';
UPDATE movies SET trailer_youtube_id = 'bXDnmI310ac' WHERE title = 'Inventing Anna';
UPDATE movies SET trailer_youtube_id = 'HWN-Xn7Lbrc' WHERE title = 'Emily in Paris';
UPDATE movies SET trailer_youtube_id = 'xKgmWMBCDJ8' WHERE title = 'Cobra Kai';
UPDATE movies SET trailer_youtube_id = '0DAmWHxeLS4' WHERE title = 'The Umbrella Academy';
UPDATE movies SET trailer_youtube_id = 'sM3J23oiHwM' WHERE title = 'Locke & Key';

-- ── AWARD WINNERS ──
UPDATE movies SET trailer_youtube_id = 'OqBFDMaMxAQ' WHERE title = 'Succession';
UPDATE movies SET trailer_youtube_id = 'kIbaAJ7fnYQ' WHERE title = 'Unorthodox';
UPDATE movies SET trailer_youtube_id = '0LCqMJsMbH8' WHERE title = 'Halston';
UPDATE movies SET trailer_youtube_id = '4oVIncHpN5s' WHERE title = 'The Haunting of Hill House';
UPDATE movies SET trailer_youtube_id = 'pFJCYq9JjMQ' WHERE title = 'Mindhunter';
UPDATE movies SET trailer_youtube_id = 'oVzLB0bEIkY' WHERE title = 'Peaky Blinders';
