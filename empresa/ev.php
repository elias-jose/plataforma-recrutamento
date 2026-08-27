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
$jobModel = new Job($db);

// 2. Pegar o ID da empresa logada
$stmt = $db->prepare("SELECT id FROM companies WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$companyId = $stmt->fetchColumn();

// 3. Verificar se é Edição ou Criação
$jobId = $_GET['id'] ?? null;
$jobData = null;

if ($jobId) {
    $jobData = $jobModel->getById($jobId);
    // Verificar se a vaga pertence a esta empresa
    if (!$jobData || $jobData['company_id'] != $companyId) {
        die("Acesso negado.");
    }
}

// 4. Processar o Formulário
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        ':company_id'   => $companyId,
        ':title'        => $_POST['title'],
        ':description'  => $_POST['description'],
        ':requirements' => $_POST['requirements'],
        ':location'     => $_POST['location'],
        ':salary_range' => $_POST['salary_range'],
        ':job_type'     => $_POST['job_type'],
        ':status'       => $_POST['status']  
    ];

    if ($jobId) {
        // Lógica de Update (precisaria adicionar o método update no Model Job.php)
        $query = "UPDATE jobs SET title=:title, description=:description, requirements=:requirements, 
                  location=:location, salary_range=:salary_range, job_type=:job_type, status=:status 
                  WHERE id=:id AND company_id=:company_id";
        $stmt = $db->prepare($query);
        $data['id'] = $jobId;
        $res = $stmt->execute($data);
    } else {
        // Lógica de Create
        $res = $jobModel->create($data);
    }

    if ($res) {
        $_SESSION['msg'] = true;
        header("Location: ev.php?msg=success");
        exit;
    } else {
        $message = "Erro ao salvar os dados.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $jobId ? 'Editar Vaga' : 'Anunciar Nova Vaga' ?> | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50 font-sans">

    <nav class="bg-white border-b py-4">
        <div class="max-w-3xl mx-auto px-4 flex justify-between">
            <span class="font-bold text-indigo-600">Recrutamento</span>
            <a href="./" class="text-sm text-gray-600 hover:underline">Voltar ao Painel</a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-10">
        <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">
                <?= $jobId ? 'Editar Vaga' : 'Publicar Nova Oportunidade' ?>
            </h1>

            <?php if($message): ?>
                <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg text-sm"><?= $message ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['msg']) and $_SESSION['msg'] == true): ?>
                <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg text-sm">Vaga disponibilizada com sucesso!</div>
            <?php 
                unset($_SESSION['msg']);
            endif; ?>

            <form action="" method="POST" class="space-y-6">
                <!-- Título -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Título da Vaga *</label>
                    <input type="text" name="title" required value="<?= $jobData['title'] ?? '' ?>"
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 border" 
                           placeholder="Ex: Assistente Administrativo">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Localização -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Localização</label>
                        <input type="text" name="location" value="<?= $jobData['location'] ?? '' ?>"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 border" 
                               placeholder="Ex: Luanda, viana ou Remoto">
                    </div>
                    <!-- Tipo de Vaga -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tipo de regime</label>
                        <select name="job_type" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 border">
                            <option value="Regime de Trabalho a Tempo Inteiro" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho a Tempo Inteiro') ? 'selected' : '' ?>>Regime de Trabalho a Tempo Inteiro</option>
                            <option value="Regime de Trabalho a Tempo Parcial" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho a Tempo Parcial') ? 'selected' : '' ?>>Regime de Trabalho a Tempo Parcial</option>
                            <option value="Regime de Trabalho a Tempo Parcial" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho a Tempo Parcial') ? 'selected' : '' ?>>Regime de Trabalho a Tempo Parcial</option>
                            <option value="Regime de Trabalho por Turnos" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho por Turnos') ? 'selected' : '' ?>>Regime de Trabalho por Turnos</option>
                            <option value="Regime de Trabalho Noturno" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho Noturno') ? 'selected' : '' ?>>Regime de Trabalho Noturno</option>
                            <option value="Regime de Trabalho Eventual ou Ocasional" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho Eventual ou Ocasional') ? 'selected' : '' ?>>Regime de Trabalho Eventual ou Ocasional</option>
                            <option value="Regime de Trabalho Eventual ou Ocasional" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho Eventual ou Ocasional') ? 'selected' : '' ?>>Regime de Trabalho Eventual ou Ocasional</option>
                            <option value="Regime de Estágio Profissional" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Estágio Profissional') ? 'selected' : '' ?>>Regime de Estágio Profissional</option>
                             <option value="Regime de Trabalho em Comissão de Serviço" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime de Trabalho em Comissão de Serviço') ? 'selected' : '' ?>>Regime de Trabalho em Comissão de Serviço</option>
                              <option value="Regime Especial de Trabalho" <?= (isset($jobData['job_type']) && $jobData['job_type'] == 'Regime Especial de Trabalho') ? 'selected' : '' ?>>Regime Especial de Trabalho</option>
                        </select>
                    </div>
                </div>

                <!-- Faixa Salarial -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Faixa Salarial (Opcional)</label>
                    <input type="text" name="salary_range" value="<?= $jobData['salary_range'] ?? '' ?>"
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 border" 
                           placeholder="Ex: AKZ 55.000 - AKZ 70.000">
                </div>

                <!-- Descrição -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Descrição da Vaga *</label>
                    <textarea name="description" rows="5" required
                              class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 border" 
                              placeholder="Descreva as responsabilidades e o dia a dia..."><?= $jobData['description'] ?? '' ?></textarea>
                </div>

                <!-- Requisitos -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Requisitos e Qualificações</label>
                    <textarea name="requirements" rows="4" 
                              class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 border" 
                              placeholder="Ex: Conhecimento em RH, contabilidade, marketing..."><?= $jobData['requirements'] ?? '' ?></textarea>
                </div>

                <?php if($jobId): ?>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status da Vaga</label>
                    <div class="flex gap-4 mt-2">
                        <label class="inline-flex items-center">
                            <input type="radio" name="status" value="open" <?= $jobData['status'] == 'open' ? 'checked' : '' ?> class="text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">Aberta</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="status" value="closed" <?= $jobData['status'] == 'closed' ? 'checked' : '' ?> class="text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">Encerrada</span>
                        </label>
                    </div>
                </div>
                <?php endif; ?>

                <div class="pt-4 border-t flex gap-4">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition">
                        <?= $jobId ? 'Salvar Alterações' : 'Publicar Vaga' ?>
                    </button>
                    <a href="./" class="flex-1 text-center bg-gray-100 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-200 transition">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>