CREATE DATABASE smart_wallet;

\c smart_wallet;


CREATE TABLE IF NOT EXISTS users (
    user_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    first_name VARCHAR(20) NOT NULL,
    last_name VARCHAR(20) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_users_name
ON users (last_name, first_name);

CREATE TABLE IF NOT EXISTS categories(
    category_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	category_name VARCHAR(255) UNIQUE NOT NULL
);


CREATE TABLE IF NOT EXISTS incomes (
    income_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	 user_id INT NOT NULL,
	amount DECIMAL(10,2) NOT NULL,
	 description TEXT NOT NULL,
	 created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
	 updated_at TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
	 FOREIGN KEY (user_id)
	 REFERENCES users(user_id)
	 ON DELETE CASCADE
   ); 


CREATE TABLE IF NOT EXISTS expenses(
    expense_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	 user_id INT NOT NULL,
	 category_id INT,
	amount DECIMAL(10,2) NOT NULL,
	 description TEXT NOT NULL,
	 created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
	 updated_at TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
	 FOREIGN KEY (user_id)
	 REFERENCES users(user_id)
	 ON DELETE CASCADE,
	 FOREIGN KEY (category_id)
	 REFERENCES categories(category_id)
	 ON DELETE SET NULL
   ); 



   -- ===================================
-- Insert 20 users
-- ===================================
INSERT INTO users (first_name, last_name, email, password)
VALUES
('Alice','Smith','alice.smith@example.com','password1'),
('Bob','Johnson','bob.johnson@example.com','password2'),
('Carol','Williams','carol.williams@example.com','password3'),
('David','Brown','david.brown@example.com','password4'),
('Eve','Jones','eve.jones@example.com','password5'),
('Frank','Garcia','frank.garcia@example.com','password6'),
('Grace','Miller','grace.miller@example.com','password7'),
('Hank','Davis','hank.davis@example.com','password8'),
('Ivy','Martinez','ivy.martinez@example.com','password9'),
('Jack','Hernandez','jack.hernandez@example.com','password10'),
('Kate','Lopez','kate.lopez@example.com','password11'),
('Leo','Gonzalez','leo.gonzalez@example.com','password12'),
('Mia','Wilson','mia.wilson@example.com','password13'),
('Nina','Anderson','nina.anderson@example.com','password14'),
('Owen','Thomas','owen.thomas@example.com','password15'),
('Pam','Taylor','pam.taylor@example.com','password16'),
('Quinn','Moore','quinn.moore@example.com','password17'),
('Rick','Jackson','rick.jackson@example.com','password18'),
('Sara','White','sara.white@example.com','password19'),
('Tom','Harris','tom.harris@example.com','password20');

-- ===================================
-- Insert 10 categories
-- ===================================
INSERT INTO categories (category_name)
VALUES
('Food'),
('Transport'),
('Entertainment'),
('Health'),
('Shopping'),
('Education'),
('Bills'),
('Travel'),
('Gifts'),
('Misc');

-- ===================================
-- Insert 20 incomes
-- ===================================
INSERT INTO incomes (user_id, amount, description)
VALUES
(1, 1200.50, 'Salary January'),
(2, 1500.00, 'Freelance Project'),
(3, 2000.00, 'Salary January'),
(4, 1800.25, 'Consulting Fee'),
(5, 2200.00, 'Salary January'),
(6, 1000.00, 'Part-time Job'),
(7, 1300.75, 'Salary January'),
(8, 1700.00, 'Bonus Payment'),
(9, 1400.00, 'Salary January'),
(10, 1600.00, 'Freelance Project'),
(11, 2100.00, 'Salary January'),
(12, 1950.00, 'Salary January'),
(13, 1750.00, 'Consulting Fee'),
(14, 1650.00, 'Salary January'),
(15, 1550.00, 'Part-time Job'),
(16, 1450.00, 'Salary January'),
(17, 1850.00, 'Salary January'),
(18, 2000.00, 'Bonus Payment'),
(19, 1700.00, 'Salary January'),
(20, 1800.00, 'Freelance Project');

-- ===================================
-- Insert 20 expenses
-- ===================================
INSERT INTO expenses (user_id, category_id, amount, description)
VALUES
(1, 1, 150.25, 'Groceries'),
(2, 2, 60.00, 'Bus pass'),
(3, 3, 120.00, 'Movies & Snacks'),
(4, 4, 75.50, 'Doctor visit'),
(5, 5, 200.00, 'Clothes shopping'),
(6, 6, 500.00, 'Online course'),
(7, 7, 300.00, 'Electricity bill'),
(8, 8, 450.00, 'Weekend trip'),
(9, 9, 80.00, 'Birthday gift'),
(10, 10, 50.00, 'Random purchase'),
(11, 1, 130.00, 'Supermarket'),
(12, 2, 70.00, 'Taxi rides'),
(13, 3, 60.00, 'Concert tickets'),
(14, 4, 90.00, 'Pharmacy'),
(15, 5, 150.00, 'Shopping mall'),
(16, 6, 400.00, 'Online class'),
(17, 7, 250.00, 'Water bill'),
(18, 8, 600.00, 'Vacation'),
(19, 9, 120.00, 'Gift for friend'),
(20, 10, 40.00, 'Misc items');
