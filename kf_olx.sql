
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(100)
);

CREATE TABLE ads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(15,2) NOT NULL,
    location VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE ad_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (ad_id) REFERENCES ads(id)
);

INSERT INTO users (id, name, email, password)
VALUES
  (1, 'Alice Pratama', 'alice@example.com', '$2y$10$03GY1nFIPqeEnLQJPTiXiehxFWQi5jTGH89UT18GB691hVN2ppe8C'),
  (2, 'Budi Santoso', 'budi@example.com', '$2y$10$03GY1nFIPqeEnLQJPTiXiehxFWQi5jTGH89UT18GB691hVN2ppe8C'),
  (3, 'Citra Dewi', 'citra@example.com', '$2y$10$03GY1nFIPqeEnLQJPTiXiehxFWQi5jTGH89UT18GB691hVN2ppe8C'),
  (4, 'Dimas Setiawan', 'dimas@example.com', '$2y$10$03GY1nFIPqeEnLQJPTiXiehxFWQi5jTGH89UT18GB691hVN2ppe8C'),
  (5, 'Eka Lestari', 'eka@example.com', '$2y$10$03GY1nFIPqeEnLQJPTiXiehxFWQi5jTGH89UT18GB691hVN2ppe8C');

INSERT INTO categories (id, name, icon)
VALUES
  (1, 'Electronics', 'icon-electronics.png'),
  (2, 'Vehicles', 'icon-vehicles.png'),
  (3, 'Property', 'icon-property.png'),
  (4, 'Fashion', 'icon-fashion.png'),
  (5, 'Hobbies', 'icon-hobbies.png'),
  (6, 'Jobs', 'icon-jobs.png'),
  (7, 'Services', 'icon-services.png');

INSERT INTO ads (id, user_id, category_id, title, description, price, location)
VALUES
  (1, 1, 1, 'iPhone 12 128GB', 'Fullset, kondisi mulus 98%.', 8500000.00, 'Jakarta'),
  (2, 2, 2, 'Honda Beat 2019', 'Motor terawat, pajak panjang.', 11500000.00, 'Bandung'),
  (3, 3, 3, 'Kontrakan 2 Kamar', 'Lokasi strategis dekat kampus.', 25000000.00, 'Yogyakarta'),
  (4, 4, 4, 'Jaket Denim Pria', 'Ukuran L, jarang dipakai.', 250000.00, 'Surabaya'),
  (5, 5, 5, 'Gitar Akustik', 'Suara mantap, cocok pemula.', 700000.00, 'Semarang');

INSERT INTO ad_images (id, ad_id, image_path)
VALUES
  (1, 1, 'uploads/ads/1/img1.jpg'),
  (2, 2, 'uploads/ads/2/img1.jpg'),
  (3, 3, 'uploads/ads/3/img1.jpg'),
  (4, 4, 'uploads/ads/4/img1.jpg'),
  (5, 5, 'uploads/ads/5/img1.jpg');
