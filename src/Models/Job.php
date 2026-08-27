<?php
namespace App\Models;

class Job { 
    private $conn;
    private $table = "jobs";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . " 
                  (company_id, title, description, requirements, location, salary_range, job_type) 
                  VALUES (:company_id, :title, :description, :requirements, :location, :salary_range, :job_type)";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function getAll()
    {
        $query = "SELECT j.*, c.name as company_name FROM " . $this->table . " j 
                  JOIN companies c ON j.company_id = c.id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $query = "SELECT j.*, c.name as company_name, c.description as company_description, c.website as company_website 
                  FROM " . $this->table . " j 
                  JOIN companies c ON j.company_id = c.id 
                  WHERE j.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function search($keyword = '', $type = '', $location = '', $company = '') {
        $query = "SELECT j.*, c.name as company_name 
                  FROM " . $this->table . " j 
                  JOIN companies c ON j.company_id = c.id 
                  WHERE j.status = 'open'";
        
        $params = [];

        if (!empty($keyword)) {
            $query .= " AND (j.title LIKE :keyword OR j.description LIKE :keyword)";
            $params[':keyword'] = "%$keyword%";
        }

        if (!empty($company)) {
            $query .= " AND (c.name LIKE :company)";
            $params[':company'] = "%$company%";
        }

        if (!empty($type)) {
            $query .= " AND j.job_type = :type";
            $params[':type'] = $type;
        }

        if (!empty($location)) {
            $query .= " AND j.location LIKE :location";
            $params[':location'] = "%$location%";
        }

        $query .= " ORDER BY j.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getByCompany($companyId) 
    {
        $query = "SELECT j.*, 
                  (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as total_applications 
                  FROM " . $this->table . " j 
                  WHERE j.company_id = :company_id 
                  ORDER BY j.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":company_id", $companyId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}