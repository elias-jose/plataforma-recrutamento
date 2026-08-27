<?php
session_start();

require_once '../src/database.php';
require_once '../src/Models/CandidateApplication.php'; 

use App\Config\Database;
use App\Models\Application;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidate') {
    header("Location: ../"); exit;
}

$db = (new Database())->getConnection();

// Pega o ID do candidato
$stmt = $db->prepare("SELECT id FROM candidates WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$candidateId = $stmt->fetchColumn();

$appModel = new Application($db);
$candidaturas = $appModel->getByCandidate($candidateId);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Candidaturas | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50">

    <nav class="bg-white border-b py-4">
        <div class="max-w-4xl mx-auto px-4 flex justify-between">
            <a href="index.php" class="font-bold text-indigo-600 uppercase">Recrutamento</a>
            <a href="./" class="text-sm text-indigo-600 font-bold">Meu Perfil</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold mb-6">Candidaturas Enviadas</h1>

        <div class="space-y-4">
            <?php if(count($candidaturas) > 0): ?>
                <?php foreach($candidaturas as $app): ?>
                    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-gray-900"><?= htmlspecialchars($app['job_title']) ?></h3>
                            <p class="text-sm text-gray-500"><?= htmlspecialchars($app['company_name']) ?> • Aplicado em <?= date('d/m/Y', strtotime($app['applied_at'])) ?></p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                                <?= $app['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' ?>
                                <?= $app['status'] === 'interview' ? 'bg-purple-100 text-purple-700' : '' ?>
                                <?= $app['status'] === 'hired' ? 'bg-green-100 text-green-700' : '' ?>
                                <?= $app['status'] === 'rejected' ? 'bg-red-100 text-red-700' : '' ?>
                            ">
                                <?= $app['status'] ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-10 bg-white rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500">Você ainda não se candidatou a nenhuma vaga.</p>
                    <a href="../pages/vagas.php" class="text-indigo-600 font-bold hover:underline">Explorar vagas</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>