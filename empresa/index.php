<?php
session_start(); 

require_once '../src/database.php';
require_once '../src/Models/Job.php'; 

use App\Config\Database;
use App\Models\Job;

// 1. Proteção de Acesso
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: ../");
    exit;
}

$db = (new Database())->getConnection();

// 2. Pegar o ID da empresa associado ao usuário logado
$stmt = $db->prepare("SELECT id, name FROM companies WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$company = $stmt->fetch();

if (!$company) {
    die("Erro: Perfil de empresa não encontrado.");
}

$jobModel = new Job($db);
$vagas = $jobModel->getByCompany($company['id']);

// Cálculo de estatísticas simples para o dashboard
$totalVagas = count($vagas);
$totalCandidaturas = array_sum(array_column($vagas, 'total_applications'));

// Buscar status da empresa
$stmt = $db->prepare("SELECT status FROM companies WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$status = $stmt->fetchColumn();

if ($status === 'pending') {
    die("Sua conta está em análise. Você poderá publicar vagas assim que o administrador validar seus dados.");
}

if ($status === 'suspended') {
    die("Sua conta foi suspensa. Entre em contato com o suporte.");
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Empresa | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Navbar do Dashboard -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-4">
                    <span class="text-xl font-bold text-indigo-600">Recrutamento</span>
                    <span class="text-gray-300">|</span>
                    <span class="text-sm font-medium text-gray-500">Painel do Recrutador</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-700 mr-3 font-medium">Olá, <?= htmlspecialchars($company['name']) ?></span>
                    <a href="empresa_perfil.php" class="text-sm text-gray-600">Perfil</a>
                    <a href="logout.php" class="text-sm text-red-600 border-b-2 border-red-600">Sair</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        
        <!-- Header do Painel -->
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">Suas Vagas</h2>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <a href="ev.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition">
                    + Anunciar Nova Vaga
                </a>
            </div>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-10">
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-xl p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Vagas Ativas</dt>
                <dd class="mt-1 text-3xl font-semibold text-indigo-600"><?= $totalVagas ?></dd>
            </div>
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-xl p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Total de Candidatos</dt>
                <dd class="mt-1 text-3xl font-semibold text-green-600"><?= $totalCandidaturas ?></dd>
            </div>
        </div>

        <!-- Tabela de Vagas -->
        <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vaga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Candidatos</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($vagas) > 0): ?>
                        <?php foreach ($vagas as $vaga): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900"><?= htmlspecialchars($vaga['title']) ?></div>
                                <div class="text-xs text-gray-500"><?= htmlspecialchars($vaga['location']) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= date('d/m/Y', strtotime($vaga['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $vaga['status'] === 'open' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <?= $vaga['status'] === 'open' ? 'Ativa' : 'Encerrada' ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                                    <?= $vaga['total_applications'] ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="evc.php?id=<?= $vaga['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Ver Candidatos</a>
                                <a href="ev.php?id=<?= $vaga['id'] ?>" class="text-gray-400 hover:text-gray-600">Editar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                                Você ainda não publicou nenhuma vaga. <a href="ev.php" class="text-indigo-600 font-bold">Comece agora!</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>