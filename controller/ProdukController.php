<?php
// controller/ProdukController.php — Gabungan Controller Produk/Studies
require_once 'models/input.php';
require_once 'models/kelas.php';

class ProdukController {
    public $inputModel;
    public $kelasModel;

    public function __construct($conn) {
        $this->inputModel = new InputModel($conn);
        $this->kelasModel = new KelasModel($conn);
    }

    // ── Studies ───────────────────────────────────────────────
    public function getAllStudies() {
        return $this->inputModel->getAll();
    }

    public function getStudyById($id) {
        return $this->inputModel->getById(intval($id));
    }

    public function addStudy($data, $file = null) {
        $foto = '';
        if ($file && !empty($file['name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                $foto = 'foto_' . time() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], 'img/' . $foto);
            }
        }
        return $this->inputModel->insert(
            trim($data['nama']),
            intval($data['idlevel']),
            trim($data['keterangan'] ?? ''),
            intval($data['tahun_lulus'] ?? 0) ?: null,
            $foto
        );
    }

    public function updateStudy($id, $data, $file = null) {
        $old  = $this->inputModel->getById(intval($id));
        $foto = $old['foto_sekolah'] ?? '';
        if ($file && !empty($file['name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                if ($foto && file_exists('img/' . $foto)) unlink('img/' . $foto);
                $foto = 'foto_' . time() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], 'img/' . $foto);
            }
        }
        return $this->inputModel->update(
            intval($id), trim($data['nama']),
            intval($data['idlevel']),
            trim($data['keterangan'] ?? ''),
            intval($data['tahun_lulus'] ?? 0) ?: null,
            $foto
        );
    }

    public function deleteStudy($id) {
        return $this->inputModel->delete(intval($id));
    }

    // ── Level ─────────────────────────────────────────────────
    public function getAllLevels() {
        return $this->kelasModel->getAll();
    }

    public function getLevelById($id) {
        return $this->kelasModel->getById(intval($id));
    }

    public function addLevel($nama) {
        return $this->kelasModel->insert(trim($nama));
    }

    public function updateLevel($id, $nama) {
        return $this->kelasModel->update(intval($id), trim($nama));
    }

    public function deleteLevel($id) {
        if ($this->kelasModel->isUsed(intval($id))) return 'used';
        return $this->kelasModel->delete(intval($id));
    }
}
