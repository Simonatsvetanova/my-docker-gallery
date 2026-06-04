CREATE TABLE IF NOT EXISTS `images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `images` (`title`, `url`) VALUES
('Първа Docker Снимка', 'https://images.unsplash.com/photo-1607799279861-4dd421887fb3'),
('Природа в контейнер', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e'),
('Кодът работи', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97');