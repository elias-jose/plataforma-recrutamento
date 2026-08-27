<?php
namespace App\Models;


class Candidate {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function create($user_id, $nome) {
        $query = "INSERT INTO candidates (user_id, nome) VALUES (?, ?)";
        return $this->conn->prepare($query)->execute([$user_id, $nome]);
    }

    public function getByUserId($userId) {
        $query = "SELECT * FROM candidates WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $userId);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function update($data) {
        $query = "UPDATE candidates SET nome = :nome, phone = :phone, bio = :bio, resume_url = :resume_url WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function addBasics($data) {
        $query = "UPDATE candidates SET headline = :headline, linkedin_url = :linkedin_url, github_url = :github_url WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function getFullPortfolio($slug) {
        // Dados básicos
        $stmt = $this->conn->prepare("SELECT * FROM candidates WHERE slug = ?");
        $stmt->execute([$slug]);
        $candidate = $stmt->fetch();

        if (!$candidate) return null;

        // Experiências
        $stmt = $this->conn->prepare("SELECT * FROM candidate_experiences WHERE candidate_id = ? ORDER BY start_date DESC");
        $stmt->execute([$candidate['id']]);
        $candidate['experiences'] = $stmt->fetchAll();

        // Formação
        $stmt = $this->conn->prepare("SELECT * FROM candidate_education WHERE candidate_id = ? ORDER BY start_date DESC");
        $stmt->execute([$candidate['id']]);
        $candidate['education'] = $stmt->fetchAll();

        // Skills
        $stmt = $this->conn->prepare("SELECT skill_name FROM candidate_skills WHERE candidate_id = ?");
        $stmt->execute([$candidate['id']]);
        $candidate['skills'] = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        return $candidate;
    }

    // Atualizar imagem de perfil
    public function updateProfileImage($userId, $imageUrl) {
        $sql = "UPDATE candidates SET profile_image = :profile_image WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['profile_image' => $imageUrl, 'user_id' => $userId]);
    }

    // Adicionar Formação Académica (já tínhamos esboçado, mas reforçando)
    public function addEducation($data) {
        $sql = "INSERT INTO candidate_education (candidate_id, institution, degree, field_of_study, start_date, end_date) 
                VALUES (:candidate_id, :institution, :degree, :field_of_study, :start_date, :end_date)";
        return $this->conn->prepare($sql)->execute($data);
    }

    // Adicionar Experiência
    public function addExperience($data) {
        $sql = "INSERT INTO candidate_experiences (candidate_id, company_name, role, start_date, end_date, description) 
                VALUES (:candidate_id, :company_name, :role, :start_date, :end_date, :description)";
        return $this->conn->prepare($sql)->execute($data);
    }


    // Adicionar Skill
    public function addSkill($candidate_id, $skill_name) {
        $sql = "INSERT INTO candidate_skills (candidate_id, skill_name) VALUES (?, ?)";
        return $this->conn->prepare($sql)->execute([$candidate_id, $skill_name]);
    }

    // Remover Item (Genérico para as 3 tabelas por questão de segurança)
    public function deleteItem($table, $id, $candidate_id) {
        $allowed_tables = ['candidate_experiences', 'candidate_education', 'candidate_skills'];
        if (!in_array($table, $allowed_tables)) return false;
        
        $sql = "DELETE FROM $table WHERE id = ? AND candidate_id = ?";
        return $this->conn->prepare($sql)->execute([$id, $candidate_id]);
    }

    public function generateUniqueSlug($name) {
        // Limpar o nome: remover acentos, converter para minúsculas e trocar espaços por hífens
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $this->removeAccents($name))));
        $slug = preg_replace('/-+/', '-', $slug); // Remove hífens duplicados

        // Verificar se o slug já existe no banco
        $originalSlug = $slug;
        $count = 1;
        
        while ($this->slugExists($slug)) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    private function slugExists($slug) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM candidates WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetchColumn() > 0;
    }

    private function removeAccents($string) {
        return iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    }

} 


class Company {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function create($user_id, $nome, $nif) {
        $query = "INSERT INTO companies (user_id, name, nif) VALUES (?, ?, ?)";
        return $this->conn->prepare($query)->execute([$user_id, $nome, $nif]);
    }

    public function getByUserId($userId) {
        $query = "SELECT * FROM companies WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $userId);
        $stmt->execute();
        return $stmt->fetch();
    } 

    // Atualizar dados textuais
    public function update($data) {
        $sql = "UPDATE companies SET 
                name = :name, 
                nif = :nif, 
                website = :website, 
                description = :description 
                WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // Atualizar apenas o logotipo
    public function updateLogo($userId, $logoUrl) {
        $sql = "UPDATE companies SET logo_url = :logo_url WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['logo_url' => $logoUrl, 'user_id' => $userId]);
    }

    public function getPublicProfiles() {
        // Busca empresas ativas e conta quantas vagas abertas cada uma possui
        $query = "SELECT c.*, 
                  (SELECT COUNT(*) FROM jobs WHERE company_id = c.id AND status = 'open') as active_jobs_count 
                  FROM companies c 
                  WHERE c.status = 'activo' 
                  ORDER BY active_jobs_count DESC, c.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}


// Application
class Application {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function apply($job_id, $candidate_id) {
        $query = "INSERT INTO applications (job_id, candidate_id) VALUES (?, ?)";
        return $this->conn->prepare($query)->execute([$job_id, $candidate_id]);
    }

    public function getByJob($job_id) {
        $query = "SELECT a.*, c.nome FROM applications a 
                  JOIN candidates c ON a.candidate_id = c.id WHERE a.job_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$job_id]);
        return $stmt->fetchAll();
    }


    public function getApplicationsByJob($jobId) {
        $query = "SELECT a.id as app_id, a.status, a.applied_at, 
                         c.nome, c.phone, c.resume_url, c.slug, u.email 
                  FROM applications a
                  JOIN candidates c ON a.candidate_id = c.id
                  JOIN users u ON c.user_id = u.id
                  WHERE a.job_id = :job_id
                  ORDER BY a.applied_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":job_id", $jobId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateStatus($appId, $status) {
        $query = "UPDATE applications SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $appId);
        return $stmt->execute();
    }

    public function getByCandidate($candidateId) {
        $query = "SELECT a.status, a.applied_at, j.title as job_title, c.name as company_name 
                  FROM applications a
                  JOIN jobs j ON a.job_id = j.id
                  JOIN companies c ON j.company_id = c.id
                  WHERE a.candidate_id = :candidate_id
                  ORDER BY a.applied_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":candidate_id", $candidateId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}