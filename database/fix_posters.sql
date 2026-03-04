-- ─────────────────────────────────────────────────────────────────────
--  NETFLUX — Poster URL Fix
--  Run this in phpMyAdmin > SQL tab if you already imported schema.sql.
--  Switches all poster_url values to the current media.themoviedb.org CDN.
-- ─────────────────────────────────────────────────────────────────────
USE netflux;

UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/uOOtwVbSr4QDjAGIifLDwpb2Pdl.jpg' WHERE title = 'Stranger Things';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/ztkUQFLlC19CCMYHW9o1zWhJRNq.jpg' WHERE title = 'Breaking Bad';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/1DDE0Z2Y805rqfkEjPbZsMLyPwa.jpg' WHERE title = 'The Crown';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/reEMJA1uzscCbkpeRJeTT2bjqUp.jpg' WHERE title = 'Money Heist';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/7CFCzWIZZcnxHke3yAQiGPWXHwF.jpg' WHERE title = 'Dark';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/pCGyPVrI9Fzw6rE1Pvi4BIXF6ET.jpg' WHERE title = 'Ozark';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/1QdXdRYfktUSONkl1oD5gc6Be0s.jpg' WHERE title = 'Squid Game';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/AoGsDM02UVt0npBA8OvpDcZbaMi.jpg' WHERE title = 'The Witcher';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/36xXlhEpQqVVPuiZhfoQuaY4OlA.jpg' WHERE title = 'Wednesday';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/rTmal9fDbwh5F0waol2hq35U4ah.jpg' WHERE title = 'Narcos';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/zU0htwkhNvBQdVSIKB9s6hgVeFK.jpg' WHERE title = 'The Queen\'s Gambit';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/hKWxWjFwnMvkWQawbhvC0Y7ygQ8.jpg' WHERE title = 'House of Cards';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/uXTg565ahu9RwonCX1V2Hex1NU6.jpg' WHERE title = 'Bridgerton';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/aZraQSnS9Dbvipv4WLJQ5xrhG3g.jpg' WHERE title = 'Inventing Anna';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/c0bkO416OU7YGdOFktk45H8REgL.jpg' WHERE title = 'Emily in Paris';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/6POBWybSBDBKjSs1VAQcnQC1qyt.jpg' WHERE title = 'Cobra Kai';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/qhcwrnnCnN8NE1N6XXKHFmveJR9.jpg' WHERE title = 'The Umbrella Academy';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/zuxGfRKziGHPogipnEXXykdDmyT.jpg' WHERE title = 'Locke & Key';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/z0XiwdrCQ9yVIr4O0pxzaAYRxdW.jpg' WHERE title = 'Succession';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/tzCcYBtiyTkKQwsVyZuNE4F9oUw.jpg' WHERE title = 'Unorthodox';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/uBRpPFcYAYLM7V3x6x7bP3Ucumj.jpg' WHERE title = 'Halston';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/38PkhBGRQtmVx2drvPik3F42qHO.jpg' WHERE title = 'The Haunting of Hill House';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/fbKE87mojpIETWepSbD5Qt741fp.jpg' WHERE title = 'Mindhunter';
UPDATE movies SET poster_url = 'https://media.themoviedb.org/t/p/w300/vUUqzWa2LnHIVqkaKVlVGkVcZIW.jpg' WHERE title = 'Peaky Blinders';
