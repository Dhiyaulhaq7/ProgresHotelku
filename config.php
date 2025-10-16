<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "reservasi_hotel";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    // Cek apakah username/email sudah ada
    public function isUserExists($username, $email) {
        $sql = "SELECT * FROM pengguna WHERE username = ? OR email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    // Register user baru (hash password otomatis)
    public function registerUser($username, $email, $password, $role = "user") {
        if ($this->isUserExists($username, $email)) {
            return false; 
        }
        // hash password sebelum disimpan
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO pengguna (username, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $email, $hashed, $role);
        return $stmt->execute();
    }

    // Ambil user berdasarkan username (buat login)
    public function getUserByUsername($username) {
        $sql = "SELECT * FROM pengguna WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // cek apakah ada admin di DB (untuk initial setup)
    public function existsAnyAdmin() {
        $sql = "SELECT 1 FROM pengguna WHERE role = 'admin' LIMIT 1";
        $res = $this->conn->query($sql);
        return ($res && $res->num_rows > 0);
    }
}
?>
