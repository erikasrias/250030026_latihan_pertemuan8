<?php

require_once 'database.php';

class users extends database {
    public function __construct() {
        parent::__construct();
    }

    public function getAllUsers() {
        $result = $this->conn->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['Id'] . " - Name: " . $row['username'] . " - Role: " . $row['role'] . "<br>";
        }
    }

    public function createUser($username, $email, $password, $role = 'viewer') {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);
        $stmt->execute();
        $stmt->close();
        return $this->conn->insert_id;
    }

    public function getUserByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
}
