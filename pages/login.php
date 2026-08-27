<?php
session_start();

if (isset($_SESSION['usuario']) and !empty($_SESSION['role'])) {
    header("Location: ./"); // Aqui verificamos se o usuário já iniciou sessão
    exit; 
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Recrutamento</title>
    <script src="../js/browser@4.js"></script>
    <link rel="stylesheet" href="../css/sweetalert2.css"> 
    <link rel="stylesheet" href="../css/style.css"> 

</head>
<body class="bg-gray-50">

    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-sm border border-gray-100">

            <div>
                <a href="index.php" class="text-center block text-3xl font-bold text-indigo-600">Recrutamento

                </a>
                <h2 class="mt-6 text-center text-2xl font-extrabold text-gray-900">Acesse sua conta</h2>
            </div>

            <?php if(isset($_GET['registered'])): ?>
                <div class="bg-green-50 text-green-700 p-3 rounded-lg text-sm text-center">Cadastro realizado! Faça login.</div>
            <?php endif; ?>

            <form class="mt-8 space-y-6" id="formLogin">
                <div class="rounded-md shadow-sm space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">E-mail</label>
                        <input name="email" id="email" type="email" required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="seu@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Senha</label>
                        <input name="password" id="password" type="password" required class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="text-sm">
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                        Entrar
                    </button>
                </div>

                <p class="text-center text-sm text-gray-600">
                    Não tem conta? 
                    <a href="auth.php" class="font-medium text-indigo-600 hover:text-indigo-500">Cadastre-se grátis</a>
                </p>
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
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if(email && password) {
                // Usamos jquery para enviar os dados e receber resposta do servidor sem recarregar a página 
                $.ajax({
                    url: '../src/Processos/login.php',
                    method: 'POST',
                    data: {email: email, password: password},
                    beforeSend: function () {
                        $("#loading").css('display', 'flex')
                    },
                    complete: function () {
                        $("#loading").css('display', 'none')
                    },
                   success: function (result) {
                        $("#formLogin")[0].reset()

                        if (result) {
                             AlertSwal.fire({
                                icon: 'success',
                                title: 'Dados verificados com sucesso',
                                text: 'Benvindo de volta!'
                            }).then(i => {
                                window.location = "./";
                            })
                        } else {
                            AlertSwal.fire({
                                icon: 'error',
                                title: 'Erro ao validar dados',
                                text: 'E-mail ou password incorrectos'
                            })
                        }
                    },
                    error: function (err) {
                        if (err.status == 403) {
                            AlertSwal.fire({
                                icon: 'error',
                                title: 'Erro ao validar dados',
                                text: 'E-mail ou password incorrectos'
                            })
                        } else {
                            AlertSwal.fire({
                                icon: 'error',
                                title: 'Erro ao validar dados',
                                text: 'Verifique a conexão de internet e tente novamente'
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