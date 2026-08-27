<?php
session_start();

require_once '../src/database.php';
require_once '../src/Models/CandidateApplication.php';

use App\Config\Database;
use App\Models\Candidate;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidate') {
    header("Location: ../"); exit;
}

$db = (new Database())->getConnection();
$model = new Candidate($db);
$p = $model->getByUserId($_SESSION['user_id']); // Dados básicos
$fullData = $model->getFullPortfolio($p['slug']);

$message = "";

// Lógica de Processamento de Formulários
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Atualizar Informações Gerais e Sociais
    if ($action === 'update_general') {
        $model->addBasics([
            'headline' => $_POST['headline'],
            'linkedin_url' => $_POST['linkedin_url'],
            'github_url' => $_POST['github_url'],
            'user_id' => $_SESSION['user_id']
        ]);
        header("Location: candidato_portfolio_edit.php?msg=Perfil Atualizado"); exit;
    }

    // Adicionar Experiência
    if ($action === 'add_experience') {
        $model->addExperience([
            'candidate_id' => $p['id'],
            'company_name' => $_POST['company_name'],
            'role' => $_POST['role'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'] ?: null,
            'description' => $_POST['description']
        ]);
        header("Location: candidato_portfolio_edit.php#experience"); exit;
    }

    // Adicionar Skill
    if ($action === 'add_skill') {
        $model->addSkill($p['id'], $_POST['skill_name']);
        header("Location: candidato_portfolio_edit.php#skills"); exit;
    }

    // Remover Item
    if ($action === 'delete_item') {
        $model->deleteItem($_POST['table'], $_POST['id'], $p['id']);
        header("Location: candidato_portfolio_edit.php"); exit;
    }

    // LÓGICA DE UPLOAD DE IMAGEM ---
    if ($action === 'update_photo') {
        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $dir = 'uploads/profiles/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            
            $ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
            $newName = uniqid() . "." . $ext;
            $target = $dir . $newName;

            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target)) {
                $model->updateProfileImage($_SESSION['user_id'], $target);
                header("Location: candidato_portfolio_edit.php?msg=Foto Atualizada"); exit;
            }
        }
    }

    //  ADICIONAR EDUCAÇÃO ---
    if ($action === 'add_education') {
        $model->addEducation([
            'candidate_id'   => $p['id'],
            'institution'    => $_POST['institution'],
            'degree'         => $_POST['degree'],
            'field_of_study' => $_POST['field_of_study'],
            'start_date'     => $_POST['start_date'],
            'end_date'       => $_POST['end_date'] ?: null
        ]);
        header("Location: candidato_portfolio_edit.php#education"); exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Meu Portfólio | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-100 pb-20">

    <nav class="bg-white border-b py-4 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            <a href="index.php" class="font-bold text-indigo-600">Recrutamento</a>
            <div class="flex gap-4">
                <a href="perfil.php?u=<?= $p['slug'] ?>" target="_blank" class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg font-bold text-sm">Meu Portfólio</a>
                <a href="logout.php" class="text-gray-500 text-sm py-2">Sair</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-10 space-y-8">

        
        
        <!-- Informações de Cabeçalho -->
        <section class="bg-white rounded-2xl shadow-sm border p-8">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Informações de Destaque</h2>
            <!-- Upload de Foto -->
            <div class="text-center">
                <div class="w-32 h-32 rounded-2xl bg-gray-100 border-4 border-white shadow-md overflow-hidden mb-4">
                    <?php if($p['profile_image']): ?>
                        <img src="<?= $p['profile_image'] ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-gray-400 font-bold">SEM FOTO</div>
                    <?php endif; ?>
                </div>
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-2">
                    <input type="hidden" name="action" value="update_photo">
                    <label class="cursor-pointer text-xs font-bold text-indigo-600 hover:text-indigo-800">
                        ALTERAR FOTO
                        <input type="file" name="profile_photo" class="hidden" onchange="this.form.submit()">
                    </label>
                </form>
            </div>
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <input type="hidden" name="action" value="update_general">
                <div class="col-span-full">
                    <label class="block text-sm font-medium text-gray-700">Título Profissional (Headline)</label>
                    <input type="text" name="headline" value="<?= $p['headline'] ?>" placeholder="Ex: Desenvolvedor Full Stack Sênior | Especialista em PHP" class="w-full border rounded-lg p-3 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">LinkedIn URL</label>
                    <input type="url" name="linkedin_url" value="<?= $p['linkedin_url'] ?>" class="w-full border rounded-lg p-3 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">GitHub URL</label>
                    <input type="url" name="github_url" value="<?= $p['github_url'] ?>" class="w-full border rounded-lg p-3 mt-1">
                </div>

                <div class="col-span-full pt-4">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold">Salvar Informações Básicas</button>
                </div>
            </form>
        </section>

         <!-- EDUCAÇÃO -->
        <section id="education" class="bg-white rounded-2xl shadow-sm border p-8">
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                Formação Académica
            </h2>

            <!-- Lista de formações já adicionadas -->
            <div class="space-y-4 mb-8">
                <?php foreach($fullData['education'] as $edu): ?>
                    <div class="flex justify-between items-center p-4 bg-gray-50 rounded-xl">
                        <div>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($edu['degree']) ?></p>
                            <p class="text-sm text-gray-500"><?= htmlspecialchars($edu['institution']) ?> (<?= date('Y', strtotime($edu['start_date'])) ?> - <?= $edu['end_date'] ? date('Y', strtotime($edu['end_date'])) : 'Presente' ?>)</p>
                        </div>
                        <form action="" method="POST">
                            <input type="hidden" name="action" value="delete_item">
                            <input type="hidden" name="table" value="candidate_education">
                            <input type="hidden" name="id" value="<?= $edu['id'] ?>">
                            <button type="submit" class="text-red-400 hover:text-red-600">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"></path></svg>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Formulário para adicionar nova educação -->
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-indigo-50/50 p-6 rounded-2xl border border-indigo-100">
                <input type="hidden" name="action" value="add_education">
                <div class="md:col-span-2">
                    <label class="text-xs font-bold text-indigo-900">Instituição</label>
                    <input type="text" name="institution" required placeholder="Ex: Universidade Agostinho Neto" class="w-full p-2 rounded border mt-1">
                </div>
                <div>
                    <label class="text-xs font-bold text-indigo-900">Grau / Curso</label>
                    <input type="text" name="degree" required placeholder="Ex: Bacharelado em Ciência da Computação" class="w-full p-2 rounded border mt-1">
                </div>
                <div>
                    <label class="text-xs font-bold text-indigo-900">Área de Estudo</label>
                    <input type="text" name="field_of_study" placeholder="Ex: Engenharia de Software" class="w-full p-2 rounded border mt-1">
                </div>
                <div>
                    <label class="text-xs font-bold text-indigo-900">Data de Início</label>
                    <input type="date" name="start_date" required class="w-full p-2 rounded border mt-1">
                </div>
                <div>
                    <label class="text-xs font-bold text-indigo-900">Data de Fim (ou prevista)</label>
                    <input type="date" name="end_date" class="w-full p-2 rounded border mt-1">
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold text-sm">Adicionar Formação</button>
                </div>
            </form>
        </section>

        <!-- Gestão de Experiência -->
        <section id="experience" class="bg-white rounded-2xl shadow-sm border p-8">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Experiência Profissional</h2>
            
            <!-- Lista Atual -->
            <div class="space-y-4 mb-8">
                <?php foreach($fullData['experiences'] as $exp): ?>
                    <div class="flex justify-between items-center p-4 bg-gray-50 rounded-xl">
                        <div>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($exp['role']) ?></p>
                            <p class="text-sm text-indigo-600"><?= htmlspecialchars($exp['company_name']) ?></p>
                        </div>
                        <form action="" method="POST">
                            <input type="hidden" name="action" value="delete_item">
                            <input type="hidden" name="table" value="candidate_experiences">
                            <input type="hidden" name="id" value="<?= $exp['id'] ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-bold">Remover</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Adicionar Nova -->
            <form action="" method="POST" class="bg-gray-50 p-6 rounded-2xl border border-dashed border-gray-300">
                <input type="hidden" name="action" value="add_experience">
                <h3 class="font-bold mb-4 text-sm uppercase text-gray-500">+ Adicionar Experiência</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="text" name="company_name" required placeholder="Empresa" class="border rounded-lg p-2 text-sm">
                    <input type="text" name="role" required placeholder="Cargo" class="border rounded-lg p-2 text-sm">
                    <input type="date" name="start_date" required class="border rounded-lg p-2 text-sm">
                    <input type="date" name="end_date" class="border rounded-lg p-2 text-sm">
                    <textarea name="description" placeholder="Descrição das atividades" class="col-span-full border rounded-lg p-2 text-sm"></textarea>
                    <button type="submit" class="bg-indigo-600 text-white py-2 rounded-lg font-bold text-sm">Adicionar à Lista</button>
                </div>
            </form>
        </section>

        <!-- Gestão de Competências (Skills) -->
        <section id="skills" class="bg-white rounded-2xl shadow-sm border p-8">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Competências Técnicas</h2>
            
            <div class="flex flex-wrap gap-2 mb-6">
                <?php foreach($fullData['skills'] as $index => $skill): ?>
                    <div class="group flex items-center bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-sm font-bold">
                        <?= htmlspecialchars($skill) ?>
                        <form action="" method="POST" class="ml-2">
                            <input type="hidden" name="action" value="delete_item">
                            <input type="hidden" name="table" value="candidate_skills">
                            <!-- Nota: Para deletar skill por nome/id precisaria do ID da skill na tabela associative -->
                            <!-- Aqui supomos que temos o ID da linha na tabela candidate_skills -->
                            <button type="submit" class="text-indigo-300 hover:text-red-500">×</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <form action="" method="POST" class="flex gap-2">
                <input type="hidden" name="action" value="add_skill">
                <input type="text" name="skill_name" required placeholder="Ex: PHP, SQL, Gestão de Projetos..." class="flex-1 border rounded-lg p-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-bold">Adicionar</button>
            </form>
        </section>



    </main>
</body>
</html>