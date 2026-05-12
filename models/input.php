<?php
// models/input.php — Model untuk tb_input (Studies)

class InputModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT ti.*, tk.nama AS nama_level
             FROM tb_input ti
             LEFT JOIN tb_kelas tk ON ti.idlevel = tk.id
             ORDER BY ti.id ASC"
        );
    }

    public function getById($id) {
        $stmt = $this->conn->prepare(
            "SELECT ti.*, tk.nama AS nama_level
             FROM tb_input ti
             LEFT JOIN tb_kelas tk ON ti.idlevel = tk.id
             WHERE ti.id = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($nama, $idlevel, $keterangan, $tahun_lulus, $foto) {
        $stmt = $this->conn->prepare(
            "INSERT INTO tb_input (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param('sisss', $nama, $idlevel, $keterangan, $tahun_lulus, $foto);
        return $stmt->execute();
    }

    public function update($id, $nama, $idlevel, $keterangan, $tahun_lulus, $foto) {
        $stmt = $this->conn->prepare(
            "UPDATE tb_input SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=? WHERE id=?"
        );
        $stmt->bind_param('sisssi', $nama, $idlevel, $keterangan, $tahun_lulus, $foto, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        // Ambil foto sebelum hapus
        $foto = $this->getById($id)['foto_sekolah'] ?? '';
        $stmt = $this->conn->prepare("DELETE FROM tb_input WHERE id=?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        // Hapus file
        if ($ok && $foto && file_exists('img/' . $foto)) unlink('img/' . $foto);
        return $ok;
    }
}
