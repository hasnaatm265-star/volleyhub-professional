CREATE DATABASE IF NOT EXISTS volleyhub_professional CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE volleyhub_professional;

CREATE TABLE IF NOT EXISTS teams (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, short_name VARCHAR(30) DEFAULT '',
 coach_id INT NULL, coach VARCHAR(120) DEFAULT '', city VARCHAR(120) DEFAULT '', logo VARCHAR(255) DEFAULT '',
 description TEXT, status ENUM('Active','Inactive') DEFAULT 'Active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coaches (
 id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(120) NOT NULL, phone VARCHAR(40) DEFAULT '',
 email VARCHAR(150) DEFAULT '', experience_years INT DEFAULT 0, specialty VARCHAR(120) DEFAULT '',
 photo VARCHAR(255) DEFAULT '', status ENUM('Active','Inactive') DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS players (
 id INT AUTO_INCREMENT PRIMARY KEY, team_id INT NULL, full_name VARCHAR(120) NOT NULL, jersey_no INT DEFAULT 0,
 position_name VARCHAR(60) DEFAULT '', phone VARCHAR(40) DEFAULT '', age INT NULL, height_cm INT NULL,
 photo VARCHAR(255) DEFAULT '', status ENUM('Active','Inactive') DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_player_team FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS venues (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, address VARCHAR(255) DEFAULT '',
 court_type VARCHAR(60) DEFAULT 'Indoor', capacity INT DEFAULT 0, notes TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tournaments (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, venue VARCHAR(150) DEFAULT '',
 start_date DATE NULL, end_date DATE NULL, status ENUM('Upcoming','Ongoing','Completed') DEFAULT 'Upcoming',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tournament_teams (
 id INT AUTO_INCREMENT PRIMARY KEY, tournament_id INT NOT NULL, team_id INT NOT NULL,
 UNIQUE KEY uq_tournament_team(tournament_id,team_id),
 FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE,
 FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS matches (
 id INT AUTO_INCREMENT PRIMARY KEY, tournament_id INT NULL, home_team_id INT NULL, away_team_id INT NULL,
 match_date DATETIME NULL, venue VARCHAR(150) DEFAULT '', venue_id INT NULL, referee VARCHAR(120) DEFAULT '',
 best_of INT DEFAULT 5, home_sets INT DEFAULT 0, away_sets INT DEFAULT 0, home_points INT DEFAULT 0,
 away_points INT DEFAULT 0, status ENUM('Upcoming','Live','Completed') DEFAULT 'Upcoming',
 winner_team_id INT NULL, notes TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE SET NULL,
 FOREIGN KEY (home_team_id) REFERENCES teams(id) ON DELETE SET NULL,
 FOREIGN KEY (away_team_id) REFERENCES teams(id) ON DELETE SET NULL,
 FOREIGN KEY (winner_team_id) REFERENCES teams(id) ON DELETE SET NULL,
 FOREIGN KEY (venue_id) REFERENCES venues(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS match_sets (
 id INT AUTO_INCREMENT PRIMARY KEY, match_id INT NOT NULL, set_number INT NOT NULL,
 home_score INT DEFAULT 0, away_score INT DEFAULT 0, UNIQUE KEY uq_match_set(match_id,set_number),
 FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS player_match_stats (
 id INT AUTO_INCREMENT PRIMARY KEY, match_id INT NOT NULL, player_id INT NOT NULL,
 kills INT DEFAULT 0, aces INT DEFAULT 0, blocks INT DEFAULT 0, digs INT DEFAULT 0, assists INT DEFAULT 0,
 UNIQUE KEY uq_player_match(match_id,player_id),
 FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE,
 FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notices (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL, body TEXT NOT NULL,
 priority ENUM('Normal','Important','Urgent') DEFAULT 'Normal', published TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS attendance (
 id INT AUTO_INCREMENT PRIMARY KEY, player_id INT NOT NULL, attendance_date DATE NOT NULL,
 attendance_status ENUM('Present','Absent','Late') DEFAULT 'Present', note VARCHAR(255) DEFAULT '',
 UNIQUE KEY uq_player_day(player_id,attendance_date),
 FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL, image_path VARCHAR(255) NOT NULL,
 caption TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, email VARCHAR(150) DEFAULT '',
 subject VARCHAR(180) DEFAULT '', message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
