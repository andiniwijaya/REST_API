<?php

// BASE URL
define('BASE_URL', 'http://localhost:8000');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'rental_kendaraan_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// JWT config
define('JWT_SECRET', 'uas_2341004_sistemrentalkendaraan');

// default header
header('Content-Type: application/json; charset=utf-8');

// Default Timezone
date_default_timezone_set('Asia/Jakarta');