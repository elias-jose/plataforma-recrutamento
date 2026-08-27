<?php
session_start();
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

*/

require_once '../src/database.php';
require_once '../src/Controllers/AdminController.php';

use App\Config\Database;
use App\Controllers\AdminController;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../"); exit;
}

$db = (new Database())->getConnection();
$adminCtrl = new AdminController($db);

// Captura filtro de status se houver
$filterStatus = $_GET['status'] ?? null;
$companies = $adminCtrl->listCompanies($filterStatus);

// Processar mudança de status via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['company_id'])) {
    $adminCtrl->updateCompanyStatus($_POST['company_id'], $_POST['new_status']);
    header("Location: companies.php?msg=updated"); exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Empresas | Admin</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-slate-50 flex">

    <!-- Sidebar Lateral -->
    <aside class="w-64 bg-slate-900 min-h-screen text-white p-6 sticky top-0">
        <h2 class="text-xl font-bold text-indigo-400 mb-10 text-center">ADMIN PANEL</h2>
        <nav class="space-y-4">
            <a href="./" class="block py-2.5 px-4 rounded hover:bg-slate-800 transition">Visão Geral</a>
            <a href="users.php" class="block py-2.5 px-4 rounded hover:bg-slate-800 transition">Usuários</a>
            <a href="companies.php" class="block py-2.5 px-4 rounded bg-indigo-600">Empresas</a>
            <div class="pt-10">
                <a href="logout.php" class="block py-2.5 px-4 text-red-400 hover:text-red-300">Sair do Sistema</a>
            </div>
        </nav>
    </aside>

    <!-- Conteúdo -->
    <main class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Empresas Cadastradas</h1>
                <p class="text-slate-500 text-sm">Gerencie o acesso e visualize o volume de vagas de cada parceiro.</p>
            </div>
            
            <!-- Filtros Rápidos -->
            <div class="flex bg-white border rounded-lg p-1 shadow-sm">
                <a href="companies.php" class="px-4 py-2 text-xs font-bold rounded <?= !$filterStatus ? 'bg-slate-100 text-slate-800' : 'text-slate-500' ?>">TODAS</a>
                <a href="companies.php?status=activo" class="px-4 py-2 text-xs font-bold rounded <?= $filterStatus == 'activo' ? 'bg-green-100 text-green-700' : 'text-slate-500' ?>">ATIVAS</a>
                <a href="companies.php?status=suspenso" class="px-4 py-2 text-xs font-bold rounded <?= $filterStatus == 'suspenso' ? 'bg-red-100 text-red-700' : 'text-slate-500' ?>">SUSPENSAS</a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">Empresa / NIF</th>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">Contacto</th>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">Vagas Ativas</th>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">Status</th>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach($companies as $comp): ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4">
                            <p class="font-bold text-slate-800"><?= htmlspecialchars($comp['name']) ?></p>
                            <p class="text-xs text-slate-400"><?= $comp['nif'] ?: 'CNPJ não informado' ?></p>
                        </td>
                        <td class="p-4">
                            <p class="text-sm text-slate-600"><?= htmlspecialchars($comp['email']) ?></p>
                            <?php if($comp['website']): ?>
                                <a href="<?= $comp['website'] ?>" target="_blank" class="text-xs text-indigo-500 hover:underline"><?= $comp['website'] ?></a>
                            <?php endif; ?>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                <?= $comp['jobs_count'] ?> vagas
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="text-[10px] font-black uppercase px-2 py-1 rounded
                                <?= $comp['status'] === 'activo' ? 'bg-green-100 text-green-700' : ($comp['status'] === 'pendente' ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700') ?>">
                                <?= $comp['status'] ?>
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <form action="" method="POST" class="inline">
                                <input type="hidden" name="company_id" value="<?= $comp['id'] ?>">
                                <?php if($comp['status'] === 'activo'): ?>
                                    <input type="hidden" name="new_status" value="suspenso">
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold px-3 py-1 border border-red-200 rounded-lg hover:bg-red-50">Suspender</button>
                                <?php else: ?>
                                    <input type="hidden" name="new_status" value="activo">
                                    <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-bold px-3 py-1 border border-green-200 rounded-lg hover:bg-green-50">Reativar</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>