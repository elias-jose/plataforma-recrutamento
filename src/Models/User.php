<?php
namespace App\Models;

class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($email, $password, $role, $nome) {
        $query = "INSERT INTO " . $this->table . " (email, password, role, nome) VALUES (:email, :password, :role, :nome)";
        $stmt = $this->conn->prepare($query);
        
        
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":role", $role);
        
        return $stmt->execute() ? $this->conn->lastInsertId() : false;
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch();
    }
}