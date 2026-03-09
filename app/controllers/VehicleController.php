<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Vehicle.php';

class VehicleController {

    private $base;
    private $model;

    public function __construct() {
        $this->base = new Controller();
        $this->model = new Vehicle();
    }

    public function apiIndex() {
        $this->base->validateToken();

        $data = $this->model->getAll();
        $this->base->response([
            'status' => 'success',
            'data kendaraan' => $data
        ]);
    }

    public function apiShow($id) {
        $this->base->validateToken();

        $data = $this->model->getById($id);
        if (!$data) {
            $this->base->error('Data kendaraan tidak ditemukan', 404);
            return;
        }

        $this->base->response([
            'status' => 'success',
            'data kendaraan' => $data
        ]);
    }

    public function apiCreate() {
        $this->base->validateToken();

        $input = $this->base->getJson();

        if (!isset($input['plate_number'], $input['brand'], $input['type'], $input['price_per_day'])) {
            $this->base->error('Data kendaraan belum lengkap', 400);
            return;
        }

        $input['status'] = $input['status'] ?? 'available';

        $this->model->create($input);
        $this->base->response([
            'status' => 'success',
            'message' => 'Kendaraan berhasil ditambahkan'
        ], 201);
    }

    public function apiUpdate($id) {
        $this->base->validateToken();

        $input = $this->base->getJson();

        if (!$this->model->getById($id)) {
            $this->base->error('Data kendaraan tidak ditemukan', 404);
            return;
        }

        $this->model->update($id, $input);
        $this->base->response([
            'status' => 'success',
            'message' => 'Data kendaraan berhasil diupdate'
        ]);
    }

    public function apiDelete($id) {
        $this->base->validateToken();
        
        if(!$this->model->getById($id)) {
            $this->base->error('Data kendaraan tidak ditemukan', 404);
            return;
        }

        $this->model->delete($id);
        $this->base->response([
            'status' => 'success',
            'message' => 'Data kendaraan berhasil dihapus'
        ]);
    }
}