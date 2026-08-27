<?php

require_once '../src/database.php';
require_once '../src/Models/CandidateApplication.php';

use App\Config\Database;
use App\Models\Candidate;

$db = (new Database())->getConnection();
$slug = $_GET['u'] ?? '';

$model = new Candidate($db);
$p = $model->getFullPortfolio($slug);

if (!$p) die("Perfil não encontrado.");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $p['nome'] ?> | Portfólio Profissional</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50 antialiased text-gray-900">

    <!-- Header / Banner -->
    <div class="h-48 bg-gradient-to-r from-indigo-600 to-blue-700"></div>

    <main class="max-w-4xl mx-auto px-4 -mt-24 pb-20">
        
        <!-- Perfil Principal -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-8">
            <div class="p-8 md:flex items-end gap-6 border-b">
                <div class="w-32 h-32 bg-white p-1 rounded-2xl shadow-lg -mt-16 md:-mt-24 relative overflow-hidden">
                    <?php if($p['profile_image']): ?>
                        <img src="<?= $p['profile_image'] ?>" class="w-full h-full object-cover rounded-xl">
                    <?php else: ?>
                        <div class="w-full h-full bg-indigo-100 flex items-center justify-center text-4xl font-bold text-indigo-600">
                            <?= substr($p['nome'], 0, 1) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mt-4 md:mt-0 flex-1">
                    <h1 class="text-3xl font-extrabold text-gray-900"><?= htmlspecialchars($p['nome']) ?></h1>
                    <p class="text-xl text-indigo-600 font-medium"><?= htmlspecialchars($p['headline']) ?></p>
                    <p class="text-gray-500 text-sm mt-1 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"></path></svg>
                        <?= htmlspecialchars($p['phone']) ?>
                    </p>
                </div>
                <div class="mt-6 md:mt-0 flex gap-2">
                    <?php if($p['linkedin_url']): ?>
                        <a href="<?= $p['linkedin_url'] ?>" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">LinkedIn</a>
                    <?php endif; ?>
                    <?php if($p['github_url']): ?>
                        <a href="<?= $p['github_url'] ?>" class="p-2 bg-gray-100 text-gray-800 rounded-lg hover:bg-gray-200 transition">GitHub</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="p-8">
                <h2 class="text-lg font-bold text-gray-900 mb-4 uppercase tracking-wider">Sobre</h2>
                <p class="text-gray-600 leading-relaxed whitespace-pre-line"><?= htmlspecialchars($p['bio']) ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Coluna Esquerda: Experiência e Educação -->
            <div class="md:col-span-2 space-y-8">
                <!-- Experiência -->
                <section class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Experiência Profissional
                    </h2>
                    <div class="space-y-8">
                        <?php foreach($p['experiences'] as $exp): ?>
                        <div class="relative pl-8 before:content-[''] before:absolute before:left-0 before:top-2 before:w-2 before:h-2 before:bg-indigo-600 before:rounded-full before:z-10 after:content-[''] after:absolute after:left-[3px] after:top-4 after:w-[2px] after:h-full after:bg-gray-100">
                            <h3 class="font-bold text-gray-900"><?= htmlspecialchars($exp['role']) ?></h3>
                            <p class="text-sm font-semibold text-indigo-600"><?= htmlspecialchars($exp['company_name']) ?></p>
                            <p class="text-xs text-gray-400 mb-2">
                                <?= date('M Y', strtotime($exp['start_date'])) ?> — 
                                <?= $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : 'Atual' ?>
                            </p>
                            <p class="text-sm text-gray-600"><?= htmlspecialchars($exp['description']) ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Educação -->
                <section class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                        Educação
                    </h2>
                    <?php foreach($p['education'] as $edu): ?>
                        <div class="mb-4">
                            <h3 class="font-bold text-gray-900"><?= htmlspecialchars($edu['degree']) ?></h3>
                            <p class="text-sm text-gray-600"><?= htmlspecialchars($edu['institution']) ?></p>
                            <p class="text-xs text-gray-400"><?= date('Y', strtotime($edu['start_date'])) ?> - <?= date('Y', strtotime($edu['end_date'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </section>
            </div>

            <!-- Coluna Direita: Skills -->
            <div class="space-y-8">
                <section class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold mb-4 uppercase tracking-wider text-gray-900">Competências</h2>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach($p['skills'] as $skill): ?>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium">
                                <?= htmlspecialchars($skill) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Compartilhamento -->
                <section class="bg-indigo-600 p-6 rounded-3xl text-white text-center">
                    <p class="text-sm font-medium mb-4">Compartilhe este portfólio</p>
                    <input type="text" readonly value="http://localhost/Plataforma-recrutamneto/candidato/perfil.php?u=<?= $p['slug'] ?>" class="w-full bg-indigo-700 border-none rounded-lg p-2 text-xs mb-4 text-indigo-200">
                </section>
            </div>
        </div>
    </main>

</body>
</html>