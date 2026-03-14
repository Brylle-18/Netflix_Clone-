-- ╔══════════════════════════════════════════════════════════════╗
-- ║          NETFLUX — Full Database Schema + Seed Data          ║
-- ║  Engine: MySQL 8+  |  Charset: utf8mb4                       ║
-- ╚══════════════════════════════════════════════════════════════╝

CREATE DATABASE IF NOT EXISTS netflux CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE netflux;

-- ─────────────────────────────────────────────
--  USERS
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email           VARCHAR(255) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    full_name       VARCHAR(100) NOT NULL,
    plan            ENUM('basic','standard','premium') NOT NULL DEFAULT 'standard',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
--  PROFILES  (up to 5 per user, like real Netflix)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS profiles (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    name        VARCHAR(50)  NOT NULL,
    avatar_seed VARCHAR(50)  NOT NULL DEFAULT 'default',
    is_kids     TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
--  MOVIES / SHOWS CATALOG
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS movies (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200) NOT NULL,
    year        SMALLINT     NOT NULL,
    genre       VARCHAR(100) NOT NULL,
    rating      DECIMAL(3,1) NOT NULL DEFAULT 0.0,
    seasons     VARCHAR(50)  NOT NULL DEFAULT '',   -- e.g. "4 Seasons" or "1h 54m"
    description TEXT         NOT NULL,
    poster_url         VARCHAR(500) NOT NULL,
    trailer_youtube_id VARCHAR(20)  DEFAULT NULL,          -- YouTube video ID (11 chars)
    type        ENUM('movie','series') NOT NULL DEFAULT 'series',
    category    VARCHAR(50)  NOT NULL DEFAULT 'trending', -- trending|continue|picks|awards
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    FULLTEXT idx_search (title, genre, description)
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
--  WATCHLIST  (My List)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS watchlist (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    profile_id  INT UNSIGNED NOT NULL,
    movie_id    INT UNSIGNED NOT NULL,
    added_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_profile_movie (profile_id, movie_id),
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id)   REFERENCES movies(id)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
--  WATCH HISTORY  (Continue Watching)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS watch_history (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    profile_id   INT UNSIGNED NOT NULL,
    movie_id     INT UNSIGNED NOT NULL,
    progress_pct TINYINT UNSIGNED NOT NULL DEFAULT 0,  -- 0–100
    last_watched TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_profile_movie (profile_id, movie_id),
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id)   REFERENCES movies(id)   ON DELETE CASCADE,
    INDEX idx_last_watched (profile_id, last_watched DESC)
) ENGINE=InnoDB;

-- ══════════════════════════════════════════════
--  SEED DATA
-- ══════════════════════════════════════════════

INSERT INTO movies (title, year, genre, rating, seasons, description, poster_url, trailer_youtube_id, type, category) VALUES

