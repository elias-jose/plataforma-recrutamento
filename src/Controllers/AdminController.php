<?php
namespace App\Controllers;

class AdminController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getStats() {
        $stats = [];
        $stats['total_users'] = $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $stats['total_jobs'] = $this->db->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
        $stats['pending_companies'] = $this->db->query("SELECT COUNT(*) FROM companies WHERE status = 'pending'")->fetchColumn();
        $stats['total_applications'] = $this->db->query("SELECT COUNT(*) FROM applications")->fetchColumn();
        return $stats;
    }


    public function listUsers() {
        return $this->db->query("SELECT id, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
    }

    public function updateCompanyStatus($companyId, $status) {
        $stmt = $this->db->prepare("UPDATE companies SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $companyId]);
    }

    public function listCompanies($status = null) {
        $sql = "SELECT c.*, u.email, 
                (SELECT COUNT(*) FROM jobs WHERE company_id = c.id) as jobs_count 
                FROM companies c 
                JOIN users u ON c.user_id = u.id";
        
        if ($status) {
            $sql .= " WHERE c.status = '$status'";
        }
        
        $sql .= " ORDER BY c.name ASC";
        return $this->db->query($sql)->fetchAll();
    }
}