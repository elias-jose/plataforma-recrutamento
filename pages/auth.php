<?php
//require_once '../src/config.php';
/*
require_once '../src/database.php';

use App\Config\Database; 
use App\Controllers\AuthController;

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = (new Database())->getConnection();
    $auth = new AuthController($db);
    
    $res = $auth->registerCandidate($_POST['email'], $_POST['password'], $_POST['name']);
    
    if ($res) {
        header("Location: login.php?registered=success");
        exit;
    } else {
        $message = "Erro ao registrar. O e-mail já pode estar em uso.";
    }
}*/

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/sweetalert2.css"> 
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="bg-gray-50">

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-sm border border-gray-100">
            <div>
                <a href="../index.php" class="text-center block text-3xl font-bold text-indigo-600">Recrutamento</a>
                <h2 class="mt-6 text-center text-2xl font-extrabold text-gray-900">Crie sua conta gratuita</h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Já tem uma conta? 
                    <a href="login.php" class="font-medium text-indigo-600 hover:text-indigo-500">Faça login aqui</a>
                </p>
            </div>

            <form class="mt-8 space-y-6" id="formReg">
                <div class="rounded-md shadow-sm space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome Completo / Nome da Empresa</label>
                        <input name="name" type="text" id="nome" required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Ex: João Silva ou Tech Solutions .inc">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">E-mail</label>
                        <input name="email" type="email" id="email" required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="seu@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Senha</label>
                        <input name="password" type="password" id="password" required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Eu sou:</label>
                        <select name="role" id="role" class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-lg" required>
                            <option value="candidato">Candidato em busca de vagas</option>
                            <option value="empresa">Empresa querendo anunciar</option>
                        </select>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                        Criar Conta
                    </button>
                </div>
            </form>
        </div>


        <!-- Loader -->
        <div class="loading-overlay" id="loading">
            <div class="spiral">
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>
    </div>

    

    <script src="../js/jquery.js"></script>
    <script src="../js/sweetalert2.js"></script>
    <script src="../js/script.js"></script>

    <script>
                
        // Form 
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const nome = document.getElementById('nome').value;
            const email = document.getElementById('email').value;
            const role = document.getElementById('role').value;
            const password = document.getElementById('password').value;
            
            if(email && password) {
                $.ajax({
                    url: '../src/Processos/auth.php',
                    method: 'POST',
                    data: {
                        nome: nome,
                        email: email,
                        password: password,
                        role: role
                    },
                    beforeSend: function () {
                        $("#loading").css('display', 'flex')
                    },
                    complete: function () {
                        $("#loading").css('display', 'none')
                    },
                   success: function (result) {
                        $("#formReg")[0].reset()

                        if (result) {
                             AlertSwal.fire({
                                icon: 'success',
                                title: 'Conta criada com sucesso',
                                text: 'Inicie sessão para começar'
                            }).then(i => {
                                window.location = "./login.php";
                            })
                        } else {
                            AlertSwal.fire({
                                icon: 'error',
                                title: 'Erro ao salvar dados',
                            })
                        }
                    },
                    error: function (err) {
                        if (err.status == 403) {
                            AlertSwal.fire({
                                icon: 'error',
                                title: 'Erro ao validar dados',
                            })
                        } else {
                            AlertSwal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: 'Erro ao processar dados.'
                            })
                        }
                    }
                })
            } else {
                AlertSwal.fire({
                    icon: 'warning',
                    title: 'Erro ao validar dados',
                    text: 'Preencha todos os campos'
                })
            }
        });
    </script>

</body>
</html>