<?php
class database {
    protected $conn;

    public function __construct() {
        $this->connect();
    }

    protected function connect() {
        $this->conn();
    }

    public function conn() {
        $this->conn = new mysqli("localhost", "root", "", "web_db2");
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
}
?>