# UAS - 2341004 - Andini Wijayanti

# Sistem Rental Kendaraan (REST API)

Aplikasi REST API Sistem Rental Kendaraan sederhana yang dibuat untuk memenuhi Ujian Akhir Semester (UAS).

Aplikasi ini dibangun menggunakan PHP native (tanpa framework) dengan konsep MVC sederhana, routing manual, serta autentikasi Bearer Token.


## Informasi Umum
- Nama Folder : `uas_2341004_sistemrentalkendaraan`
- Tipe Aplikasi : REST API
- Bahasa : PHP Native
- Database : MySQL
- Autentikasi : Bearer Token
- Server : PHP Built-in server


## Struktur Folder
uas_2341004_sistemrentalkendaraan/
- app/
    - config/
        - config.php
    - controllers/
        - AuthController.php
        - VehicleController.php
        - RentalController.php
    - models/
        - User.php
        - Vehicle.php
        - Rental.php
    - views/
- core/
    - App.php
    - Controller.php
    - Constants.php
    - Database.php
    - Router.php
- public/
    - assets/
    - .htaccess
    - index.php
- .htaccess
- rental_kendaraan.sql
- README.md


## Database
- Nama Database : rental_kendaraan_db
- Table:
    - `users`
    - `vehicles`
    - `rentals`

  Relasi:
    - `rentals.user_id` -> `users.user_id`
    - `rentals.vehicle_id` -> `vehicles.vehicle_id`


## Role User
- admin
  password : 123456
- manager
  password : 123456
- staff
  password : 123456


## Cara Menjalankan
1. Pastikan PHP dan MySQL sudah terpasang
2. Import database rental_kendaraan.sql ke MySQL
3. Masuk ke folder project
4. Jalankan perintah:
    php -S localhost:8000 public/index.php
5. API dapat diakses melalui:
    http://localhost:8000
6. Masuk ke postman
7. Pilih POST/GET/PUT/DEL
8. Masukkan BASE_URL dan endpoint nya


## Endpoint
BASE URL
=> http://localhost:8000

- Login
    POST /api/login
        Body: JSON
        {
            "username": "admin",
            "password": "123456"
        }

        Respon sukses (200)
        {
            "status": "success",
            "token": "xxxyyyzzz"
        }

        Respon error (400)
        {
            "status": "error",
            "message": "Username dan password wajib diisi"
        }

        Respon error (401)
        {
            "status": "error",
            "message": "Username atau password salah"
        }


Authorization: Bearer Token
Token : output dari login

- Vehicles
    GET /api/vehicles
        Respon sukses (200)
        {
            "status": "success",
            "data kendaraan": [
                {
                    "vehicle_id": 1,
                    "plate_number": "D 4101 CAR",
                    "brand": "Toyota",
                    "model": "Avanza",
                    "type": "car",
                    "year": 2021,
                    "price_per_day": "350000.00",
                    "status": "available"
                },
            ]
        }


    GET /api/vehicles/{id}
        Respon sukses (200)
        {
            "status": "success",
            "data kendaraan": {
                "vehicle_id": 27,
                "plate_number": "D 6112 MTR",
                "brand": "Yamaha",
                "model": "Fazzio",
                "type": "motorcycle",
                "year": 2022,
                "price_per_day": "65000.00",
                "status": "available"
            }
        }

        Respon error (404)
        {
            "status": "error",
            "message": "Data kendaraan tidak ditemukan"
        }


    POST /api/vehicles
        Body: JSON
        {
            "plate_number": "D 9999 UAS",
            "brand": "Honda",
            "model": "Jazz",
            "type": "car",
            "year": 2022,
            "price_per_day": 400000,
            "status": "rented"              // kalau status tidak diisi, defaultnya available
        }

        Respon sukses (201)
        {
            "status": "success",
            "message": "Kendaraan berhasil ditambahkan"
        }

        Respon error (400)
        {
            "status": "error",
            "message": "Data kendaraan belum lengkap"
        }


    PUT /api/vehicles/{id}
        Body: JSON
        {
            "price_per_day": 380000,
            "status" : "rented"
        }

        Respon sukses (200)
        {
            "status": "success",
            "message": "Data kendaraan berhasil diupdate"
        }

        Respon error (404)
        {
            "status": "error",
            "message": "Data kendaraan tidak ditemukan"
        }


    DEL /api/vehicles{id}
        Respon sukses (200)
        {
            "status": "success",
            "message": "Data kendaraan berhasil dihapus"
        }

        Respon error (404)
        {
            "status": "error",
            "message": "Data kendaraan tidak ditemukan"
        }


- Rentals
    GET /api/rentals
        Respon sukses (200)
        {
            "status": "success",
            "data rental": [
                {
                    "rental_id": 9,
                    "full_name": "Staff Rental",
                    "plate_number": "D 4102 CAR",
                    "start_date": "2026-01-25",
                    "end_date": "2026-01-27",
                    "total_price": "1500000.00",
                    "status": "ongoing",
                    "created_at": "2026-01-23 21:56:52"
                },
            ]
        }


    GET /api/rentals/{id}
        Respon sukses (200)
        {
            "status": "success",
            "data rental": {
                "rental_id": 1,
                "user_id": 3,
                "vehicle_id": 1,
                "start_date": "2025-12-24",
                "end_date": "2025-12-26",
                "total_price": "1050000.00",
                "status": "completed",
                "created_at": "2026-01-23 16:22:30"
            }
        }

        Respon error (404)
        {
            "status": "error",
            "message": "Data rental tidak ditemukan"
        }


    POST /api/rentals
        Body: JSON
        {
            "user_id" : 3,
            "vehicle_id": 2,
            "start_date": "2026-01-25",
            "end_date": "2026-01-27",
            // "total_price" => otomatis terisi, karena sudah ada vehicle_id, start_date, dan end_date
            // "status" => bisa diisi manual. kalau default nya 'ongoing'
            // "created_at" => terisi otomatis saat pembuatan rentals nya
        }

        Respon sukses (201)
        {
            "status": "success",
            "message": "Rental berhasil dibuat"
        }

        Respon error (400)
        {
            "status": "error",
            "message": "Data rental belum lengkap"
        }


    PUT /api/rentals/{id}  => untuk update, boleh keempatnya atau salah satu
        Body: JSON
        {
            "vehicle_id": 2,
            "start_date": "2026-01-25",
            "end_date": "2026-01-28",
            "status": "completed"
        }

        Respon sukses (200)
        {
            "status": "success",
            "message": "Data rental berhasil diupdate"
        }

        Respon erro (400)
        {
            "status": "error",
            "message": "Tidak ada data yang diupdate"
        }

        Respon error (404)
        {
            "status": "error",
            "message": "Data rental tidak ditemukan"
        }


    DEL /api/rentals/{id}
        Respon sukses (200)
        {
            "status": "success",
            "message": "Data rental berhasil dihapus"
        }

        Respon error (404)
        {
            "status": "error",
            "message": "Data rental tidak ditemukan"
        }
