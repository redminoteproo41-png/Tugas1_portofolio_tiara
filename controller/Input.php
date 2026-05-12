<?php
// controller/Input.php — Controller untuk Studies (tb_input)
require_once 'models/input.php';

class InputController {
    private $model;

    public function __construct($conn) {
        $this->model = new InputModel($conn);
    }

    public function list() {
        return $this->model->getAll();
    }

    public function detail($id) {
        return $this->model->getById(intval($id));
    }

    public function simpan($data, $file = null) {
        $nama        = trim($data['nama'] ?? '');
        $idlevel     = intval($data['idlevel'] ?? 0);
        $keterangan  = trim($data['keterangan'] ?? '');
        $tahun_lulus = intval($data['tahun_lulus'] ?? 0) ?: null;
        $foto        = '';

        if ($file && !empty($file['name'])) {
            $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                $foto = 'foto_' . time() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], 'img/' . $foto);
            }
        }

        return $this->model->insert($nama, $idlevel, $keterangan, $tahun_lulus, $foto);
    }

    public function update($id, $data, $file = null) {
        $old   = $this->model->getById(intval($id));
        $foto  = $old['foto_sekolah'] ?? '';

        if ($file && !empty($file['name'])) {
            $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                if ($foto && file_exists('img/' . $foto)) unlink('img/' . $foto);
                $foto = 'foto_' . time() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], 'img/' . $foto);
            }
        }

        return $this->model->update(
            intval($id),
            trim($data['nama'] ?? ''),
            intval($data['idlevel'] ?? 0),
            trim($data['keterangan'] ?? ''),
            intval($data['tahun_lulus'] ?? 0) ?: null,
            $foto
        );
    }

    public function hapus($id) {
        return $this->model->delete(intval($id));
    }
}
