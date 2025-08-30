-- `users` テーブルを作成
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO `users` (`name`, `email`) VALUES
('Taro Yamada', 'taro.yamada@example.com'),
('Hanako Tanaka', 'hanako.tanaka@example.com'),
('Jiro Suzuki', 'jiro.suzuki@example.com');