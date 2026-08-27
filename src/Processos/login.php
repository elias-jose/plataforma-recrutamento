<?php
session_start();

require_once '../database.php';
require_once '../Models/User.php';
require_once '../Models/CandidateApplication.php';
require_once '../Controllers/AuthController.php';


use App\Config\Database;
use App\Controllers\AuthController;

if ( isset($_POST['email']) and isset($_POST['password'])) {
    
    $email      = $_POST['email'];
    $password   = $_POST['password'];

    $db = (new Database())->getConnection();
    $auth = new AuthController($db);

    if ($auth->login($email, $password)) {
        echo ("Dados verificados com sucesso!");
    } else {
        http_response_code(403);
        exit("E-mail ou password incorrectos.");
    }

} else {
    http_response_code(400);
    exit("Erro ao processar dados, preencha todos os campos.");
}
