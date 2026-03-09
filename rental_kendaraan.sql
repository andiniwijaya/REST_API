CREATE DATABASE IF NOT EXISTS `rental_kendaraan_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE `rental_kendaraan_db`;


CREATE TABLE `users` (
    `user_id` INT AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'manager', 'staff') NOT NULL DEFAULT 'staff',

    PRIMARY KEY (`user_id`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Catatan: password untuk semua user adalah '123456'
INSERT INTO `users` (`username`, `password`, `full_name`, `role`) VALUES
('admin', '$2y$10$Wd5yZzo3u29INDcfOg.reOzs1kXUqRPQd5gLcUYjx8mlkfHwdW4li', 'Administrator', 'admin'),
('manager', '$2y$10$Wd5yZzo3u29INDcfOg.reOzs1kXUqRPQd5gLcUYjx8mlkfHwdW4li', 'Manager Operasional', 'manager'),
('staff', '$2y$10$Wd5yZzo3u29INDcfOg.reOzs1kXUqRPQd5gLcUYjx8mlkfHwdW4li', 'Staff Rental', 'staff');


CREATE TABLE `vehicles` (
    `vehicle_id` INT NOT NULL AUTO_INCREMENT,
    `plate_number` VARCHAR(15) NOT NULL,
    `brand` VARCHAR(50) NOT NULL,
    `model` VARCHAR(50) DEFAULT NULL,
    `type` ENUM('car', 'motorcycle') NOT NULL,
    `year` INT DEFAULT NULL,
    `price_per_day` DECIMAL(12,2) NOT NULL,
    `status` ENUM('available', 'rented', 'maintenance') DEFAULT 'available',

    PRIMARY KEY (`vehicle_id`),
    UNIQUE KEY `plate_number` (`plate_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `vehicles` (`plate_number`, `brand`, `model`, `type`, `year`, `price_per_day`, `status`) VALUES
-- CAR
('D 4101 CAR', 'Toyota', 'Avanza', 'car', 2021, 350000, 'available'),
('D 4102 CAR', 'Toyota', 'Innova', 'car', 2022, 500000, 'available'),
('D 4103 CAR', 'Honda', 'Brio', 'car', 2020, 300000, 'available'),
('D 4104 CAR', 'Honda', 'HR-V', 'car', 2021, 450000, 'available'),
('D 4105 CAR', 'Mitsubishi', 'Xpander', 'car', 2022, 400000, 'rented'),
('D 4106 CAR', 'Suzuki', 'Ertiga', 'car', 2020, 320000, 'available'),
('D 4107 CAR', 'Daihatsu', 'Xenia', 'car', 2019, 300000, 'maintenance'),
('D 4108 CAR', 'Toyota', 'Rush', 'car', 2021, 420000, 'available'),
('D 4109 CAR', 'Honda', 'Mobilio', 'car', 2020, 330000, 'available'),
('D 4110 CAR', 'Nissan', 'Livina', 'car', 2021, 340000, 'available'),
('D 4111 CAR', 'Toyota', 'Fortuner', 'car', 2022, 700000, 'available'),
('D 4112 CAR', 'Mitsubishi', 'Pajero Sport', 'car', 2021, 750000, 'available'),
('D 4113 CAR', 'Honda', 'Civic', 'car', 2022, 600000, 'available'),
('D 4114 CAR', 'Toyota', 'Camry', 'car', 2021, 650000, 'available'),
('D 4115 CAR', 'Wuling', 'Alvez', 'car', 2023, 380000, 'available'),

-- MOTORCYCLE
('D 6101 MTR', 'Honda', 'Vario 125', 'motorcycle', 2021, 60000, 'available'),
('D 6102 MTR', 'Yamaha', 'NMAX', 'motorcycle', 2022, 80000, 'rented'),
('D 6103 MTR', 'Honda', 'Beat', 'motorcycle', 2020, 50000, 'available'),
('D 6104 MTR', 'Suzuki', 'Address', 'motorcycle', 2019, 45000, 'maintenance'),
('D 6105 MTR', 'Yamaha', 'Aerox', 'motorcycle', 2021, 75000, 'available'),
('D 6106 MTR', 'Honda', 'PCX', 'motorcycle', 2022, 90000, 'available'),
('D 6107 MTR', 'Kawasaki', 'Ninja 250', 'motorcycle', 2020, 150000, 'rented'),
('D 6108 MTR', 'Honda', 'CB150R', 'motorcycle', 2021, 120000, 'available'),
('D 6109 MTR', 'Yamaha', 'MT-15', 'motorcycle', 2022, 130000, 'available'),
('D 6110 MTR', 'Suzuki', 'GSX 150', 'motorcycle', 2020, 110000, 'available'),
('D 6111 MTR', 'Honda', 'Scoopy', 'motorcycle', 2021, 55000, 'available'),
('D 6112 MTR', 'Yamaha', 'Fazzio', 'motorcycle', 2022, 65000, 'available'),
('D 6113 MTR', 'Honda', 'Genio', 'motorcycle', 2020, 52000, 'available'),
('D 6114 MTR', 'Yamaha', 'Lexi', 'motorcycle', 2021, 70000, 'available'),
('D 6115 MTR', 'Honda', 'ADV 150', 'motorcycle', 2022, 100000, 'available');


CREATE TABLE `rentals` (
    `rental_id` INT NOT NULL AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `vehicle_id` INT NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `total_price` DECIMAL(12,2) NOT NULL,
    `status` ENUM('ongoing', 'completed', 'cancelled') DEFAULT 'ongoing',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`rental_id`),
    KEY `fk_rentals_user` (`user_id`),
    KEY `fk_rentals_vehicle` (`vehicle_id`),
    CONSTRAINT `fk_rentals_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT `fk_rentals_vehicle`
        FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `rentals` (`user_id`, `vehicle_id`, `start_date`, `end_date`, `total_price`, `status`) VALUES
(3, 1, '2025-12-24', '2025-12-26', 1050000, 'completed'),
(3, 21, '2025-12-31', '2026-01-01', 180000, 'completed'),
(2, 5, '2026-01-22', '2026-01-22', 400000, 'ongoing'),
(2, 17, '2026-01-22', '2026-01-23', 160000, 'ongoing'),
(3, 26, '2026-01-22', '2026-01-22', 110000, 'cancelled'),
(3, 22, '2026-01-23', '2026-01-24', 300000, 'ongoing');