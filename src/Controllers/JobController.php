<?php
namespace App\Controllers;

use App\Models\Job;

class JobController {
    private $jobModel;

    public function __construct($db) {
        $this->jobModel = new Job($db);
    }

    public function listJobs() {
        return $this->jobModel->getAll();
    }

    public function postJob($data) {
        // Validação simples
        if (empty($data['title']) || empty($data['description'])) {
            return "Título e descrição são obrigatórios.";
        }
        return $this->jobModel->create($data);
    }
}