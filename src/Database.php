<?php

class Database {
    private $pdo;

    public function __construct() {
        $this->connect();
        $this->initializeSchema();
    }

    private function connect() {
        try {
            $dbPath = DB_PATH;
            // Pastikan direktori database ada
            $dir = dirname($dbPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $this->pdo = new PDO("sqlite:$dbPath");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Koneksi Database Gagal: " . $e->getMessage());
        }
    }

    private function initializeSchema() {
        // Tabel Users
        // Menyimpan profil fisik dasar user untuk konteks AI
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            age INTEGER,
            weight REAL, -- kg
            height REAL, -- cm
            fitness_goal TEXT, -- e.g., 'weight loss', 'muscle gain', 'stay active'
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        // Tabel Workouts
        // Menyimpan riwayat prompt dan response dari AI
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS workouts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            activity_context TEXT, -- deskripsi aktivitas harian user
            ai_recommendation TEXT, -- JSON atau Text response dari AI
            duration_minutes INTEGER,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )");
    }

    public function getPdo() {
        return $this->pdo;
    }
}
