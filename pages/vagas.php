<?php
session_start(); 

require_once '../src/database.php';
require_once '../src/Models/Job.php';

use App\Config\Database;
use App\Models\Job;
 
$db = (new Database())->getConnection();
$jobModel = new Job($db);

// Capturar filtros da URL
$keyword = $_GET['keyword'] ?? '';
$company = $_GET['company'] ?? '';
$type = $_GET['type'] ?? '';
$location = $_GET['location'] ?? '';

$vagas = $jobModel->search($keyword, $type, $location, $company);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Explorar Vagas | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0">
                    <a href="../" class="text-2xl font-bold text-indigo-600 tracking-tight">Recrutamento</a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="./vagas.php" class="text-indigo-600 border-b-2 border-indigo-600 hover:text-indigo-600 font-medium">Vagas</a>
                    <a href="./empresas.php" class="text-gray-600 hover:text-indigo-600 font-medium">Empresas</a>
                    <?php if (!isset($_SESSION['user_id'])) :?>
                    <a href="./login.php" class="text-gray-600 hover:text-indigo-600 font-medium">Entrar</a>
                    <a href="./auth.php" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">Cadastrar-se</a>
                    <?php else: ?>
                    <a href="./" class="bg-sky-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-sky-700 transition">Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-8">
            
            <!-- Sidebar de Filtros -->
            <aside class="w-full md:w-1/4">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                    <h2 class="text-lg font-bold mb-4">Filtros</h2>
                    <form action="" method="GET" class="space-y-6">
                        <!-- Busca por palavra -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Palavra-chave</label>
                            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" 
                                   class="w-full border-gray-200 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500 border" placeholder="Ex: Assistente, Designer...">
                        </div>

                        <!-- Localização -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Localização</label>
                            <input type="text" name="location" value="<?= htmlspecialchars($location) ?>" 
                                   class="w-full border-gray-200 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500 border" placeholder="Ex: Luanda, Esc...">
                        </div>

                        <!-- Tipo de Contrato -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de vaga</label>
                            <select name="type" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 border">
                                <option value="Regime de Trabalho a Tempo Inteiro" <?= (isset($type) && $type == 'Regime de Trabalho a Tempo Inteiro') ? 'selected' : '' ?>>Regime de Trabalho a Tempo Inteiro</option>
                                <option value="Regime de Trabalho a Tempo Parcial" <?= (isset($type) && $type == 'Regime de Trabalho a Tempo Parcial') ? 'selected' : '' ?>>Regime de Trabalho a Tempo Parcial</option>
                                <option value="Regime de Trabalho a Tempo Parcial" <?= (isset($type) && $type == 'Regime de Trabalho a Tempo Parcial') ? 'selected' : '' ?>>Regime de Trabalho a Tempo Parcial</option>
                                <option value="Regime de Trabalho por Turnos" <?= (isset($type) && $type == 'Regime de Trabalho por Turnos') ? 'selected' : '' ?>>Regime de Trabalho por Turnos</option>
                                <option value="Regime de Trabalho Noturno" <?= (isset($type) && $type == 'Regime de Trabalho Noturno') ? 'selected' : '' ?>>Regime de Trabalho Noturno</option>
                                <option value="Regime de Trabalho Eventual ou Ocasional" <?= (isset($type) && $type == 'Regime de Trabalho Eventual ou Ocasional') ? 'selected' : '' ?>>Regime de Trabalho Eventual ou Ocasional</option>
                                <option value="Regime de Trabalho Eventual ou Ocasional" <?= (isset($type) && $type == 'Regime de Trabalho Eventual ou Ocasional') ? 'selected' : '' ?>>Regime de Trabalho Eventual ou Ocasional</option>
                                <option value="Regime de Estágio Profissional" <?= (isset($type) && $type == 'Regime de Estágio Profissional') ? 'selected' : '' ?>>Regime de Estágio Profissional</option>
                                 <option value="Regime de Trabalho em Comissão de Serviço" <?= (isset($type) && $type == 'Regime de Trabalho em Comissão de Serviço') ? 'selected' : '' ?>>Regime de Trabalho em Comissão de Serviço</option>
                                  <option value="Regime Especial de Trabalho" <?= (isset($type) && $type == 'Regime Especial de Trabalho') ? 'selected' : '' ?>>Regime Especial de Trabalho</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-lg hover:bg-indigo-700 transition shadow-sm">
                            Aplicar Filtros
                        </button>
                        
                        <?php if($keyword || $type || $location): ?>
                            <a href="vagas.php" class="block text-center text-sm text-gray-500 hover:text-indigo-600 mt-2 italic">Limpar filtros</a>
                        <?php endif; ?>
                    </form>
                </div>
            </aside>

            <!-- Listagem de Vagas -->
            <main class="w-full md:w-3/4">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">Todas as Oportunidades</h1>
                    <p class="text-gray-500 text-sm"><?= count($vagas) ?> vagas encontradas</p>
                </div>

                <div class="grid gap-4">
                    <?php if (count($vagas) > 0): ?>
                        <?php foreach ($vagas as $vaga): ?>
                            <div class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow group">
                                <div class="flex items-start justify-between">
                                    <div class="flex gap-4">
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center font-bold text-indigo-600">
                                            <?= substr($vaga['company_name'], 0, 1) ?>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900 group-hover:text-indigo-600 transition">
                                                <?= htmlspecialchars($vaga['title']) ?>
                                            </h3>
                                            <p class="text-sm text-gray-600 mb-2"><?= htmlspecialchars($vaga['company_name']) ?></p>
                                            <div class="flex flex-wrap gap-3 items-center">
                                                <span class="flex items-center text-xs text-gray-500">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                                    <?= htmlspecialchars($vaga['location']) ?>
                                                </span>
                                                <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded text-xs font-semibold">
                                                    <?= ucfirst($vaga['job_type']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="hidden sm:block">
                                        <a href="vaga.php?id=<?= $vaga['id'] ?>" class="px-4 py-2 bg-gray-50 text-indigo-600 rounded-lg text-sm font-bold hover:bg-indigo-600 hover:text-white transition">
                                            Ver detalhes
                                        </a>
                                    </div>
                                </div>
                                <div class="mt-4 sm:hidden">
                                    <a href="vaga.php?id=<?= $vaga['id'] ?>" class="block w-full text-center py-2 bg-indigo-600 text-white rounded-lg text-sm font-bold">Ver detalhes</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="bg-white p-12 text-center rounded-2xl border border-dashed border-gray-300">
                            <p class="text-gray-500">Nenhuma vaga corresponde aos seus critérios de busca.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>

        </div>
    </div>

    <footer class="mt-20 py-8 border-t text-center text-gray-400 text-xs">
        &copy; <?= date('Y') ?> Recrutamento - O seu sistema de recrutamento.
    </footer>

</body>
</html>