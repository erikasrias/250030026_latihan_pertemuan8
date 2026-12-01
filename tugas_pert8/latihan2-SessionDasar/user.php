<?php

    require_once 'database.php';

    class users extends database {
        public function __construct() {
            parent::__construct();
        }
        
        public function getAllUsers() {
            $result = $this->conn->query("SELECT * FROM users");
            while ($row = $result->fetch_assoc()) {
                echo "ID: " . $row['Id'] . " - Name: " . $row['nama'] . "<br>";
            }
        }

    public function createUser($nama, $email, $password) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nama, $email, $hashedPassword);
            $stmt->execute();
            $stmt->close();
            return $this->conn->insert_id;
        }
        
        public function getUserByEmail($email) {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
        return $user;
    }

    }
?>