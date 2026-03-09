<?php

require_once __DIR__ . '/../../core/Database.php';

class Vehicle {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * GET /api/items
     */
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM vehicles");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * GET /api/items/{id}
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM vehicles WHERE vehicle_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * POST /api/items
     */
    public function create($data) {
        $sql = "INSERT INTO vehicles
                (plate_number, brand, model, type, year, price_per_day, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            $data['plate_number'],
            $data['brand'],
            $data['model'],
            $data['type'],
            $data['year'],
            $data['price_per_day'],
            $data['status']
        ]);
    }

    /**
     * PUT /api/items/{id}
     */
    public function update($id, $data) {
        if (empty($data)) {
            return false;
        }

        $fields = [];
        $params = [];

        foreach ($data as $key => $value) {
            // whitelist kolom yang boleh diupdate
            if (in_array($key, ['plate_number', 'brand', 'model', 'type', 'year', 'price_per_day', 'status'])) {
                $fields[] = "$key = :$key";
                $params[":$key"] = $value;
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE vehicles SET " . implode(', ', $fields) . " WHERE vehicle_id = :id";
        $params[':id'] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * DELETE /api/items/{id}
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM vehicles WHERE vehicle_id = ?");
        return $stmt->execute([$id]);
    }
}