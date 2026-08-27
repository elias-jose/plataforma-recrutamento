<?php
namespace App\Controllers;

use App\Models\Application;
use App\Services\EmailService;

class ApplicationController {
    private $appModel;
    private $db;
    private $emailService;

    public function __construct($db) {
        $this->db = $db;
        $this->appModel = new Application($db);
        $this->emailService = new EmailService();
    }

    public function applyToJob($jobId, $candidateId, $candidateEmail, $companyEmail, $jobTitle) {
        // 1. Salva no Banco de Dados
        if ($this->appModel->apply($jobId, $candidateId)) {
            
            // 2. Registra notificação interna no banco
            $this->logNotification($candidateId, "Você se candidatou à vaga: " . $jobTitle);

            // 3. Envia E-mail para o Candidato
            $this->emailService->send(
                $candidateEmail, 
                "Candidatura Confirmada!", 
                "Olá! Confirmamos sua candidatura para a vaga de <strong>{$jobTitle}</strong>. Boa sorte!"
            );

            // 4. Envia E-mail para a Empresa
            $this->emailService->send(
                $companyEmail, 
                "Nova Candidatura Recebida", 
                "Sua vaga de <strong>{$jobTitle}</strong> recebeu uma nova candidatura. Acesse o painel para revisar."
            );

            return true;
        }
        return false;
    }

    private function logNotification($userId, $message) {
        $query = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $message]);
    }
}