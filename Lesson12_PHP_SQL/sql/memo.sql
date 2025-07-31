SET NAMES utf8mb4; -- この行をファイルの先頭に追加
SET CHARACTER SET utf8mb4; -- この行もファイルの先頭に追加 (念のため)

DROP TABLE IF EXISTS `memo_db`.`memo`;
CREATE TABLE `memo_db`.`memo` (
    `id` INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    `body` VARCHAR(100) NOT NULL,
    `date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `invalid` INT NOT NULL DEFAULT 0
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- ここも utf8mb4 に変更

INSERT INTO `memo_db`.`memo` (`body`) VALUES ('最初のテストメモ');
INSERT INTO `memo_db`.`memo` (`body`) VALUES ('二番目のテストメモ');