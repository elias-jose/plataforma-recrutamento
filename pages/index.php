<?php
session_start();

if (isset($_SESSION['usuario']) and !empty($_SESSION['role'])) {
    if ($_SESSION['role'] === 'candidate') {
        header("Location: ../candidato/");
    } elseif ($_SESSION['role'] == "admin") {
        header("Location: ../adm/");
    } else {
        header("Location: ../empresa/");
    }
    exit;
    
} else {
    header("Location: ../");
    exit;
}