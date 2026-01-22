<?php
class db {
    public $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_ujikom61");

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}
?>
