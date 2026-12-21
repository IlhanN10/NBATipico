-- Gemeinsame Stammdaten und persönliche Einträge
CREATE TABLE IF NOT EXISTS teams (
 id CHAR(3) PRIMARY KEY,
 name VARCHAR(80) NOT NULL,
 city VARCHAR(60) NOT NULL,
 arena VARCHAR(100) NOT NULL,
 conference ENUM('East','West') NOT NULL,
 color CHAR(7) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(32) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favorites (
 user_id INT UNSIGNED NOT NULL,
 team_id CHAR(3) NOT NULL,
 PRIMARY KEY (user_id,team_id),
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (team_id) REFERENCES teams(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notes (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 team_id CHAR(3) NOT NULL,
 body VARCHAR(1500) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (team_id) REFERENCES teams(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS games (
 id INT UNSIGNED PRIMARY KEY,
 home CHAR(3) NOT NULL,
 away CHAR(3) NOT NULL,
 starts DATETIME NOT NULL,
 FOREIGN KEY (home) REFERENCES teams(id),
 FOREIGN KEY (away) REFERENCES teams(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tips (
 user_id INT UNSIGNED NOT NULL,
 game_id INT UNSIGNED NOT NULL,
 home_score SMALLINT UNSIGNED NOT NULL,
 away_score SMALLINT UNSIGNED NOT NULL,
 PRIMARY KEY (user_id,game_id),
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (game_id) REFERENCES games(id)
) ENGINE=InnoDB;

-- Beim Neustart keine bestehenden Daten überschreiben.
INSERT INTO teams (id,name,city,arena,conference,color) VALUES
('ATL','Atlanta Hawks','Atlanta','State Farm Arena','East','#E03A3E'),
('BOS','Boston Celtics','Boston','TD Garden','East','#007A33'),
('BKN','Brooklyn Nets','Brooklyn','Barclays Center','East','#000000'),
('CHA','Charlotte Hornets','Charlotte','Spectrum Center','East','#1D1160'),
('CHI','Chicago Bulls','Chicago','United Center','East','#CE1141'),
('CLE','Cleveland Cavaliers','Cleveland','Rocket Arena','East','#860038'),
('DAL','Dallas Mavericks','Dallas','American Airlines Center','West','#00538C'),
('DEN','Denver Nuggets','Denver','Ball Arena','West','#0E2240'),
('DET','Detroit Pistons','Detroit','Little Caesars Arena','East','#C8102E'),
('GSW','Golden State Warriors','San Francisco','Chase Center','West','#1D428A'),
('HOU','Houston Rockets','Houston','Toyota Center','West','#CE1141'),
('IND','Indiana Pacers','Indianapolis','Gainbridge Fieldhouse','East','#002D62'),
('LAC','LA Clippers','Inglewood','Intuit Dome','West','#C8102E'),
('LAL','Los Angeles Lakers','Los Angeles','Crypto.com Arena','West','#552583'),
('MEM','Memphis Grizzlies','Memphis','FedExForum','West','#5D76A9'),
('MIA','Miami Heat','Miami','Kaseya Center','East','#98002E'),
('MIL','Milwaukee Bucks','Milwaukee','Fiserv Forum','East','#00471B'),
('MIN','Minnesota Timberwolves','Minneapolis','Target Center','West','#0C2340'),
('NOP','New Orleans Pelicans','New Orleans','Smoothie King Center','West','#0C2340'),
('NYK','New York Knicks','New York','Madison Square Garden','East','#006BB6'),
('OKC','Oklahoma City Thunder','Oklahoma City','Paycom Center','West','#007AC1'),
('ORL','Orlando Magic','Orlando','Kia Center','East','#0077C0'),
('PHI','Philadelphia 76ers','Philadelphia','Wells Fargo Center','East','#006BB6'),
('PHX','Phoenix Suns','Phoenix','PHX Arena','West','#1D1160'),
('POR','Portland Trail Blazers','Portland','Moda Center','West','#E03A3E'),
('SAC','Sacramento Kings','Sacramento','Golden 1 Center','West','#5A2D81'),
('SAS','San Antonio Spurs','San Antonio','Frost Bank Center','West','#C4CED4'),
('TOR','Toronto Raptors','Toronto','Scotiabank Arena','East','#CE1141'),
('UTA','Utah Jazz','Salt Lake City','Delta Center','West','#002B5C'),
('WAS','Washington Wizards','Washington','Capital One Arena','East','#002B5C')
ON DUPLICATE KEY UPDATE id=VALUES(id);

-- Fiktive Partien, Zeitangaben in UTC ab erster Einrichtung.
INSERT INTO games VALUES
(1,'BOS','NYK',UTC_TIMESTAMP()+INTERVAL 3 DAY),
(2,'LAL','GSW',UTC_TIMESTAMP()+INTERVAL 7 DAY),
(3,'OKC','DEN',UTC_TIMESTAMP()+INTERVAL 14 DAY),
(4,'MIL','CHI',UTC_TIMESTAMP()+INTERVAL 30 DAY),
(5,'DAL','HOU',UTC_TIMESTAMP()+INTERVAL 90 DAY),
(6,'MIA','ORL',UTC_TIMESTAMP()+INTERVAL 180 DAY)
ON DUPLICATE KEY UPDATE id=VALUES(id);
