-- Create a new admin user (password will be "admin123")
INSERT INTO users (fname, lname, email, password, is_admin) 
VALUES ('Admin', 'User', 'admin@petconnect.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', TRUE);

-- OR to update an existing user to be an admin (replace user_id with the actual ID)
-- UPDATE users SET is_admin = TRUE WHERE user_id = 1;
