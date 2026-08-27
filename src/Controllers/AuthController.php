<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Candidate;
use App\Models\Company;

class AuthController {
    private $db;
    private $userModel;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($db);

    }

    /*public function registerCandidate($email, $password, $name) {
        try {
            $this->db->beginTransaction();

            $senha_crip = password_hash($password, PASSWORD_DEFAULT);
            
            $userId = $this->userModel->create($email, $senha_crip, 'candidate', $name);
            if ($userId) {
                $candidate = new Candidate($this->db);
                $candidate->create($userId, $name);
                $this->db->commit();
                return "Registro concluído!";
            }

            return false;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return "Erro: " . $e->getMessage();
        }
    }*/

    public function registerCandidate($email, $password, $name) {
        try {
            $this->db->beginTransaction();
            
            $senha_crip = password_hash($password, PASSWORD_DEFAULT);
            
            $userId = $this->userModel->create($email, $senha_crip, 'candidate', $name);
            
            if ($userId) {
                // 2. Instanciar Candidate Model e gerar o Slug
                $candidate = new \App\Models\Candidate($this->db);
                $slug = $candidate->generateUniqueSlug($name);
                
                // 3. Criar o registro do candidato com o slug
                $query = "INSERT INTO candidates (user_id, nome, slug) VALUES (?, ?, ?)";
                $stmt = $this->db->prepare($query);
                $stmt->execute([$userId, $name, $slug]);
                
                $this->db->commit();
                return true;
            }
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Erro no registro: " . $e->getMessage());
            return false;
        }
    }

    public function registerCompany($email, $password, $name) {
        try {
            $this->db->beginTransaction();

            $nif = uniqid();

            $senha_crip = password_hash($password, PASSWORD_DEFAULT);
            
            $userId = $this->userModel->create($email, $senha_crip, 'company', $name);
            if ($userId) {
                $company = new Company($this->db);
                $company->create($userId, $name, $nif);
                $this->db->commit();
                return "Registro concluído!";
            }

            return false;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return "Erro: " . $e->getMessage();
        }
    }

    public function login($email, $password) {
        $user = $this->userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['usuario'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }
}