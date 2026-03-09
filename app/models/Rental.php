<?php

require_once __DIR__ . '/../../core/Database.php';

class Rental {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * Ambil semua data rental
     */
    public function getAll() {
        $sql = "SELECT r.rental_id, u.full_name, v.plate_number, r.start_date,
                       r.end_date, r.total_price, r.status, r.created_at
                FROM rentals r
                JOIN users u ON r.user_id = u.user_id
                JOIN vehicles v ON r.vehicle_id = v.vehicle_id
                ORDER BY r.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT r.rental_id, r.user_id, r.vehicle_id, r.start_date,
                       r.end_date, r.total_price, r.status, r.created_at
                FROM rentals r
                WHERE rental_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        // ambil harga kendaraan
        $stmt = $this->db->prepare("SELECT price_per_day FROM vehicles WHERE vehicle_id = ?");
        $stmt->execute([$data['vehicle_id']]);
        $vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$vehicle) {
            return false;
        }

        // hitung lama sewa
        $start = new DateTime($data['start_date']);
        $end = new DateTime($data['end_date']);
        $days = $start->diff($end)->days + 1;

        $total = $days * $vehicle['price_per_day'];

        $sql = "INSERT INTO rentals
                (user_id, vehicle_id, start_date, end_date, total_price, status)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['user_id'],
            $data['vehicle_id'],
            $data['start_date'],
            $data['end_date'],
            $total,
            'ongoing'
        ]);
    }

    public function update($id, $data) {
        $fields = [];
        $values = [];

        $allowed = ['status', 'start_date', 'end_date', 'vehicle_id'];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowed)) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;

        $sql = "UPDATE rentals SET " . implode(', ', $fields) . " WHERE rental_id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM rentals WHERE rental_id = ?");

        return $stmt->execute([$id]);
    }
}