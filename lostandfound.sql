CREATE TABLE users (
  id int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  email varchar(255) NOT NULL UNIQUE,
  password varchar(255) NOT NULL,
  phone varchar(255) DEFAULT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp()
);

CREATE TABLE lost_items (
  id int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  user_id int(11) NOT NULL,
  title varchar(255) NOT NULL,
  description text NOT NULL,
  image varchar(255) DEFAULT NULL,
  location varchar(255) NOT NULL,
  is_active tinyint(1) DEFAULT 1,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  FULLTEXT KEY title (title,description)
  FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE;
);

CREATE TABLE found_items (
  id int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  user_id int(11) NOT NULL,
  title varchar(255) NOT NULL,
  description text NOT NULL,
  image varchar(255) DEFAULT NULL,
  location varchar(255) NOT NULL,
  is_active tinyint(1) DEFAULT 1,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  FULLTEXT KEY title (title,description),
  FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE  
);

CREATE TABLE matches (
  id int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  lost_user_id int(11) NOT NULL,
  found_user_id int(11) NOT NULL,
  lost_item_id int(11) NOT NULL,
  found_item_id int(11) NOT NULL,
  is_confirmed tinyint(1) DEFAULT 0,
  ignored tinyint(1) DEFAULT 0,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (lost_item_id) REFERENCES lost_items (id) ON DELETE CASCADE,
  FOREIGN KEY (found_item_id) REFERENCES found_items (id) ON DELETE CASCADE,
  FOREIGN KEY (lost_user_id) REFERENCES users (id) ON DELETE CASCADE,
  FOREIGN KEY (found_user_id) REFERENCES users (id) ON DELETE CASCADE
);


DELIMITER $$
--
-- Functions
--
CREATE DEFINER=root@localhost FUNCTION levenshtein_ratio (s1 VARCHAR(255), s2 VARCHAR(255)) RETURNS FLOAT DETERMINISTIC BEGIN
        DECLARE s1_len, s2_len, i, j, c, c_temp, cost INT;
        DECLARE s1_char CHAR;
        -- max strlen=255
        DECLARE cv0, cv1 VARBINARY(256);

        SET s1_len = CHAR_LENGTH(s1), s2_len = CHAR_LENGTH(s2), cv1 = 0x00, j = 1, i = 1, c = 0;

        IF s1 = s2 THEN
            RETURN 1.0;
        ELSEIF s1_len = 0 THEN
            RETURN 0.0;
        ELSEIF s2_len = 0 THEN
            RETURN 0.0;
        ELSE
            WHILE j <= s2_len DO
                SET cv1 = CONCAT(cv1, UNHEX(HEX(j))), j = j + 1;
            END WHILE;
            WHILE i <= s1_len DO
                SET s1_char = SUBSTRING(s1, i, 1), c = i, cv0 = UNHEX(HEX(i)), j = 1;
                WHILE j <= s2_len DO
                    SET c = c + 1;
                    IF s1_char = SUBSTRING(s2, j, 1) THEN
                        SET cost = 0; ELSE SET cost = 1;
                    END IF;
                    SET c_temp = CONV(HEX(SUBSTRING(cv1, j, 1)), 16, 10) + cost;
                    IF c > c_temp THEN SET c = c_temp; END IF;
                    SET c_temp = CONV(HEX(SUBSTRING(cv1, j+1, 1)), 16, 10) + 1;
                    IF c > c_temp THEN
                        SET c = c_temp;
                    END IF;
                    SET cv0 = CONCAT(cv0, UNHEX(HEX(c))), j = j + 1;
                END WHILE;
                SET cv1 = cv0, i = i + 1;
            END WHILE;
        END IF;
        RETURN 1 - c/GREATEST(s1_len, s2_len);
    END$$

DELIMITER ;


--
-- Triggers found_items
--
DELIMITER $$
CREATE TRIGGER after_insert_found_items AFTER INSERT ON found_items FOR EACH ROW BEGIN
    -- Declare variables for matching criteria
    DECLARE matching_lost_item_id INT;
    DECLARE matching_user_id INT;
    DECLARE done INT DEFAULT FALSE;

    -- Create a cursor to handle multiple potential matches
    DECLARE match_cursor CURSOR FOR
        SELECT id, user_id
        FROM lost_items
        WHERE is_active = 1
        AND (levenshtein_ratio(NEW.title, title) > 0.1
            OR levenshtein_ratio(NEW.description, description) > 0.1)
            AND NEW.user_id != user_id
            AND id NOT IN (SELECT lost_item_id FROM matches WHERE is_confirmed = true);

    -- Declare a handler for not found
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    -- Open the cursor and iterate through potential matches
    OPEN match_cursor;
    match_loop: LOOP
        FETCH match_cursor INTO matching_lost_item_id, matching_user_id;

        -- If no more matches, exit the loop
        IF done THEN
            LEAVE match_loop;
        END IF;

        -- Insert into matches for each potential match
        INSERT INTO matches (lost_user_id, found_user_id, lost_item_id, found_item_id)
        VALUES (matching_user_id, NEW.user_id, matching_lost_item_id, NEW.id);
    END LOOP;

    -- Close the cursor
    CLOSE match_cursor;
END
$$
DELIMITER ;

--
-- Triggers lost_items
--
DELIMITER $$
CREATE TRIGGER after_insert_lost_items AFTER INSERT ON lost_items FOR EACH ROW BEGIN
    -- Declare variables for matching criteria
    DECLARE matching_found_item_id INT;
    DECLARE matching_user_id INT;
    DECLARE done INT DEFAULT FALSE;

    -- Create a cursor to handle multiple potential matches
    DECLARE match_cursor CURSOR FOR
        SELECT id, user_id
        FROM found_items
        WHERE is_active = 1
        AND (levenshtein_ratio(NEW.title, title) > 0.1
            OR levenshtein_ratio(NEW.description, description) > 0.1)
            AND NEW.user_id != user_id
            AND id NOT IN (SELECT found_item_id FROM matches WHERE is_confirmed = true);

    -- Declare a handler for not found
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    -- Open the cursor and iterate through potential matches
    OPEN match_cursor;
    match_loop: LOOP
        FETCH match_cursor INTO matching_found_item_id, matching_user_id;

        -- If no more matches, exit the loop
        IF done THEN
            LEAVE match_loop;
        END IF;

            -- Insert into matches for each potential match
            INSERT INTO matches (lost_user_id, found_user_id, lost_item_id, found_item_id)
            VALUES (NEW.user_id, matching_user_id, NEW.id, matching_found_item_id);
    END LOOP;
 
    -- Close the cursor
    CLOSE match_cursor;
END
$$
DELIMITER ;