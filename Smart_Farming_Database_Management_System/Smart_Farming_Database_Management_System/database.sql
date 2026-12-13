CREATE DATABASE IF NOT EXISTS smart_farming CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_farming;

CREATE TABLE IF NOT EXISTS crops (
  id INT AUTO_INCREMENT PRIMARY KEY,
  crop_name VARCHAR(100) NOT NULL,
  season VARCHAR(60) DEFAULT '',
  area_acres DECIMAL(10,2) DEFAULT 0,
  planting_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fertilizers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  crop_id INT NOT NULL,
  fertilizer_name VARCHAR(100) NOT NULL,
  fertilizer_type VARCHAR(60) DEFAULT '',
  quantity_kg DECIMAL(10,2) DEFAULT 0,
  application_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fertilizer_crop FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS irrigation (
  id INT AUTO_INCREMENT PRIMARY KEY,
  crop_id INT NOT NULL,
  irrigation_date DATE NULL,
  water_liters DECIMAL(12,2) DEFAULT 0,
  method VARCHAR(60) DEFAULT '',
  notes VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_irrigation_crop FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE CASCADE
);

-- Optional sample data (uncomment to insert examples after importing)
-- INSERT INTO crops(crop_name,season,area_acres,planting_date) VALUES
-- ('Rice','Monsoon',2.50,'2026-06-15'),('Groundnut','Summer',1.25,'2026-03-10');
