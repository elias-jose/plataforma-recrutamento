<?php
session_start();
require_once '../src/database.php';
require_once '../src/Models/CandidateApplication.php';

use App\Config\Database;
use App\Models\Company;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: ../"); exit;
}

$db = (new Database())->getConnection();
$companyModel = new Company($db);
$empresa = $companyModel->getByUserId($_SESSION['user_id']);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. Atualizar Logotipo
    if ($action === 'update_logo') {
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $dir = 'uploads/companies/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $newName = "logo_" . uniqid() . "." . $ext;
            $target = $dir . $newName;

            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
                $companyModel->updateLogo($_SESSION['user_id'], $target);
                header("Location: empresa_perfil.php?msg=Logo Atualizado"); exit;
            }
        }
    }

    // 2. Atualizar Dados Gerais
    if ($action === 'update_info') {
        $data = [
            'name' => $_POST['name'],
            'nif' => $_POST['nif'],
            'website' => $_POST['website'],
            'description' => $_POST['description'],
            'user_id' => $_SESSION['user_id']
        ];
        
        if ($companyModel->update($data)) {
            $message = "Informações da empresa atualizadas com sucesso!";
            $empresa = $companyModel->getByUserId($_SESSION['user_id']); // Recarrega dados
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil da Empresa | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50 font-sans">

    <!-- Navbar do Dashboard -->
    <nav class="bg-white border-b py-4">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="./" class="font-bold text-indigo-600 text-xl">Recrutamento</a>
                <span class="text-gray-300">|</span>
                <span class="text-sm font-medium text-gray-500">Configurações da Empresa</span>
            </div>
            <a href="./" class="text-sm text-gray-600 hover:underline">Voltar ao Painel</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-10 space-y-8">
        
        <?php if($message): ?>
            <div class="p-4 bg-green-100 text-green-700 rounded-xl border border-green-200"><?= $message ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Coluna 1: Logotipo -->
            <div class="md:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                    <h3 class="text-sm font-bold text-gray-400 uppercase mb-4 tracking-wider">Logotipo</h3>
                    <div class="w-32 h-32 mx-auto bg-gray-100 rounded-2xl border-4 border-white shadow-inner overflow-hidden mb-4 flex items-center justify-center">
                        <?php if($empresa['logo_url']): ?>
                            <img src="<?= $empresa['logo_url'] ?>" class="w-full h-full object-contain">
                        <?php else: ?>
                            <svg class="w-12 h-12 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                        <?php endif; ?>
                    </div>
                    
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="update_logo">
                        <label class="cursor-pointer inline-block bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-100 transition">
                            ALTERAR LOGO
                            <input type="file" name="logo" class="hidden" onchange="this.form.submit()" accept="image/*">
                        </label>
                    </form>
                    <p class="text-[10px] text-gray-400 mt-4 leading-tight text-center px-4">Use uma imagem quadrada (PNG ou JPG) para melhor visualização.</p>
                </div>
            </div>

            <!-- Coluna 2: Informações Institucionais -->
            <div class="md:col-span-2">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Dados da Empresa</h3>
                    
                    <form action="" method="POST" class="space-y-5">
                        <input type="hidden" name="action" value="update_info">
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Nome Comercial *</label>
                            <input type="text" name="name" required value="<?= htmlspecialchars($empresa['name']) ?>" class="w-full border-gray-200 rounded-lg p-3 mt-1 focus:ring-2 focus:ring-indigo-500 outline-none border">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">NIF (Opcional)</label>
                                <input type="text" name="nif" value="<?= htmlspecialchars($empresa['nif']) ?>" placeholder="00.000.000/0000-00" class="w-full border-gray-200 rounded-lg p-3 mt-1 border">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Website</label>
                                <input type="url" name="website" value="<?= htmlspecialchars($empresa['website']) ?>" placeholder="https://www.empresa.com" class="w-full border-gray-200 rounded-lg p-3 mt-1 border">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Sobre a Empresa (Bio)</label>
                            <textarea name="description" rows="5" class="w-full border-gray-200 rounded-lg p-3 mt-1 border" placeholder="Conte um pouco sobre a cultura e os valores da empresa..."><?= htmlspecialchars($empresa['description']) ?></textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full md:w-auto bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-10 text-center text-gray-400 text-xs">
        &copy; <?= date('Y') ?> Recrutamento - Painel Administrativo de Empresas.
    </footer>

</body>
</html>