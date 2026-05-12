<?php
// controller/Kelas.php — Controller untuk Level (tb_kelas)
require_once 'models/kelas.php';

class KelasController {
    private $model;

    public function __construct($conn) {
        $this->model = new KelasModel($conn);
    }

    public function list() {
        return $this->model->getAll();
    }

    public function detail($id) {
        return $this->model->getById(intval($id));
    }

    public function simpan($nama) {
        $nama = trim($nama);
        if (!$nama) return false;
        return $this->model->insert($nama);
    }

    public function update($id, $nama) {
        $nama = trim($nama);
        if (!$nama) return false;
        return $this->model->update(intval($id), $nama);
    }

    public function hapus($id) {
        if ($this->model->isUsed(intval($id))) return 'used';
        return $this->model->delete(intval($id));
    }
}