-- ── TRENDING ──
('Stranger Things',       2016, 'Sci-Fi · Thriller',    8.7, '4 Seasons',  'When a boy vanishes, a small town uncovers a mystery involving secret experiments and terrifying supernatural forces.',                                         'https://media.themoviedb.org/t/p/w300/uOOtwVbSr4QDjAGIifLDwpb2Pdl.jpg', 'b9EkMc79ZSU', 'series', 'trending'),
('Breaking Bad',          2008, 'Crime · Drama',         9.5, '5 Seasons',  'A chemistry teacher diagnosed with cancer turns to a life of crime, producing and selling methamphetamine.',                                                    'https://media.themoviedb.org/t/p/w300/ztkUQFLlC19CCMYHW9o1zWhJRNq.jpg', 'HhesaQXLuRY', 'series', 'trending'),
('The Crown',             2016, 'Historical · Drama',    8.6, '6 Seasons',  'Follows the political rivalries and romance of Queen Elizabeth II\'s reign.',                                                                                   'https://media.themoviedb.org/t/p/w300/1DDE0Z2Y805rqfkEjPbZsMLyPwa.jpg', 'JWtnJjn6ng0', 'series', 'trending'),
('Money Heist',           2017, 'Thriller · Crime',      8.2, '5 Parts',    'A mysterious criminal known as The Professor recruits a band of thieves to carry out an elaborate heist.',                                                      'https://media.themoviedb.org/t/p/w300/reEMJA1uzscCbkpeRJeTT2bjqUp.jpg', '_InqQJRqGW4', 'series', 'trending'),
('Dark',                  2017, 'Mystery · Sci-Fi',      8.8, '3 Seasons',  'A family saga with a supernatural twist, set in a German town where four families struggle with a child disappearance.',                                       'https://media.themoviedb.org/t/p/w300/7CFCzWIZZcnxHke3yAQiGPWXHwF.jpg', 'esEirHeoGug', 'series', 'trending'),
('Ozark',                 2017, 'Crime · Thriller',      8.4, '4 Seasons',  'A financial advisor drags his family from Chicago to Missouri to launder money for a Mexican drug lord.',                                                       'https://media.themoviedb.org/t/p/w300/pCGyPVrI9Fzw6rE1Pvi4BIXF6ET.jpg', '5hAXVqrljbs', 'series', 'trending'),
('Squid Game',            2021, 'Thriller · Drama',      8.0, '2 Seasons',  'Hundreds of cash-strapped players accept a strange invitation to compete in children\'s games for a massive prize.',                                           'https://media.themoviedb.org/t/p/w300/1QdXdRYfktUSONkl1oD5gc6Be0s.jpg', 'oqxAJKy0ii4', 'series', 'trending'),
('The Witcher',           2019, 'Fantasy · Adventure',   8.2, '3 Seasons',  'Geralt of Rivia, a mutated monster-hunter for hire, journeys toward his destiny in a turbulent world.',                                                         'https://media.themoviedb.org/t/p/w300/AoGsDM02UVt0npBA8OvpDcZbaMi.jpg', 'ndl1W4ltcmg', 'series', 'trending'),
('Wednesday',             2022, 'Comedy · Horror',       8.1, '2 Seasons',  'Wednesday Addams is sent to Nevermore Academy, where she attempts to solve a supernatural mystery.',                                                             'https://media.themoviedb.org/t/p/w300/36xXlhEpQqVVPuiZhfoQuaY4OlA.jpg', 'Di310WS93z0', 'series', 'trending'),
('Narcos',                2015, 'Crime · Biography',     8.8, '3 Seasons',  'A chronicled look at the criminal exploits of Colombian drug lord Pablo Escobar.',                                                                              'https://media.themoviedb.org/t/p/w300/rTmal9fDbwh5F0waol2hq35U4ah.jpg', 'l0qS2oiA7Io', 'series', 'trending'),

