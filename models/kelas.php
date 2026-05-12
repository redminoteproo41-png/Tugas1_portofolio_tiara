<?php
// models/kelas.php — Model untuk tb_kelas (Level)

class KelasModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM tb_kelas ORDER BY id ASC");
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM tb_kelas WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($nama) {
        $stmt = $this->conn->prepare("INSERT INTO tb_kelas (nama) VALUES (?)");
        $stmt->bind_param('s', $nama);
        return $stmt->execute();
    }

    public function update($id, $nama) {
        $stmt = $this->conn->prepare("UPDATE tb_kelas SET nama=? WHERE id=?");
        $stmt->bind_param('si', $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM tb_kelas WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function isUsed($id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM tb_input WHERE idlevel = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['total'] > 0;
    }
}
