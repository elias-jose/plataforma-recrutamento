<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../database.php';
require_once '../Models/User.php';
require_once '../Models/CandidateApplication.php';
require_once '../Controllers/AuthController.php';


use App\Config\Database;
use App\Controllers\AuthController;

if ( isset($_POST['email']) and isset($_POST['password'])) {
    
    $nome       = $_POST['nome'];
    $email      = $_POST['email'];
    $role       = $_POST['role'];
    $password   = $_POST['password'];

    $db = (new Database())->getConnection();
    $auth = new AuthController($db);

    $res = null;

    if ($role !== 'empresa') {
        $res = $auth->registerCandidate($email, $password, $nome);
    } else {
        $res = $auth->registerCompany($email, $password, $nome);
    }
    

    if ($res) {
        echo ($res);
    } else {
        http_response_code(403);
        exit("Erro ao salvar os dados");
    }

} else {
    http_response_code(400);
    exit("Erro ao processar dados, preencha todos os campos.");
}
