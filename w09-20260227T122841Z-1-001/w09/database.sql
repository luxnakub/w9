CREATE DATABASE IF NOT EXISTS w10_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE w10_db;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    logo VARCHAR(255) NOT NULL,
    add_info VARCHAR(255) NOT NULL,
    name_en VARCHAR(255) NOT NULL,
    name_th VARCHAR(255) NOT NULL
);

INSERT INTO items (logo, add_info, name_en, name_th) VALUES 
('https://placehold.co/100x100/orange/white?text=A', 'Extra A', 'Apple', 'แอปเปิ้ล'),
('https://placehold.co/100x100/yellow/black?text=B', 'Extra B', 'Banana', 'กล้วย'),
('https://placehold.co/100x100/gray/white?text=C', 'Extra C', 'Cat', 'แมว');
