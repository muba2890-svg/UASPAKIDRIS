<?php

class Database
{
    private $host = "127.0.0.1";
    private $dbname = "aplikasiweb";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect()
    {
        $this->conn = @new mysqli($this->host, $this->username, $this->password);

        if ($this->conn->connect_error) {
            die("Koneksi server MySQL gagal: " . $this->conn->connect_error);
        }

        $this->createDatabaseIfNotExists();

        if (!$this->conn->select_db($this->dbname)) {
            die("Koneksi database gagal: " . $this->conn->error);
        }

        $this->createUsersTableIfNotExists();

        return $this->conn;
    }

    private function createDatabaseIfNotExists()
    {
        $sql = "CREATE DATABASE IF NOT EXISTS " . $this->dbname;
        if (!$this->conn->query($sql)) {
            die("Gagal membuat database: " . $this->conn->error);
        }
    }

    private function createUsersTableIfNotExists()
    {
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            Username VARCHAR(100) NOT NULL,
            Email VARCHAR(100) NOT NULL,
            Asal VARCHAR(100) NOT NULL,
            Password VARCHAR(255) NOT NULL,
            login_count INT(11) NOT NULL DEFAULT 0
        )";

        if (!$this->conn->query($sql)) {
            die("Gagal membuat tabel users: " . $this->conn->error);
        }
    }
}