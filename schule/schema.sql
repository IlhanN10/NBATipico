-- Gemeinsame Stammdaten und persönliche Einträge
CREATE TABLE IF NOT EXISTS teams (
 id CHAR(3) PRIMARY KEY,
 name VARCHAR(80) NOT NULL,
 city VARCHAR(60) NOT NULL,
 arena VARCHAR(100) NOT NULL,
 conference ENUM('East','West') NOT NULL
) ENGINE=InnoDB;

-- Der kombinierte Primärschlüssel erlaubt jedes Team pro Browser höchstens einmal.
CREATE TABLE IF NOT EXISTS favorites (
 browser_id CHAR(64) NOT NULL,
 team_id CHAR(3) NOT NULL,
 PRIMARY KEY (browser_id,team_id),
 FOREIGN KEY (team_id) REFERENCES teams(id)
) ENGINE=InnoDB;

-- Eine eigene ID erlaubt mehrere Notizen desselben Browsers zum gleichen Team.
CREATE TABLE IF NOT EXISTS notes (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 browser_id CHAR(64) NOT NULL,
 team_id CHAR(3) NOT NULL,
 body VARCHAR(1500) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (team_id) REFERENCES teams(id)
) ENGINE=InnoDB;

-- Beim Neustart keine bestehenden Daten überschreiben.
INSERT INTO teams (id,name,city,arena,conference) VALUES
('ATL','Atlanta Hawks','Atlanta','State Farm Arena','East'),
('BOS','Boston Celtics','Boston','TD Garden','East'),
('BKN','Brooklyn Nets','Brooklyn','Barclays Center','East'),
('CHA','Charlotte Hornets','Charlotte','Spectrum Center','East'),
('CHI','Chicago Bulls','Chicago','United Center','East'),
('CLE','Cleveland Cavaliers','Cleveland','Rocket Arena','East'),
('DAL','Dallas Mavericks','Dallas','American Airlines Center','West'),
('DEN','Denver Nuggets','Denver','Ball Arena','West'),
('DET','Detroit Pistons','Detroit','Little Caesars Arena','East'),
('GSW','Golden State Warriors','San Francisco','Chase Center','West'),
('HOU','Houston Rockets','Houston','Toyota Center','West'),
('IND','Indiana Pacers','Indianapolis','Gainbridge Fieldhouse','East'),
('LAC','LA Clippers','Inglewood','Intuit Dome','West'),
('LAL','Los Angeles Lakers','Los Angeles','Crypto.com Arena','West'),
('MEM','Memphis Grizzlies','Memphis','FedExForum','West'),
('MIA','Miami Heat','Miami','Kaseya Center','East'),
('MIL','Milwaukee Bucks','Milwaukee','Fiserv Forum','East'),
('MIN','Minnesota Timberwolves','Minneapolis','Target Center','West'),
('NOP','New Orleans Pelicans','New Orleans','Smoothie King Center','West'),
('NYK','New York Knicks','New York','Madison Square Garden','East'),
('OKC','Oklahoma City Thunder','Oklahoma City','Paycom Center','West'),
('ORL','Orlando Magic','Orlando','Kia Center','East'),
('PHI','Philadelphia 76ers','Philadelphia','Wells Fargo Center','East'),
('PHX','Phoenix Suns','Phoenix','PHX Arena','West'),
('POR','Portland Trail Blazers','Portland','Moda Center','West'),
('SAC','Sacramento Kings','Sacramento','Golden 1 Center','West'),
('SAS','San Antonio Spurs','San Antonio','Frost Bank Center','West'),
('TOR','Toronto Raptors','Toronto','Scotiabank Arena','East'),
('UTA','Utah Jazz','Salt Lake City','Delta Center','West'),
('WAS','Washington Wizards','Washington','Capital One Arena','East')
ON DUPLICATE KEY UPDATE id=VALUES(id);
