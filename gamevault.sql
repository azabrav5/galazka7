-- Baza danych i przykładowe dane aplikacji GameVault.


CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    genre VARCHAR(60) NOT NULL,
    platform VARCHAR(60) NOT NULL,
    release_year SMALLINT NOT NULL,
    rating DECIMAL(3,1) NOT NULL,
    description VARCHAR(500) DEFAULT NULL
);

INSERT INTO games (title, genre, platform, release_year, rating, description) VALUES
('Cyberpunk 2077', 'RPG', 'PC', 2020, 9.0, 'Gra RPG osadzona w futurystycznym Night City.'),
('Red Dead Redemption 2', 'Akcja', 'PC', 2018, 9.8, 'Historia Arthura Morgana i gangu Van der Linde.'),
('Minecraft', 'Sandbox', 'PC', 2011, 9.2, 'Budowanie, eksploracja i przetrwanie w świecie z bloków.'),
('The Witcher 3: Wild Hunt', 'RPG', 'PC', 2015, 9.7, 'Przygody Geralta z Rivii w rozbudowanym świecie fantasy.'),
('Counter-Strike 2', 'FPS', 'PC', 2023, 8.5, 'Taktyczna gra drużynowa z perspektywy pierwszej osoby.');
