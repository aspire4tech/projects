CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  date DATE NOT NULL UNIQUE,
  morning ENUM('booked', 'available') DEFAULT 'available',
  evening ENUM('booked', 'available') DEFAULT 'available'
);
