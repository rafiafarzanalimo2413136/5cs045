CREATE TABLE `books` (
  `book_id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `book_name` VARCHAR(100) NOT NULL,
  `genre` VARCHAR(20) NOT NULL,
  `price` FLOAT NOT NULL,
  `date_of_release` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO books (book_name, genre, price, date_of_release) VALUES
('Harry Potter and the Owl', 'Fantasy', 9.99, '2016-05-10'),
('The Hunger Games: Ash', 'Sci-fi', 5.99, '2013-03-26'),
('City of Echoes', 'Mystery', 7.50, '2018-09-15'),
('The Lost Cartographer', 'Adventure', 12.49, '2020-11-03'),
('Autumn at the Station', 'Romance', 6.75, '2014-02-20');
