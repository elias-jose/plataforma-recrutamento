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
$candidateModel = new Candidate($db);
$perfil = $candidateModel->getByUserId($_SESSION['user_id']);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resumePath = $perfil['resume_url']; // Mantém o atual se não subir novo

    // Lógica de Upload de Currículo
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/resumes/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileExtension = pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
        if ($fileExtension === 'pdf') {
            $fileName = uniqid() . '.pdf';
            $resumePath = $uploadDir . $fileName;
            move_uploaded_file($_FILES['resume']['tmp_name'], $resumePath);
        } else {
            $message = "Apenas arquivos PDF são permitidos.";
        }
    }

    if (empty($message)) {
        $data = [
            'nome' => $_POST['nome'],
            'phone' => $_POST['phone'],
            'bio' => $_POST['bio'],
            'resume_url' => $resumePath,
            'user_id' => $_SESSION['user_id']
        ];
        if ($candidateModel->update($data)) {
            $message = "Perfil atualizado com sucesso!";
            $perfil = $candidateModel->getByUserId($_SESSION['user_id']); // Recarrega
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50">

    <nav class="bg-white border-b py-4">
        <div class="max-w-4xl mx-auto px-4 flex justify-between">
            <a href="index.php" class="font-bold text-indigo-600 uppercase">Recrutamento</a>
            <div class="space-x-4">
                <a href="candidato_vagas.php" class="text-sm text-gray-600 mr-2">Minhas Candidaturas</a>
                <a href="candidato_portfolio_edit.php" class="text-sm text-gray-600 mr-2">Adicionar portfólio</a>
                <a href="logout.php" class="text-sm text-red-500">Sair</a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl shadow-sm border p-8">
            <h1 class="text-2xl font-bold mb-6">Meu Perfil Profissional</h1>

            <?php if($message): ?>
                <div class="mb-4 p-3 bg-indigo-50 text-indigo-700 rounded-lg text-sm"><?= $message ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome Completo</label>
                        <input type="text" name="nome" value="<?= $perfil['nome'] ?>" class="w-full border rounded-lg p-3 mt-1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefone</label>
                        <input type="text" name="phone" value="<?= $perfil['phone'] ?>" class="w-full border rounded-lg p-3 mt-1">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Bio / Resumo Profissional</label>
                    <textarea name="bio" rows="4" class="w-full border rounded-lg p-3 mt-1"><?= $perfil['bio'] ?></textarea>
                </div>

                <div class="p-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Currículo (PDF)</label>
                    <input type="file" name="resume" accept=".pdf" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <?php if($perfil['resume_url']): ?>
                        <p class="mt-2 text-xs text-green-600">✓ Currículo já cadastrado: <a href="<?= $perfil['resume_url'] ?>" target="_blank" class="underline font-bold">Ver PDF</a></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition">Salvar Perfil</button>
            </form>
        </div>
    </main>
</body>
</html>