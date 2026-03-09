<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Rental.php';

class RentalController {

    private $base;
    private $model;
    
    public function __construct() {
        $this->base = new Controller();
        $this->model = new Rental();
    }

    public function apiIndex() {
        $this->base->validateToken();

        $data = $this->model->getAll();
        $this->base->response([
            'status' => 'success',
            'data rental' => $data
        ]);
    }

    public function apiShow($id) {
        $this->base->validateToken();

        $data = $this->model->getById($id);

        if (!$data) {
            $this->base->error('Data rental tidak ditemukan', 404);
            return;
        }

        $this->base->response([
            'status' => 'success',
            'data rental' => $data
        ]);
    }

    public function apiCreate() {
        $this->base->validateToken();

        $input = $this->base->getJson();

        if (!isset($input['user_id'], $input['vehicle_id'],
                   $input['start_date'], $input['end_date'])) {
            $this->base->error('Data rental belum lengkap', 400);
            return;
        }

        $result = $this->model->create($input);

        if (!$result) {
            $this->base->error('Gagal memuat data rental', 400);
            return;
        }

        $this->base->response([
            'status' => 'success',
            'message' => 'Rental berhasil dibuat'
        ], 201);
    }

    public function apiUpdate($id) {
        $this->base->validateToken();

        $input = $this->base->getJson();

        if (!$this->model->getById($id)) {
            $this->base->error('Data rental tidak ditemukan', 404);
            return;
        }

        $allowed = ['status', 'start_date', 'end_date', 'vehicle_id'];

        $dataUpdate = array_intersect_key($input, array_flip($allowed));

        if (empty($dataUpdate)) {
            $this->base->error('Tidak ada data yang diupdate', 400);
            return;
        }

        $this->model->update($id, $dataUpdate);

        $this->base->response([
            'status' => 'success',
            'message' => 'Data rental berhasil diupdate'
        ]);
    }

    public function apiDelete($id) {
        $this->base->validateToken();

        if (!$this->model->getById($id)) {
            $this->base->error('Data rental tidak ditemukan', 404);
            return;
        }

        $this->model->delete($id);

        $this->base->response([
            'status' => 'success',
            'message' => 'Data rental berhasil dihapus'
        ]);
    }
}