-- ── TOP PICKS ──
('The Queen\'s Gambit',   2020, 'Drama',                 8.6, 'Limited',    'An orphaned chess prodigy struggles with addiction while becoming a grandmaster.',                                                                              'https://media.themoviedb.org/t/p/w300/zU0htwkhNvBQdVSIKB9s6hgVeFK.jpg', 'CDrieqwSdgI', 'series', 'picks'),
('House of Cards',        2013, 'Political · Drama',     8.7, '6 Seasons',  'Ruthless politician Frank Underwood climbs his way to power in Washington D.C.',                                                                               'https://media.themoviedb.org/t/p/w300/hKWxWjFwnMvkWQawbhvC0Y7ygQ8.jpg', 'tA5o7e_XKDY', 'series', 'picks'),
('Bridgerton',            2020, 'Romance · Period',      7.3, '3 Seasons',  'Navigating the high society of Regency-era London, eight siblings each search for love.',                                                                      'https://media.themoviedb.org/t/p/w300/uXTg565ahu9RwonCX1V2Hex1NU6.jpg', 'gpv7ayf_tyE', 'series', 'picks'),
('Inventing Anna',        2022, 'Crime · Drama',         6.8, 'Limited',    'A journalist investigates the case of Anna Delvey, who conned New York\'s elite.',                                                                             'https://media.themoviedb.org/t/p/w300/aZraQSnS9Dbvipv4WLJQ5xrhG3g.jpg', 'bXDnmI310ac', 'series', 'picks'),
('Emily in Paris',        2020, 'Comedy · Romance',      7.2, '4 Seasons',  'A driven American woman is unexpectedly recruited to work in Paris.',                                                                                          'https://media.themoviedb.org/t/p/w300/c0bkO416OU7YGdOFktk45H8REgL.jpg', 'HWN-Xn7Lbrc', 'series', 'picks'),
('Cobra Kai',             2018, 'Drama · Action',        8.5, '6 Seasons',  '34 years after the 1984 All Valley Karate Tournament, Johnny Lawrence reopens the Cobra Kai dojo.',                                                            'https://media.themoviedb.org/t/p/w300/6POBWybSBDBKjSs1VAQcnQC1qyt.jpg', 'xKgmWMBCDJ8', 'series', 'picks'),
('The Umbrella Academy',  2019, 'Sci-Fi · Action',       7.9, '3 Seasons',  'Dysfunctional adopted siblings reunite to solve their father\'s mysterious death.',                                                                            'https://media.themoviedb.org/t/p/w300/qhcwrnnCnN8NE1N6XXKHFmveJR9.jpg', '0DAmWHxeLS4', 'series', 'picks'),
('Locke & Key',           2020, 'Fantasy · Horror',      7.5, '3 Seasons',  'After their father\'s murder, a family moves to their ancestral home where they discover magical keys.',                                                       'https://media.themoviedb.org/t/p/w300/zuxGfRKziGHPogipnEXXykdDmyT.jpg', 'sM3J23oiHwM', 'series', 'picks'),

-- ── AWARD WINNERS ──
('Succession',            2018, 'Drama',                 9.0, '4 Seasons',  'A dysfunctional family controls one of the biggest media conglomerates. Based on the Roy family.',                                                             'https://media.themoviedb.org/t/p/w300/z0XiwdrCQ9yVIr4O0pxzaAYRxdW.jpg', 'OqBFDMaMxAQ', 'series', 'awards'),
('Unorthodox',            2020, 'Drama',                 8.0, 'Limited',    'A young Jewish woman flees her ultra-Orthodox community in Brooklyn.',                                                                                          'https://media.themoviedb.org/t/p/w300/tzCcYBtiyTkKQwsVyZuNE4F9oUw.jpg', 'kIbaAJ7fnYQ', 'series', 'awards'),
('Halston',               2021, 'Biography · Drama',     6.7, 'Limited',    'Fashion designer Roy Halston Frowick rises to fame in 1970s New York.',                                                                                        'https://media.themoviedb.org/t/p/w300/uBRpPFcYAYLM7V3x6x7bP3Ucumj.jpg', '0LCqMJsMbH8', 'series', 'awards'),
('The Haunting of Hill House', 2018, 'Horror',           8.6, '1 Season',   'Siblings who grew up in a haunted house are haunted by the events years later.',                                                                               'https://media.themoviedb.org/t/p/w300/38PkhBGRQtmVx2drvPik3F42qHO.jpg', '4oVIncHpN5s', 'series', 'awards'),
('Mindhunter',            2017, 'Crime · Thriller',      8.6, '2 Seasons',  'FBI agents develop modern serial killer profiling techniques.',                                                                                                 'https://media.themoviedb.org/t/p/w300/fbKE87mojpIETWepSbD5Qt741fp.jpg', 'pFJCYq9JjMQ', 'series', 'awards'),
('Peaky Blinders',        2013, 'Crime · Drama',         8.8, '6 Seasons',  'A gangster family epic set in 1919 Birmingham, England.',                                                                                                      'https://media.themoviedb.org/t/p/w300/vUUqzWa2LnHIVqkaKVlVGkVcZIW.jpg', 'oVzLB0bEIkY', 'series', 'awards');

-- ── Demo user (password = "password123")
INSERT INTO users (email, password_hash, full_name, plan) VALUES
('demo@netflux.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Demo User', 'premium');

-- Demo profile for demo user
INSERT INTO profiles (user_id, name, avatar_seed) VALUES (1, 'Demo', 'netflux');
