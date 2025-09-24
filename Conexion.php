<?php

class SQLiteDB {
    private $db;
    private $db_file = 'tareas.db';

    public function __construct() {
        try {
            // Conectar a la base de datos (se crea automáticamente si no existe)
            $this->db = new PDO("sqlite:C:\Users\User\Desktop\php programing\do.db");
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Crear tabla si no existe
            $this->inicializarDB();
            
        } catch(PDOException $e) {
            die("Error de base de datos: " . $e->getMessage());
        }
    }

    private function inicializarDB() {
        $sql = "CREATE TABLE IF NOT EXISTS tareas (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            titulo TEXT NOT NULL,
            descripcion TEXT,
            fecha_limite TEXT NOT NULL,
            creada_en TEXT DEFAULT CURRENT_TIMESTAMP
        )";
        
        $this->db->exec($sql);
    }

    // Método para ejecutar consultas
    public function ejecutar($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Obtener última ID insertada
    public function ultimoId() {
        return $this->db->lastInsertId();
    }
}


?>