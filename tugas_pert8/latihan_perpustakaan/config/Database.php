<?php
//class database {
    // protected mysqli $conn;

    // public function __construct() {
    //     $this->conn = new mysqli("localhost", "root", "", "perpustakaan_db");
    //     if ($this->conn->connect_error) {
    //         die("Connection failed: " . $this->conn->connect_error);
    //     }
    //     $this->conn->set_charset("utf8mb4");
    // }

    // protected function connect() {
    //     $this->conn();
    // }

    // public function conn() {
    //     $this->conn = new mysqli("localhost", "root", "", "perpustakaan_db");
    //     if ($this->conn->connect_error) {
    //         die("Connection failed: " . $this->conn->connect_error);
    //     }
    // }
//}


// class Database {
//     /** @var mysqli */
//     protected mysqli $conn;

//     public function __construct() {
//         $this->conn = new mysqli("localhost", "root", "", "perpustakaan_db");
//         if ($this->conn->connect_error) {
//             die("Connection failed: " . $this->conn->connect_error);
//         }
//         $this->conn->set_charset("utf8mb4");
//     }

//     public function query(string $sql) {
//         return $this->conn->query($sql);
//     }

//     public function error(): string {
//         return $this->conn->error;
//     }

//     public function prepare(string $sql) {
//         return $this->conn->prepare($sql);
//     }
// }

class Database {
    protected mysqli $conn;

    public function __construct() {
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = new mysqli("localhost", "root", "", "perpustakaan_db");
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query(string $sql) {
        return $this->conn->query($sql);
    }

    public function prepare(string $sql) {
        return $this->conn->prepare($sql);
    }

    public function error(): string {
        return $this->conn->error;
    }
}
?>
  