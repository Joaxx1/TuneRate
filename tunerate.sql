-- TuneRate Database

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `artist` varchar(150) NOT NULL,
  `release_date` date DEFAULT NULL,
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `added_by` (`added_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `score` int(1) NOT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_song` (`user_id`,`song_id`),
  KEY `song_id` (`song_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- starter data
--

INSERT INTO `songs` (`title`, `artist`, `release_date`, `added_by`) VALUES
('Blinding Lights', 'The Weeknd', '2019-11-29', NULL),
('Bohemian Rhapsody', 'Queen', '1975-10-31', NULL),
('Good 4 U', 'Olivia Rodrigo', '2021-05-14', NULL),
('Uptown Funk', 'Mark Ronson ft. Bruno Mars', '2014-11-10', NULL),
('Redbone', 'Childish Gambino', '2016-11-30', NULL),
('Rolling in the Deep', 'Adele', '2010-11-29', NULL),
('Somebody That I Used to Know', 'Gotye ft. Kimbra', '2011-07-05', NULL),
('Party Rock Anthem', 'LMFAO', '2011-01-14', NULL),
('We Found Love', 'Rihanna ft. Calvin Harris', '2011-09-22', NULL),
('Call Me Maybe', 'Carly Rae Jepsen', '2011-09-20', NULL),
('Gangnam Style', 'Psy', '2012-07-15', NULL),
('Somebody That I Used to Know (Radio Edit)', 'Gotye', '2012-01-01', NULL),
('Thrift Shop', 'Macklemore & Ryan Lewis ft. Wanz', '2012-08-29', NULL),
('Get Lucky', 'Daft Punk ft. Pharrell Williams', '2013-04-19', NULL),
('Royals', 'Lorde', '2013-06-03', NULL),
('Blurred Lines', 'Robin Thicke ft. T.I. & Pharrell', '2013-03-26', NULL),
('Wrecking Ball', 'Miley Cyrus', '2013-08-25', NULL),
('Happy', 'Pharrell Williams', '2013-11-21', NULL),
('Shake It Off', 'Taylor Swift', '2014-08-18', NULL),
('Uptown Funk', 'Mark Ronson ft. Bruno Mars', '2014-11-10', NULL),
('All About That Bass', 'Meghan Trainor', '2014-06-30', NULL),
('Thinking Out Loud', 'Ed Sheeran', '2014-09-24', NULL),
('Hello', 'Adele', '2015-10-23', NULL),
('Can''t Feel My Face', 'The Weeknd', '2015-06-08', NULL),
('Sorry', 'Justin Bieber', '2015-10-23', NULL),
('Stressed Out', 'Twenty One Pilots', '2015-04-14', NULL),
('Formation', 'Beyoncé', '2016-02-06', NULL),
('One Dance', 'Drake ft. Wizkid & Kyla', '2016-04-05', NULL),
('Closer', 'The Chainsmokers ft. Halsey', '2016-07-29', NULL),
('Panda', 'Desiigner', '2015-11-06', NULL),
('Shape of You', 'Ed Sheeran', '2017-01-06', NULL),
('Despacito', 'Luis Fonsi ft. Daddy Yankee', '2017-01-12', NULL),
('Humble', 'Kendrick Lamar', '2017-03-30', NULL),
('Bad and Boujee', 'Migos ft. Lil Uzi Vert', '2017-01-13', NULL),
('God''s Plan', 'Drake', '2018-01-19', NULL),
('Dreams', 'Fleetwood Mac', '1977-01-31', NULL);


--
-- Constraints for dumped tables
--

ALTER TABLE `songs`
  ADD CONSTRAINT `songs_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE;

COMMIT;
