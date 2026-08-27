<?php
session_start();

require_once '../src/database.php';
require_once '../src/Models/CandidateApplication.php';

use App\Config\Database;
use App\Models\Company;
  

$db = (new Database())->getConnection();

$appModel = new Company($db);
$empresas = $appModel->getPublicProfiles();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Empresas Parceiras | Recrutamento</title>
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
                    <a href="./vagas.php" class="text-gray-600 hover:text-indigo-600 font-medium">Vagas</a>
                    <a href="./empresas.php" class="text-indigo-600  border-b-2 border-indigo-600 hover:text-indigo-600 font-medium">Empresas</a>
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
 
    <!-- Header da Página -->
    <header class="relative bg-white py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 mb-6">Conheça nossas empresas parceiras</h1>
            <p class="text-lg md:text-xl text-gray-600 mb-10 max-w-2xl mx-auto">
                As melhores empresas para trabalhar no setor de tecnologia e inovação estão aqui.
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-12">
        
        <!-- Grid de Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (count($empresas) > 0): ?>
                <?php foreach ($empresas as $empresa): ?>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden group">
                        <!-- Banner de Fundo Decorativo -->
                        <div class="h-24 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                        
                        <div class="px-6 pb-6 flex-1">
                            <!-- Logo Circular (Placeholder com Inicial) -->
                            <div class="relative -mt-12 mb-4">
                                <div class="w-20 h-20 bg-white rounded-2xl shadow-md border-4 border-white flex items-center justify-center text-3xl font-bold text-indigo-600">
                                    <?= substr($empresa['name'], 0, 1) ?>
                                </div>
                            </div>

                            <h2 class="text-xl font-bold text-gray-900 mb-2"><?= htmlspecialchars($empresa['name']) ?></h2>
                            
                            <!-- Descrição Curta (Truncada) -->
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                <?= htmlspecialchars($empresa['description'] ?: 'Empresa focada em inovação e tecnologia, buscando os melhores talentos para o seu time.') ?>
                            </p>

                            <!-- Stats da Empresa -->
                            <div class="flex items-center gap-4 text-xs font-semibold text-gray-500 mb-6">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.827a1 1 0 00-.788 0l-7 3a1 1 0 000 1.848l7 3a1 1 0 00.788 0l7-3a1 1 0 000-1.848l-7-3zM14 8.828l-.793.34a1 1 0 000 1.848l.793.34V12a1 1 0 01-1 1H7a1 1 0 01-1-1v-1.172l-.793-.34a1 1 0 000-1.848l.793-.34V7.828l4 1.714 4-1.714v1z"></path></svg>
                                    <?= $empresa['active_jobs_count'] ?> Vagas Abertas
                                </span>
                                <?php if($empresa['website']): ?>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"></path></svg>
                                    Site Oficial
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Rodapé do Card / Ações -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                            <a href="vagas.php?company=<?= urlencode($empresa['name']) ?>" class="text-indigo-600 font-bold text-sm hover:text-indigo-800 transition">
                                Ver Vagas &rarr;
                            </a>
                            <?php if($empresa['website']): ?>
                                <a href="<?= htmlspecialchars($empresa['website']) ?>" target="_blank" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"></path></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full py-20 text-center">
                    <p class="text-gray-500 text-lg italic">Nenhuma empresa parceira disponível no momento.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Seção de CTA para Empresas -->
        <div class="mt-20 bg-indigo-50 rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between border border-indigo-100">
            <div class="mb-6 md:mb-0 text-center md:text-left">
                <h3 class="text-2xl font-bold text-indigo-900">Sua empresa não está aqui?</h3>
                <p class="text-indigo-700 mt-2">Junte-se a centenas de empresas e encontre os melhores talentos.</p>
            </div>
            <a href="auth.php" class="bg-indigo-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                Cadastrar minha Empresa
            </a>
        </div>
    </main>

    <footer class="py-12 border-t mt-12 text-center text-gray-400 text-sm">
        &copy; <?= date('Y') ?> Recrutamento. Conectando o futuro do trabalho.
    </footer>

</body>
</html>