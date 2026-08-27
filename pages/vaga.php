<?php
session_start();

require_once '../src/database.php';
require_once '../src/Models/Job.php';
require_once '../src/Controllers/ApplicationController.php';

use App\Config\Database;
use App\Models\Job;
use App\Controllers\ApplicationController; 

$db = (new Database())->getConnection();
$jobModel = new Job($db);

// 1. Validar ID da vaga
$jobId = $_GET['id'] ?? null;
$vaga = $jobModel->getById($jobId);

if (!$vaga) {
    die("Vaga não encontrada.");
}

$message = "";
$alreadyApplied = false;

// 2. Verificar se o candidato já está logado e se já se candidatou
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'candidate') {
    // Aqui buscaríamos o ID do candidato baseado no user_id da sessão
    $stmt = $db->prepare("SELECT id FROM candidates WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $candidate = $stmt->fetch();
    $candidateId = $candidate['id'];

    // Verificar candidatura duplicada
    $stmt = $db->prepare("SELECT id FROM applications WHERE job_id = ? AND candidate_id = ?");
    $stmt->execute([$jobId, $candidateId]);
    $alreadyApplied = $stmt->fetch() ? true : false;

    // 3. Processar Clique no Botão Candidatar
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply']) && !$alreadyApplied) {
        $appController = new ApplicationController($db);
        // Simplificado: buscando e-mails para o serviço de notificação
        $companyEmailQuery = $db->prepare("SELECT u.email FROM users u JOIN companies c ON c.user_id = u.id WHERE c.id = ?");
        $companyEmailQuery->execute([$vaga['company_id']]);
        $companyEmail = $companyEmailQuery->fetchColumn();

        $res = $appController->applyToJob($jobId, $candidateId, $_SESSION['user_email'] ?? 'candidato@teste.com', $companyEmail, $vaga['title']);
        
        if ($res) {
            $message = "Candidatura enviada com sucesso!";
            $alreadyApplied = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($vaga['title']) ?> | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50">

    <!-- Navbar Simplificada -->
    <nav class="bg-white border-b py-4 mb-8">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            <a href="../" class="text-xl font-bold text-indigo-600">Recrutamento</a>
            <a href="../" class="text-gray-600 hover:text-indigo-600">&larr; Voltar para vagas</a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Coluna da Esquerda: Detalhes da Vaga -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 text-2xl font-bold">
                        <?= substr($vaga['company_name'], 0, 1) ?>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900"><?= htmlspecialchars($vaga['title']) ?></h1>
                        <p class="text-gray-500"><?= htmlspecialchars($vaga['company_name']) ?> • <?= htmlspecialchars($vaga['location']) ?></p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 mb-8">
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-sm font-medium"><?= ucfirst($vaga['job_type']) ?></span>
                    <span class="px-3 py-1 bg-green-50 text-green-700 rounded-full text-sm font-medium"><?= $vaga['salary_range'] ?: 'Salário a combinar' ?></span>
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">Postada em: <?= date('d/m/Y', strtotime($vaga['created_at'])) ?></span>
                </div>

                <div class="prose max-w-none text-gray-700 space-y-4">
                    <h3 class="text-xl font-bold text-gray-900">Descrição da Vaga</h3>
                    <p class="whitespace-pre-line"><?= htmlspecialchars($vaga['description']) ?></p>
                    
                    <h3 class="text-xl font-bold text-gray-900 mt-6">Requisitos</h3>
                    <p class="whitespace-pre-line"><?= htmlspecialchars($vaga['requirements']) ?></p>
                </div>
            </div>
        </div>

        <!-- Coluna da Direita: Ações e Empresa -->
        <div class="space-y-6">
            <!-- Card de Candidatura -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                <?php if ($message): ?>
                    <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg text-sm font-medium text-center">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <?php if (!isset($_SESSION['user_id'])): ?>
                    <p class="text-gray-600 mb-4 text-sm">Faça login como candidato para se inscrever nesta vaga.</p>
                    <a href="login.php" class="block w-full text-center bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition">Entrar e Candidatar-se</a>
                <?php elseif ($_SESSION['role'] === 'company'): ?>
                    <div class="p-4 bg-yellow-50 text-yellow-700 rounded-lg text-xs italic text-center">
                        Contas de empresa não podem se candidatar a vagas.
                    </div>
                <?php elseif ($alreadyApplied): ?>
                    <button disabled class="w-full bg-gray-100 text-gray-400 font-bold py-3 rounded-xl cursor-not-allowed">
                        Você já se candidatou
                    </button>
                    <p class="text-center text-xs text-gray-400 mt-2">Aguarde o contato da empresa.</p>
                <?php else: ?>
                    <form action="" method="POST">
                        <button name="apply" type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                            Enviar Candidatura
                        </button>
                    </form>
                <?php endif; ?>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    <h4 class="font-bold text-gray-900 mb-2">Sobre a empresa</h4>
                    <p class="text-sm text-gray-600 mb-4"><?= htmlspecialchars($vaga['company_description']) ?></p>
                    <?php if($vaga['company_website']): ?>
                        <a href="<?= htmlspecialchars($vaga['company_website']) ?>" target="_blank" class="text-indigo-600 text-sm font-medium hover:underline">Visitar site &;</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </main>

    <footer class="py-12 text-center text-gray-400 text-sm">
        &copy; <?= date('Y') ?> Recrutamento.
    </footer>

</body>
</html>