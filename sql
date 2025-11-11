CREATE TABLE agent (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  adresse TEXT,
  password VARCHAR(255)
);
