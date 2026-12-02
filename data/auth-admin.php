<!-- ADMIN -->
<?php
session_start();
if (!isset($_SESSION['id_funcionario']) || $_SESSION['setor'] !== 'administracao') {
    header("Location: login.php");
    exit;
}