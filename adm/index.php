<?php
session_start();


require_once '../src/database.php';
require_once '../src/Controllers/AdminController.php';

use App\Config\Database;
use App\Controllers\AdminController;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../"); exit;
}

$db = (new Database())->getConnection();
$adminCtrl = new AdminController($db);
$stats = $adminCtrl->getStats();
$pendingCompanies = $adminCtrl->listCompanies('pendente');

if (isset($_POST['approve_id'])) {
    $adminCtrl->updateCompanyStatus($_POST['approve_id'], 'activo');
    header("Location: index.php?msg=approved"); exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-slate-50 flex">

    <!-- Sidebar Lateral -->
    <aside class="w-64 bg-slate-900 min-h-screen text-white p-6 sticky top-0">
        <h2 class="text-xl font-bold text-indigo-400 mb-10 text-center">ADMIN PANEL</h2>
        <nav class="space-y-4">
            <a href="" class="block py-2.5 px-4 rounded bg-indigo-600">Visão Geral</a>
            <a href="users.php" class="block py-2.5 px-4 rounded hover:bg-slate-800 transition">Usuários</a>
            <a href="companies.php" class="block py-2.5 px-4 rounded hover:bg-slate-800 transition">Empresas</a>
            <div class="pt-10">
                <a href="logout.php" class="block py-2.5 px-4 text-red-400 hover:text-red-300">Sair do Sistema</a>
            </div>
        </nav>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="flex-1 p-10">
        <header class="mb-10 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-slate-800">Status do Sistema</h1>
            <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-xs font-bold">SISTEMA ONLINE</span>
        </header>

        <!-- Cards de Estatísticas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <p class="text-slate-500 text-sm font-medium">Usuários Totais</p>
                <p class="text-3xl font-bold"><?= $stats['total_users'] ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <p class="text-slate-500 text-sm font-medium">Empresas Pendentes</p>
                <p class="text-3xl font-bold text-orange-500"><?= $stats['pending_companies'] ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <p class="text-slate-500 text-sm font-medium">Vagas Publicadas</p>
                <p class="text-3xl font-bold text-indigo-600"><?= $stats['total_jobs'] ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <p class="text-slate-500 text-sm font-medium">Candidaturas</p>
                <p class="text-3xl font-bold text-green-600"><?= $stats['total_applications'] ?></p>
            </div>
        </div>

        <!-- Fila de Aprovação de Empresas -->
        <section>
            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <span class="w-3 h-3 bg-orange-500 rounded-full animate-pulse"></span>
                Empresas aguardando validação
            </h3>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-4 text-sm font-bold text-slate-600 uppercase">Empresa</th>
                            <th class="p-4 text-sm font-bold text-slate-600 uppercase">E-mail de Cadastro</th>
                            <th class="p-4 text-sm font-bold text-slate-600 uppercase text-right">Ação</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(count($pendingCompanies) > 0): ?>
                            <?php foreach($pendingCompanies as $comp): ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4">
                                    <p class="font-bold text-slate-800"><?= htmlspecialchars($comp['name']) ?></p>
                                    <p class="text-xs text-slate-400">CNPJ: <?= $comp['cnpj'] ?></p>
                                </td>
                                <td class="p-4 text-slate-600 text-sm"><?= htmlspecialchars($comp['email']) ?></td>
                                <td class="p-4 text-right">
                                    <form action="" method="POST" class="inline">
                                        <input type="hidden" name="approve_id" value="<?= $comp['id'] ?>">
                                        <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700">Aprovar Acesso</button>
                                    </form>
                                    <button class="text-red-500 text-xs font-bold ml-4">Rejeitar</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="p-10 text-center text-slate-400">Nenhuma empresa aguardando aprovação.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>