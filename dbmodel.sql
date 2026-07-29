
-- ------
-- BGA framework: Gregory Isabelli & Emmanuel Colin & BoardGameArena
-- Precognition implementation : © Connor Rask <connor@srask.ca>
-- 
-- This code has been produced on the BGA studio platform for use on http://boardgamearena.com.
-- See http://en.boardgamearena.com/#!doc/Studio for more information.
-- -----

-- This is the file where you are describing the database schema of your game
-- Basically, you just have to export from PhpMyAdmin your table structure and copy/paste
-- this export here.
-- Note that the database itself and the standard tables ("global", "stats", "gamelog" and "player") are
-- already created and must not be created here

-- Note: The database schema is created from this file when the game starts. If you modify this file,
--       you have to restart a game to see your changes in database.

-- Example 1: create a standard "card" table to be used with the "Deck" tools (see example game "hearts"):

CREATE TABLE IF NOT EXISTS `card` (
    `card_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `card_type` VARCHAR(16) NOT NULL, -- Ymune / Battery / Human / Food
    `card_type_arg` INT NOT NULL, -- Index in cardList
    `card_location` VARCHAR(16) NOT NULL,
    `card_location_arg` INT NOT NULL,
    PRIMARY KEY (`card_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1;


-- Example 2: add a custom field to the standard "player" table
ALTER TABLE `player` ADD `food` INT UNSIGNED NOT NULL DEFAULT 8;
ALTER TABLE `player` ADD `humans` INT UNSIGNED NOT NULL DEFAULT 4;
ALTER TABLE `player` ADD `contaminated` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `player` ADD `bane` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `player` ADD `doctors` INT UNSIGNED NOT NULL DEFAULT 1;
ALTER TABLE `player` ADD `protectors` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `player` ADD `batteries` JSON;
