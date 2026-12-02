<!-- GARÇOM -->
<?php
session_start();
if (!isset($_SESSION['id_funcionario']) || $_SESSION['setor'] !== 'garcom') {
    header("Location: login.php");
    exit;
}