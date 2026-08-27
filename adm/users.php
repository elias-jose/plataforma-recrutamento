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
$users = $adminCtrl->listUsers();


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Usuários | Admin</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-slate-50 flex">

    <!-- Sidebar Lateral -->
    <aside class="w-64 bg-slate-900 min-h-screen text-white p-6 sticky top-0">
        <h2 class="text-xl font-bold text-indigo-400 mb-10 text-center">ADMIN PANEL</h2>
        <nav class="space-y-4">
            <a href="./" class="block py-2.5 px-4 rounded hover:bg-slate-800 transition">Visão Geral</a>
            <a href="users.php" class="block py-2.5 px-4 rounded bg-indigo-600">Usuários</a>
            <a href="companies.php" class="block py-2.5 px-4 rounded hover:bg-slate-800 transition">Empresas</a>
            <div class="pt-10">
                <a href="logout.php" class="block py-2.5 px-4 text-red-400 hover:text-red-300">Sair do Sistema</a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 p-10">
        <h1 class="text-3xl font-bold mb-8">Todos os Usuários</h1>

        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">ID</th>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">E-mail</th>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">Perfil</th>
                        <th class="p-4 text-xs font-bold text-slate-500 uppercase">Cadastro</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach($users as $user): 
                        //if ($user['id'] != $_SESSION['user_id']) {
                    ?>
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-sm text-slate-500">#<?= $user['id'] ?></td>
                        <td class="p-4 text-sm font-medium"><?= htmlspecialchars($user['email']) ?></td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-[10px] font-bold uppercase 
                                <?= $user['role'] === 'admin' ? 'bg-red-100 text-red-700' : ($user['role'] === 'company' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') ?>">
                                <?= $user['role'] ?>
                            </span>
                        </td>
                        <td class="p-4 text-sm text-slate-500"><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                        
                    </tr>
                    <?php 
                          //}
                       endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>