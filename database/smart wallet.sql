CREATE DATABASE `smart_wallet`;
USE `smart_wallet`;

CREATE TABLE IF NOT EXISTS `users`(
    `user_id` INT AUTO_INCREMENT,
    `fname` VARCHAR(20) NOT NULL,
    `lname` VARCHAR(20) NOT NULL,
    `email` VARCHAR(255) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`user_id`)
);

CREATE TABLE IF NOT EXISTS `categories`
(
    `category_id` INT AUTO_INCREMENT,
    `category_name` VARCHAR(255) UNIQUE NOT NULL,
    PRIMARY KEY (`category_id`)
);

CREATE TABLE IF NOT EXISTS `incomes`
(
    `income_id` INT AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `description` TEXT NOT NULL,
    `created_at` DATE NOT NULL,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`income_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`)
);

CREATE TABLE IF NOT EXISTS `expenses`
(
    `expense_id` INT AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `category_id` INT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `description` TEXT NOT NULL,
    `created_at` DATE NOT NULL,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`expense_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`),
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`category_id`);
);


INSERT INTO users (fname, lname, email, password) VALUES
('Mohammed', 'Debbarh', 'm.debbarh@gmail.com', 'hashed_pwd_1'),
('Ahmed', 'Bennani', 'ahmed.b@gmail.com', 'hashed_pwd_2'),
('Sara', 'El Amrani', 'sara.e@gmail.com', 'hashed_pwd_3'),
('Youssef', 'Khalid', 'youssef.k@gmail.com', 'hashed_pwd_4'),
('Amina', 'Fassi', 'amina.f@gmail.com', 'hashed_pwd_5'),
('Omar', 'Tazi', 'omar.t@gmail.com', 'hashed_pwd_6'),
('Khadija', 'Zahra', 'khadija.z@gmail.com', 'hashed_pwd_7'),
('Hassan', 'Raji', 'hassan.r@gmail.com', 'hashed_pwd_8'),
('Imane', 'Saidi', 'imane.s@gmail.com', 'hashed_pwd_9'),
('Nabil', 'Karim', 'nabil.k@gmail.com', 'hashed_pwd_10'),
('Samir', 'Othmani', 'samir.o@gmail.com', 'hashed_pwd_11'),
('Lina', 'Bouchra', 'lina.b@gmail.com', 'hashed_pwd_12'),
('Anas', 'Hilali', 'anas.h@gmail.com', 'hashed_pwd_13'),
('Salma', 'Mernissi', 'salma.m@gmail.com', 'hashed_pwd_14'),
('Rachid', 'Belkacem', 'rachid.b@gmail.com', 'hashed_pwd_15'),
('Nada', 'Yacoubi', 'nada.y@gmail.com', 'hashed_pwd_16'),
('Adil', 'Cherkaoui', 'adil.c@gmail.com', 'hashed_pwd_17'),
('Soukaina', 'Idrissi', 'soukaina.i@gmail.com', 'hashed_pwd_18'),
('Mehdi', 'Ziani', 'mehdi.z@gmail.com', 'hashed_pwd_19'),
('Fatima', 'Lahlou', 'fatima.l@gmail.com', 'hashed_pwd_20');

INSERT INTO categories (category_name) VALUES
('Food'),
('Transport'),
('Rent'),
('Utilities'),
('Internet'),
('Mobile'),
('Entertainment'),
('Shopping'),
('Health'),
('Education'),
('Subscriptions'),
('Travel'),
('Gifts'),
('Insurance'),
('Savings'),
('Gym'),
('Books'),
('Electronics'),
('Maintenance'),
('Other');


INSERT INTO incomes (user_id, amount, description, created_at) VALUES
(1, 4500.00, 'Monthly salary', '2025-01-01'),
(2, 5200.00, 'Salary', '2025-01-01'),
(3, 3000.00, 'Freelance project', '2025-01-03'),
(4, 4800.00, 'Salary', '2025-01-01'),
(5, 1500.00, 'Side hustle', '2025-01-05'),
(6, 6000.00, 'Salary', '2025-01-01'),
(7, 2000.00, 'Online work', '2025-01-04'),
(8, 5500.00, 'Salary', '2025-01-01'),
(9, 3200.00, 'Freelance design', '2025-01-06'),
(10, 4700.00, 'Salary', '2025-01-01'),
(11, 2500.00, 'Consulting', '2025-01-07'),
(12, 4000.00, 'Salary', '2025-01-01'),
(13, 1800.00, 'Tutoring', '2025-01-08'),
(14, 5300.00, 'Salary', '2025-01-01'),
(15, 2100.00, 'E-commerce profit', '2025-01-09'),
(16, 4600.00, 'Salary', '2025-01-01'),
(17, 3500.00, 'Freelance dev', '2025-01-10'),
(18, 4900.00, 'Salary', '2025-01-01'),
(19, 2800.00, 'Contract job', '2025-01-11'),
(20, 5100.00, 'Salary', '2025-01-01');


INSERT INTO expenses (user_id, category_id, amount, description, created_at) VALUES
(1, 1, 120.50, 'Groceries', '2025-01-02'),
(2, 2, 60.00, 'Taxi', '2025-01-03'),
(3, 3, 1500.00, 'Monthly rent', '2025-01-01'),
(4, 4, 300.00, 'Electricity bill', '2025-01-05'),
(5, 5, 250.00, 'Internet subscription', '2025-01-06'),
(6, 6, 100.00, 'Mobile bill', '2025-01-07'),
(7, 7, 180.00, 'Cinema', '2025-01-08'),
(8, 8, 900.00, 'Clothes shopping', '2025-01-09'),
(9, 9, 200.00, 'Doctor visit', '2025-01-10'),
(10, 10, 400.00, 'Online course', '2025-01-11'),
(11, 11, 120.00, 'Netflix', '2025-01-12'),
(12, 12, 800.00, 'Weekend trip', '2025-01-13'),
(13, 13, 300.00, 'Birthday gift', '2025-01-14'),
(14, 14, 600.00, 'Insurance payment', '2025-01-15'),
(15, 15, 1000.00, 'Savings deposit', '2025-01-16'),
(16, 16, 200.00, 'Gym membership', '2025-01-17'),
(17, 17, 150.00, 'Books', '2025-01-18'),
(18, 18, 2200.00, 'Laptop purchase', '2025-01-19'),
(19, 19, 350.00, 'Car maintenance', '2025-01-20'),
(20, 20, 90.00, 'Misc expense', '2025-01-21');
