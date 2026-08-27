<?php
session_start();


require_once 'src/database.php';
require_once 'src/Models/Job.php';
require_once 'src/Controllers/JobController.php';
 
use App\Config\Database;
use App\Controllers\JobController;

$db = (new Database())->getConnection();
$jobController = new JobController($db);
$vagas = $jobController->listJobs();
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recrutamento | Sua carreira começa aqui</title>
    <!-- Tailwind CSS via CDN o tailwindcss necessita estar no head da página -->
    <script src="./js/browser@4.js"></script>
    <link rel="stylesheet" href="./css/style.css"> 
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0">
                    <a href="index.php" class="text-2xl font-bold text-indigo-600 tracking-tight">Recrutamento</a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="./pages/vagas.php" class="text-gray-600 hover:text-indigo-600 font-medium">Vagas</a>
                    <a href="pages/empresas.php" class="text-gray-600 hover:text-indigo-600 font-medium">Empresas</a>
                    <?php if (!isset($_SESSION['user_id'])) :?>
                    <a href="pages/login.php" class="text-gray-600 hover:text-indigo-600 font-medium">Entrar</a>
                    <a href="pages/auth.php" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">Cadastrar-se</a>
                    <?php else: ?>
                    <a href="pages/" class="bg-sky-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-sky-700 transition">Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative bg-white py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 mb-6">
                Encontre o emprego dos seus <span class="text-indigo-600">sonhos.</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-600 mb-10 max-w-2xl mx-auto">
                A plataforma que conecta os melhores talentos às empresas mais inovadoras do mercado.
            </p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-12">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Vagas em destaque</h2>
                <p class="text-gray-500 text-sm">As oportunidades mais recentes postadas hoje.</p>
            </div>
            <a href="./pages/vagas.php" class="text-indigo-600 font-semibold text-sm hover:underline">Ver todas as vagas &rarr;</a>
        </div>

        <!-- Job List -->
        <div class="space-y-4">
            <?php if (count($vagas) > 0): ?>
                <?php foreach ($vagas as $vaga): ?>
                <div class="bg-white border border-gray-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition group">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start space-x-4">
                            <!-- Logo Placeholder -->
                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 font-bold">
                                <?= substr($vaga['company_name'], 0, 1) ?>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-indigo-600 transition">
                                    <?= htmlspecialchars($vaga['title']) ?>
                                </h3>
                                <div class="flex flex-wrap gap-y-2 text-sm text-gray-500 mt-1">
                                    <span class="mr-4 flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg> <?= htmlspecialchars($vaga['company_name']) ?></span>
                                    <span class="mr-4 flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> <?= htmlspecialchars($vaga['location']) ?></span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <?= ucfirst($vaga['job_type']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <a href="./pages/vaga.php?id=<?= $vaga['id'] ?>" class="w-full md:w-auto text-center px-6 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500">Nenhuma vaga disponível no momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- CTAs -->
    <section class="bg-indigo-900 py-16">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-8">
            <div class="bg-indigo-800 p-8 rounded-2xl">
                <h3 class="text-2xl font-bold text-white mb-4">Para Candidatos</h3>
                <p class="text-indigo-100 mb-6">Crie seu perfil profissional e receba convites para entrevistas.</p>
                <a href="pages/auth.php" class="inline-block bg-white text-indigo-900 font-bold px-6 py-3 rounded-lg hover:bg-gray-100 transition">Publicar Currículo</a>
            </div>
            <div class="bg-indigo-700 p-8 rounded-2xl">
                <h3 class="text-2xl font-bold text-white mb-4">Para Empresas</h3>
                <p class="text-indigo-100 mb-6">Encontre o profissional ideal para sua equipe em poucos cliques.</p>
                <a href="login.php" class="inline-block bg-indigo-500 text-white font-bold px-6 py-3 rounded-lg hover:bg-indigo-400 transition">Anunciar Vaga</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white py-12 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-400 text-sm">&copy; <?= date('Y') ?> Recrutamento. Todos os direitos reservados.</p>
        </div>
    </footer>

</body>
</html>