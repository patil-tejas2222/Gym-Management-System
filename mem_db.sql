-- ============================================================
-- mem_db — Gains Fitness Club Gym Management System
-- Complete Database SQL File
-- ============================================================

CREATE DATABASE IF NOT EXISTS `mem_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mem_db`;

-- ============================================================
-- TABLE: login (Admin credentials)
-- ============================================================
DROP TABLE IF EXISTS `login`;
CREATE TABLE `login` (
  `id`       INT          NOT NULL AUTO_INCREMENT,
  `email`    VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `login` (`email`, `password`) VALUES
('admin@gainsfitness.com', 'admin123');

-- ============================================================
-- TABLE: trainers
-- ============================================================
DROP TABLE IF EXISTS `trainers`;
CREATE TABLE `trainers` (
  `trainer_id`     INT            NOT NULL AUTO_INCREMENT,
  `trainer_name`   VARCHAR(100)   NOT NULL,
  `specialization` VARCHAR(100)   DEFAULT NULL,
  `contact`        VARCHAR(15)    DEFAULT NULL,
  `shift`          VARCHAR(20)    DEFAULT NULL,
  `experience`     INT            DEFAULT NULL,
  `trainer_photo`  VARCHAR(255)   DEFAULT NULL,
  `email`          VARCHAR(100)   DEFAULT NULL,
  `salary`         DECIMAL(10,2)  DEFAULT NULL,
  PRIMARY KEY (`trainer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `trainers` (`trainer_name`,`specialization`,`contact`,`shift`,`experience`,`email`,`salary`) VALUES
('jack',            'General Trainer',    '9876543400', 'Morning', 9,  'jack@gym.com',    25000.00),
('tyson',           'Bodybuilding Coach', '9876543401', 'Evening', 12, 'tyson@gym.com',   30000.00),
('jony',            'Zumba / Dance',      '9876543402', 'Evening', 1,  'jony@gym.com',    18000.00),
('Shakshi Sonwane', 'Yoga Expert',        '9876543403', 'Morning', 11, 'shakshi@gym.com', 28000.00),
('sk',              'General Trainer',    '9876543404', 'Night',   5,  'sk@gym.com',      20000.00);

-- ============================================================
-- TABLE: members
-- ============================================================
DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
  `id`              INT          NOT NULL AUTO_INCREMENT,
  `Name`            VARCHAR(100) NOT NULL,
  `Email`           VARCHAR(100) NOT NULL,
  `Contactno`       VARCHAR(15)  NOT NULL,
  `Address`         TEXT         DEFAULT NULL,
  `DOB`             DATE         DEFAULT NULL,
  `Gender`          VARCHAR(10)  DEFAULT NULL,
  `membership_plan` VARCHAR(50)  DEFAULT NULL,
  `trainer_id`      INT          DEFAULT NULL,
  `image`           VARCHAR(255) DEFAULT NULL,
  `password`        VARCHAR(255) NOT NULL DEFAULT 'member123',
  `status`          VARCHAR(20)  NOT NULL DEFAULT 'Active',
  `join_date`       DATE         DEFAULT NULL,
  `expiry_date`     DATE         DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_member_trainer` (`trainer_id`),
  CONSTRAINT `fk_member_trainer`
    FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `members` (`Name`,`Email`,`Contactno`,`Address`,`DOB`,`Gender`,`membership_plan`,`trainer_id`,`join_date`,`expiry_date`) VALUES
('golu',          'ok1@gmail.com',   '7862929916', 'Surat, Gujarat',     '2000-05-10', 'Male',   'Quarterly',   1, '2025-01-10', '2025-04-10'),
('Vikas Patil',   'ok12@gmail.com',  '7862929917', 'Surat, Gujarat',     '1998-08-15', 'Male',   'Monthly',     1, '2025-02-01', '2026-06-01'),
('rahul',         'ok33@gmail.com',  '7862929916', 'Surat, Gujarat',     '2001-03-20', 'Male',   'Monthly',     2, '2025-02-15', '2026-06-15'),
('shreya Patil',  'ok@gmail.com',    '7862929916', 'Surat, Gujarat',     '1999-11-05', 'Female', 'Monthly',     5, '2025-03-01', '2026-06-01'),
('Rahul Patil',   'rp469@gmail.com', '7862929916', 'Surat, Gujarat',     '2002-07-22', 'Male',   'Quarterly',   2, '2025-03-10', '2026-06-10'),
('Priya Shah',    'priya@gmail.com', '9876543210', 'Navsari, Gujarat',   '2000-01-30', 'Female', 'Half Yearly', 3, '2025-04-01', '2026-10-01'),
('Amit Kumar',    'amit@gmail.com',  '9876543211', 'Bardoli, Gujarat',   '1997-06-18', 'Male',   'Yearly',      4, '2025-04-15', '2026-04-15'),
('Neha Joshi',    'neha@gmail.com',  '9876543212', 'Surat, Gujarat',     '2003-09-25', 'Female', 'Monthly',     1, '2025-05-01', '2026-06-01'),
('Rohit Singh',   'rohit@gmail.com', '9876543213', 'Vapi, Gujarat',      '1996-12-10', 'Male',   'Quarterly',   2, '2025-05-15', '2026-08-15'),
('Kavita Patel',  'kavita@gmail.com','9876543214', 'Ankleshwar, Gujarat','2001-04-08', 'Female', 'Monthly',     3, '2025-06-01', '2026-07-01');

-- ============================================================
-- TABLE: attendance
-- ============================================================
DROP TABLE IF EXISTS `attendance`;
CREATE TABLE `attendance` (
  `id`              INT         NOT NULL AUTO_INCREMENT,
  `member_id`       INT         NOT NULL,
  `attendance_date` DATE        NOT NULL,
  `entry_time`      TIME        DEFAULT NULL,
  `time_slot`       VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_att_member` (`member_id`),
  CONSTRAINT `fk_att_member`
    FOREIGN KEY (`member_id`) REFERENCES `members` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `attendance` (`member_id`,`attendance_date`,`entry_time`,`time_slot`) VALUES
(2, '2026-02-19', '11:18:00', 'Afternoon'),
(2, '2026-02-20', '09:54:00', 'Morning'),
(2, '2026-02-20', '10:38:00', 'Night'),
(1, '2026-02-20', '10:43:00', 'Morning'),
(2, '2026-02-20', '10:45:00', 'Evening'),
(1, '2026-02-20', '10:06:00', 'Evening'),
(2, '2026-02-20', '11:33:00', 'Morning'),
(2, '2026-03-20', '22:09:00', 'Night'),
(3, '2026-03-01', '07:15:00', 'Morning'),
(4, '2026-03-02', '18:30:00', 'Evening'),
(5, '2026-03-03', '06:45:00', 'Morning'),
(6, '2026-03-04', '10:00:00', 'Morning'),
(7, '2026-03-05', '17:00:00', 'Evening'),
(8, '2026-03-06', '07:30:00', 'Morning'),
(9, '2026-03-07', '20:00:00', 'Night'),
(10,'2026-03-08', '09:00:00', 'Morning');

-- ============================================================
-- TABLE: payment_1
-- ============================================================
DROP TABLE IF EXISTS `payment_1`;
CREATE TABLE `payment_1` (
  `payid`          INT           NOT NULL AUTO_INCREMENT,
  `member_name`    VARCHAR(100)  NOT NULL,
  `member_id`      INT           DEFAULT NULL,
  `amount`         DECIMAL(10,2) NOT NULL,
  `payment_date`   DATE          NOT NULL,
  `payment_method` VARCHAR(50)   DEFAULT NULL,
  `status`         VARCHAR(20)   DEFAULT NULL,
  `razorpay_id`    VARCHAR(100)  DEFAULT NULL,
  PRIMARY KEY (`payid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `payment_1` (`member_name`,`amount`,`payment_date`,`payment_method`,`status`) VALUES
('Vikas Patil',  2499.00, '2026-02-18', 'Online/UPI', 'Paid'),
('Vikas Patil',  2499.00, '2026-03-10', 'Online/UPI', 'Paid'),
('golu',         2499.00, '2026-01-15', 'Cash',       'Paid'),
('rahul',        2499.00, '2026-02-15', 'Card',       'Success'),
('shreya Patil', 2499.00, '2026-03-01', 'Online/UPI', 'Paid'),
('Rahul Patil',  2499.00, '2026-03-10', 'Cash',       'Paid'),
('Priya Shah',   4499.00, '2026-04-01', 'Online/UPI', 'Success'),
('Amit Kumar',   7999.00, '2026-04-15', 'Card',       'Paid'),
('Neha Joshi',   2499.00, '2026-05-01', 'Cash',       'Pending'),
('Rohit Singh',  2499.00, '2026-05-15', 'Online/UPI', 'Paid'),
('Kavita Patel', 2499.00, '2026-06-01', 'Card',       'Success');

-- ============================================================
-- TABLE: workout
-- ============================================================
DROP TABLE IF EXISTS `workout`;
CREATE TABLE `workout` (
  `workOutId`      INT          NOT NULL AUTO_INCREMENT,
  `day`            VARCHAR(20)  NOT NULL,
  `WorkoutName`    VARCHAR(100) NOT NULL,
  `Exeicises`      TEXT         DEFAULT NULL,
  `workoutlistimg` VARCHAR(255) DEFAULT NULL,
  `status`         VARCHAR(20)  DEFAULT NULL,
  PRIMARY KEY (`workOutId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `workout` (`day`,`WorkoutName`,`Exeicises`,`status`) VALUES
('Monday',    'Chest & Triceps', 'Bench Press, Incline Press, Cable Flyes, Tricep Dips, Overhead Extension', 'Active'),
('Tuesday',   'Back & Biceps',   'Deadlift, Pull-ups, Seated Row, Barbell Curl, Hammer Curl',                'Active'),
('Wednesday', 'Legs & Glutes',   'Squats, Leg Press, Lunges, Leg Curl, Calf Raises',                        'Active'),
('Thursday',  'Shoulders',       'Military Press, Lateral Raises, Front Raises, Shrugs, Arnold Press',       'Active'),
('Friday',    'Core & Cardio',   'Plank, Crunches, Russian Twist, Mountain Climbers, Treadmill 20 min',      'Active'),
('Saturday',  'Full Body',       'Burpees, Kettlebell Swings, Box Jumps, TRX Rows, Battle Ropes',            'Active'),
('Sunday',    'Rest & Stretch',  'Yoga Stretches, Foam Rolling, Light Walking',                               'Active');

-- ============================================================
-- TABLE: blog
-- ============================================================
DROP TABLE IF EXISTS `blog`;
CREATE TABLE `blog` (
  `blog_id`    INT          NOT NULL AUTO_INCREMENT,
  `blog_img`   VARCHAR(255) DEFAULT NULL,
  `blog_title` VARCHAR(200) NOT NULL,
  `blog_by`    VARCHAR(100) DEFAULT NULL,
  `blog_date`  DATE         DEFAULT NULL,
  `status`     VARCHAR(20)  DEFAULT NULL,
  PRIMARY KEY (`blog_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `blog` (`blog_title`,`blog_by`,`blog_date`,`status`) VALUES
('Top 10 Chest Exercises for Mass',         'jack',            '2026-01-15', 'Active'),
('Importance of Protein in Muscle Building','Shakshi Sonwane', '2026-02-01', 'Active'),
('How to Lose Weight Fast — 5 Tips',        'tyson',           '2026-02-20', 'Active'),
('Benefits of Morning Workout',             'jack',            '2026-03-05', 'Active'),
('Yoga for Stress Relief',                  'Shakshi Sonwane', '2026-03-20', 'Active'),
('Beginner Guide to the Gym',               'jony',            '2026-04-01', 'Active');

-- ============================================================
-- TABLE: feedback
-- ============================================================
DROP TABLE IF EXISTS `feedback`;
CREATE TABLE `feedback` (
  `feed_id`      INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL,
  `email`        VARCHAR(100) DEFAULT NULL,
  `contact`      VARCHAR(15)  DEFAULT NULL,
  `msg`          TEXT         DEFAULT NULL,
  `rating`       INT          DEFAULT NULL,
  `feeddatetime` DATETIME     DEFAULT NULL,
  PRIMARY KEY (`feed_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `feedback` (`name`,`email`,`contact`,`msg`,`rating`,`feeddatetime`) VALUES
('Vikas Patil', 'ok12@gmail.com', '7862929917', 'Great gym! Excellent trainers and clean facilities.',   5, '2026-03-01 10:30:00'),
('golu',        'ok1@gmail.com',  '7862929916', 'Good equipment. Could improve the locker rooms.',       4, '2026-03-05 11:00:00'),
('Priya Shah',  'priya@gmail.com','9876543210', 'Love the yoga classes! Shakshi is an amazing trainer.', 5, '2026-03-10 09:15:00'),
('Rohit Singh', 'rohit@gmail.com','9876543213', 'Timing could be more flexible for night shift workers.',3, '2026-03-15 20:00:00'),
('Neha Joshi',  'neha@gmail.com', '9876543212', 'The QR check-in system is very convenient.',            5, '2026-04-01 08:45:00');

-- ============================================================
-- TABLE: trainer_salary
-- ============================================================
DROP TABLE IF EXISTS `trainer_salary`;
CREATE TABLE `trainer_salary` (
  `id`           INT           NOT NULL AUTO_INCREMENT,
  `trainer_id`   INT           NOT NULL,
  `amount_paid`  DECIMAL(10,2) NOT NULL,
  `payment_date` DATE          NOT NULL,
  `remarks`      TEXT          DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_salary_trainer` (`trainer_id`),
  CONSTRAINT `fk_salary_trainer`
    FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `trainer_salary` (`trainer_id`,`amount_paid`,`payment_date`,`remarks`) VALUES
(1, 25000.00, '2026-01-31', 'January 2026 salary'),
(2, 30000.00, '2026-01-31', 'January 2026 salary'),
(3, 18000.00, '2026-01-31', 'January 2026 salary'),
(4, 28000.00, '2026-01-31', 'January 2026 salary'),
(5, 20000.00, '2026-01-31', 'January 2026 salary'),
(1, 25000.00, '2026-02-28', 'February 2026 salary'),
(2, 30000.00, '2026-02-28', 'February 2026 salary'),
(3, 18000.00, '2026-02-28', 'February 2026 salary'),
(4, 28000.00, '2026-02-28', 'February 2026 salary'),
(5, 20000.00, '2026-02-28', 'February 2026 salary');

-- ============================================================
-- TABLE: gym_holidays
-- ============================================================
DROP TABLE IF EXISTS `gym_holidays`;
CREATE TABLE `gym_holidays` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `holiday_date` DATE         NOT NULL,
  `reason`       VARCHAR(255) DEFAULT NULL,
  `is_holiday`   TINYINT(1)   DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `gym_holidays` (`holiday_date`,`reason`,`is_holiday`) VALUES
('2026-01-26', 'Republic Day',     1),
('2026-03-25', 'Holi',             1),
('2026-04-14', 'Ambedkar Jayanti', 1),
('2026-08-15', 'Independence Day', 1),
('2026-10-02', 'Gandhi Jayanti',   1),
('2026-11-04', 'Diwali',           1),
('2026-11-05', 'Diwali Holiday',   1),
('2026-12-25', 'Christmas',        1);

-- ============================================================
-- TABLE: registration
-- ============================================================
DROP TABLE IF EXISTS `registration`;
CREATE TABLE `registration` (
  `reg_id`    INT  NOT NULL AUTO_INCREMENT,
  `workOutId` INT  NOT NULL,
  `member_id` INT  NOT NULL,
  `reg_date`  DATE DEFAULT NULL,
  PRIMARY KEY (`reg_id`),
  KEY `fk_reg_workout` (`workOutId`),
  KEY `fk_reg_member`  (`member_id`),
  CONSTRAINT `fk_reg_workout`
    FOREIGN KEY (`workOutId`) REFERENCES `workout` (`workOutId`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reg_member`
    FOREIGN KEY (`member_id`) REFERENCES `members` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `registration` (`workOutId`,`member_id`,`reg_date`) VALUES
(1, 1, '2026-01-10'),
(2, 1, '2026-01-10'),
(1, 2, '2026-02-01'),
(3, 2, '2026-02-01'),
(4, 3, '2026-02-15'),
(5, 4, '2026-03-01'),
(6, 5, '2026-03-10'),
(7, 6, '2026-04-01'),
(1, 7, '2026-04-15'),
(2, 8, '2026-05-01');

-- ============================================================
-- TABLE: member_login (Members panel login)
-- ============================================================
DROP TABLE IF EXISTS `member_login`;
CREATE TABLE `member_login` (
  `id`        INT          NOT NULL AUTO_INCREMENT,
  `member_id` INT          NOT NULL,
  `email`     VARCHAR(100) NOT NULL UNIQUE,
  `password`  VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_mlogin_member` (`member_id`),
  CONSTRAINT `fk_mlogin_member`
    FOREIGN KEY (`member_id`) REFERENCES `members` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `member_login` (`member_id`,`email`,`password`) VALUES
(1,  'ok1@gmail.com',   'member123'),
(2,  'ok12@gmail.com',  'member123'),
(3,  'ok33@gmail.com',  'member123'),
(4,  'ok@gmail.com',    'member123'),
(5,  'rp469@gmail.com', 'member123'),
(6,  'priya@gmail.com', 'member123'),
(7,  'amit@gmail.com',  'member123'),
(8,  'neha@gmail.com',  'member123'),
(9,  'rohit@gmail.com', 'member123'),
(10, 'kavita@gmail.com','member123');

-- ============================================================
-- TABLE: trainer_login
-- ============================================================
DROP TABLE IF EXISTS `trainer_login`;
CREATE TABLE `trainer_login` (
  `id`         INT          NOT NULL AUTO_INCREMENT,
  `trainer_id` INT          NOT NULL,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_tlogin_trainer` (`trainer_id`),
  CONSTRAINT `fk_tlogin_trainer`
    FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `trainer_login` (`trainer_id`,`email`,`password`) VALUES
(1, 'jack@gym.com',    'trainer123'),
(2, 'tyson@gym.com',   'trainer123'),
(3, 'jony@gym.com',    'trainer123'),
(4, 'shakshi@gym.com', 'trainer123'),
(5, 'sk@gym.com',      'trainer123');

-- ============================================================
SELECT 'mem_db created successfully! All tables and data imported.' AS Status;
