
-- Users table
CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  fname VARCHAR(255) NOT NULL,
  lname VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  is_admin BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample users (from screenshot)
INSERT INTO users (fname, lname, email, phone, password, is_admin, created_at) VALUES
('paul', '', 'paul@gmail.com', NULL, '2468', FALSE, '2025-07-01 06:57:34'),
('prebudh', 'g anil', 'prebudh@gmail.com', '9497880339', '$2y$10$pyYrMZv8hAQ7OXtGdYzUE..f3bzlsesj5sfSKrEZ.Wp...', FALSE, '2025-07-29 10:53:33'),
('sanjo', 'james', 'ssanjojames@gmail.com', '7306927085', '$2y$10$l1sIBUziRQNTgXh2PLq4LeYiSMcJJ517bdBC98rwel...', FALSE, '2025-07-31 04:23:15'),
('sanjo', 'james', 'ssfgofrdrb@gmail.com', '45893', '$2y$10$wD8rmIPVbiQ3.YFeZCSdkudY14dRJw31opJBABZ7c0N...', FALSE, '2025-07-31 04:27:28');

-- Address table
CREATE TABLE address (
  address_id INT AUTO_INCREMENT PRIMARY KEY,
  street VARCHAR(255),
  city VARCHAR(100),
  state VARCHAR(100),
  postal_code VARCHAR(20),
  country VARCHAR(100)
);

-- Pets table with essential information
CREATE TABLE pets (
  pet_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  type ENUM('cat', 'dog', 'bird', 'fish') NOT NULL,
  breed VARCHAR(100),
  age VARCHAR(20),
  gender ENUM('male', 'female', 'unknown') DEFAULT 'unknown',
  description TEXT,
  status ENUM('Available', 'Pending', 'Adopted') DEFAULT 'Available',
  vaccinated BOOLEAN DEFAULT FALSE,
  address_id INT,
  owner_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (address_id) REFERENCES address(address_id),
  FOREIGN KEY (owner_id) REFERENCES users(user_id)
);

-- Pet Images table
CREATE TABLE pet_images (
  image_id INT AUTO_INCREMENT PRIMARY KEY,
  pet_id INT,
  image_path VARCHAR(255) NOT NULL,
  is_primary BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE CASCADE
);

-- Adoption Requests table
CREATE TABLE adoption_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  pet_id INT,
  user_id INT,
  status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
  request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  decision_date TIMESTAMP NULL DEFAULT NULL,
  notes TEXT,
  FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Favorites table
CREATE TABLE favorites (
  favorite_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  pet_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE CASCADE
);

-- Insert sample addresses
INSERT INTO address (address_id, street, city, state, postal_code, country) VALUES
(1, '123 Pet Street', 'Pet City', 'Pet State', '12345', 'United States'),
(2, '456 Animal Avenue', 'Animal Town', 'Animal State', '67890', 'United States'),
(3, '789 Rescue Road', 'Rescue City', 'Rescue State', '11223', 'United States');

-- Insert sample pets
INSERT INTO pets (
    name, type, breed, age, gender, description, vaccinated, status, address_id
) VALUES 
-- Cats
(
    'Whiskers', 'cat', 'Persian', '2 years', 'male',
    'Whiskers is a gentle and loving Persian cat who enjoys lounging in sunny spots.',
    true, 'Available', 1
),
(
    'Mittens', 'cat', 'Domestic Shorthair', '1 year', 'female',
    'Mittens is a playful cat who loves chasing toys and cuddling.',
    true, 'Available', 2
),
(
    'Shadow', 'cat', 'Maine Coon', '3 years', 'male',
    'Shadow is a majestic Maine Coon with a friendly personality.',
    true, 'Available', 3
),
(
    'Bella', 'cat', 'Siamese', '1.5 years', 'female',
    'Bella is a talkative Siamese cat who loves attention.',
    true, 'Available', 1
);

-- Insert sample pet images
INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES
(1, 'images/whiskers.jpg', true),
(2, 'images/mittens.jpg', true),
(3, 'images/shadow.jpg', true),
(4, 'images/bella.jpg', true);

-- Insert sample dogs
INSERT INTO pets (
    name, type, breed, age, gender, description, vaccinated, status, address_id
) VALUES
(
    'Buddy', 'dog', 'Golden Retriever', '2 years', 'male',
    'Buddy is a friendly and energetic Golden Retriever who loves to play fetch.',
    true, 'Available', 1
),
(
    'Rocky', 'dog', 'German Shepherd', '3 years', 'male',
    'Rocky is a smart and loyal German Shepherd, great with families.',
    true, 'Available', 2
);

-- Insert dog images
INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES
(5, 'images/buddy.jpg', true),
(6, 'images/rocky.jpg', true);

-- Insert sample birds
INSERT INTO pets (
    name, type, breed, age, gender, description, vaccinated, status, address_id
) VALUES
(
    'Rio', 'bird', 'Macaw', '5 years', 'male',
    'Rio is a beautiful and intelligent Macaw with vibrant feathers.',
    true, 'Available', 1
),
(
    'Sunny', 'bird', 'Lovebird', '1 year', 'female',
    'Sunny is a cheerful lovebird who enjoys singing.',
    true, 'Available', 2
);

-- Insert bird images
INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES
(7, 'images/macaw.jpg', true),
(8, 'images/lovebird.jpg', true);

-- Insert sample fish
INSERT INTO pets (
    name, type, breed, age, gender, description, vaccinated, status, address_id
) VALUES
(
    'Nemo', 'fish', 'Betta', '1 year', 'male',
    'Nemo is a beautiful Betta fish with flowing fins.',
    false, 'Available', 1
),
(
    'Goldie', 'fish', 'Goldfish', '2 years', 'unknown',
    'Goldie is a friendly goldfish who loves to swim.',
    false, 'Available', 2
);

-- Insert fish images
INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES
(9, 'images/betta.jpg', true),
(10, 'images/goldfish.jpg', true);
