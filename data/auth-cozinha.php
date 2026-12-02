<!-- COZINHA -->
<?php
session_start();
if (!isset($_SESSION['id_funcionario']) || $_SESSION['setor'] !== 'cozinha') {
    header("Location: login.php");
    exit;
}