<?php
include 'config.php';

class User {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conn;
    }

    // Register user (hanya untuk user biasa)
    public function register($username, $email, $password){
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Cek email sudah terdaftar
        $cek = $this->conn->query("SELECT * FROM pengguna WHERE email='$email'");
        if($cek->num_rows > 0){
            return "Email sudah terdaftar!";
        } else {
            $this->conn->query("INSERT INTO pengguna (username,email,password,role) 
                                VALUES ('$username','$email','$password_hash','user')");
            return true;
        }
    }

    // Login user atau admin
    public function login($email, $password){
        $result = $this->conn->query("SELECT * FROM pengguna WHERE email='$email'");
        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            if(password_verify($password, $user['password'])){
                // Simpan session
                session_start();
                $_SESSION['pengguna_id'] = $user['id'];
                $_SESSION['username']    = $user['username'];
                $_SESSION['email']       = $user['email'];
                $_SESSION['role']        = $user['role'];
                return $user; // return data user
            } else {
                return false; // password salah
            }
        } else {
            return false; // email tidak ditemukan
        }
    }
}
?>
