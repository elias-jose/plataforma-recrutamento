<?php
session_start();

require_once '../src/database.php';
require_once '../src/Models/Job.php'; 
require_once '../src/Models/CandidateApplication.php';

use App\Config\Database;
use App\Models\Job;
use App\Models\Application;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: ../");
    exit;
}

$db = (new Database())->getConnection();
$jobId = $_GET['id'] ?? null;

// Validar se a vaga pertence à empresa logada
$stmt = $db->prepare("SELECT j.title, j.company_id FROM jobs j JOIN companies c ON j.company_id = c.id WHERE j.id = ? AND c.user_id = ?");
$stmt->execute([$jobId, $_SESSION['user_id']]);
$vaga = $stmt->fetch();

if (!$vaga) {
    die("Acesso negado ou vaga inexistente.");
}

$appModel = new Application($db);

// Processar mudança de status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'])) {
    $appModel->updateStatus($_POST['app_id'], $_POST['new_status']);
    $success = "Status atualizado com sucesso!";
}

$candidatos = $appModel->getApplicationsByJob($jobId);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Candidatos - <?= htmlspecialchars($vaga['title']) ?></title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white border-b py-4 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <a href="empresa_dashboard.php" class="text-indigo-600 font-bold">Recrutamento</a>
                <span class="text-gray-300">/</span>
                <span class="text-sm text-gray-500">Candidatos</span>
            </div>
            <a href="./" class="text-sm text-gray-600 hover:text-indigo-600">&larr; Voltar ao Painel</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-10">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900"><?= htmlspecialchars($vaga['title']) ?></h1>
            <p class="text-gray-500">Gerencie os <?= count($candidatos) ?> candidatos inscritos nesta vaga.</p>
        </header>

        <?php if(isset($success)): ?>
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl border border-green-200"><?= $success ?></div>
        <?php endif; ?>

        <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Candidato</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Contato</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(count($candidatos) > 0): ?>
                        <?php foreach($candidatos as $can): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Candidato (Avatar e Nome) -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold">
                                        <?= substr($can['nome'], 0, 1) ?>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-900"><?= htmlspecialchars($can['nome']) ?></div>
                                        <div class="text-xs text-gray-500">Inscrito em: <?= date('d/m/Y', strtotime($can['applied_at'])) ?></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Contato -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="text-gray-900"><?= htmlspecialchars($can['email']) ?></div>
                                <div class="text-gray-500 text-xs"><?= htmlspecialchars($can['phone']) ?></div>
                            </td>

                            <!-- Status (Dropdown de atualização) -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="" method="POST" id="form-status-<?= $can['app_id'] ?>">
                                    <input type="hidden" name="app_id" value="<?= $can['app_id'] ?>">
                                    <select name="new_status" onchange="this.form.submit()" 
                                            class="text-xs font-semibold rounded-full px-3 py-1 border-gray-200 focus:ring-2 focus:ring-indigo-500
                                            <?= $can['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' ?>
                                            <?= $can['status'] === 'hired' ? 'bg-green-100 text-green-800' : '' ?>
                                            ">
                                        <option value="pending" <?= $can['status'] == 'pending' ? 'selected' : '' ?>>Pendente</option>
                                        <option value="reviewing" <?= $can['status'] == 'reviewing' ? 'selected' : '' ?>>Em Análise</option>
                                        <option value="interview" <?= $can['status'] == 'interview' ? 'selected' : '' ?>>Entrevista</option>
                                        <option value="hired" <?= $can['status'] == 'hired' ? 'selected' : '' ?>>Contratado</option>
                                        <option value="rejected" <?= $can['status'] == 'rejected' ? 'selected' : '' ?>>Recusado</option>
                                    </select>
                                </form>
                            </td>

                            <!-- AÇÕES: Aqui entra a integração do Portfólio -->
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex justify-end gap-2">
                                    <!-- Botão do Portfólio Online -->
                                    <a href="../candidato/perfil.php?u=<?= $can['slug'] ?>" target="_blank" 
                                       class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 transition shadow-sm"
                                       title="Ver Portfólio Digital">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        Portfólio
                                    </a>

                                    <!-- Botão do Currículo (PDF) -->
                                    <?php if($can['resume_url']): ?>
                                        <a href="<?= $can['resume_url'] ?>" target="_blank" 
                                           class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-xs font-bold hover:bg-gray-50 transition"
                                           title="Baixar Currículo PDF">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            PDF
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="m-2 p-4 text-red-800 bg-red-600">Sem candidatos</div>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>